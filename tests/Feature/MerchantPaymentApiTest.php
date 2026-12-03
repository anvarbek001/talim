<?php

use App\Jobs\NotifyMerchantOfPayment;
use App\Models\ClickTransaction;
use App\Models\Merchant;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    config([
        'services.click.service_id' => 'test_service',
        'services.click.merchant_id' => 'test_merchant',
        'services.click.secret_key' => 'test_secret',
        'services.click.checkout_url' => 'https://my.click.uz/services/pay',
        'services.click.return_url' => 'http://localhost/student/payments',
    ]);
});

function merchantCompletePayload(ClickTransaction $transaction, int $error = 0): array
{
    $payload = [
        'click_trans_id' => '777', 'merchant_trans_id' => (string) $transaction->id,
        'merchant_prepare_id' => (string) $transaction->id,
        'amount' => $transaction->amount, 'action' => 1, 'sign_time' => now()->toDateTimeString(),
        'error' => $error, 'click_paydoc_id' => 'DOC7',
    ];
    $payload['sign_string'] = md5(implode('', [
        $payload['click_trans_id'], 'test_service', 'test_secret', $payload['merchant_trans_id'],
        $payload['merchant_prepare_id'], $payload['amount'], $payload['action'], $payload['sign_time'],
    ]));

    return $payload;
}

test('requests without a valid api key are rejected', function () {
    $this->postJson(route('api.v1.payments.store'), [])->assertUnauthorized();
    $this->withToken('wrong')->postJson(route('api.v1.payments.store'), [])->assertUnauthorized();

    Merchant::factory()->inactive()->withApiKey('tk_inactive')->create();
    $this->withToken('tk_inactive')->postJson(route('api.v1.payments.store'), [])->assertUnauthorized();
});

test('a merchant can create a payment and receives a click checkout url', function () {
    $merchant = Merchant::factory()->withApiKey('tk_test')->create(['name' => 'Startup']);

    $response = $this->withToken('tk_test')->postJson(route('api.v1.payments.store'), [
        'amount' => 25000,
        'user_id' => 'u-42',
        'order_id' => 'order-1',
        'return_url' => 'https://startup.uz/done',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.amount', 25000)
        ->assertJsonPath('data.status', 'pending')
        ->assertJsonPath('data.order_id', 'order-1');

    $transaction = ClickTransaction::first();
    expect($transaction->merchant_id)->toBe($merchant->id);
    expect($transaction->user_id)->toBeNull();
    expect($transaction->type)->toBe('external');

    $checkoutUrl = $response->json('data.checkout_url');
    expect($checkoutUrl)->toContain('merchant_id=test_merchant')
        ->toContain('amount=25000')
        ->toContain('%23'.$transaction->id)
        ->toContain(urlencode('https://startup.uz/done'));
});

test('the api key can be sent in the X-Api-Key header', function () {
    Merchant::factory()->withApiKey('tk_test')->create();

    $this->postJson(route('api.v1.payments.store'), ['amount' => 10000, 'user_id' => '1', 'order_id' => 'a'], ['X-Api-Key' => 'tk_test'])
        ->assertCreated();
});

test('creating a payment validates the input', function () {
    Merchant::factory()->withApiKey('tk_test')->create();

    $this->withToken('tk_test')->postJson(route('api.v1.payments.store'), ['amount' => 100])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['amount', 'user_id', 'order_id']);
});

test('repeating the same order_id is idempotent but a different amount conflicts', function () {
    Merchant::factory()->withApiKey('tk_test')->create();
    $payload = ['amount' => 10000, 'user_id' => '1', 'order_id' => 'same'];

    $first = $this->withToken('tk_test')->postJson(route('api.v1.payments.store'), $payload)->assertCreated();
    $this->withToken('tk_test')->postJson(route('api.v1.payments.store'), $payload)
        ->assertOk()
        ->assertJsonPath('data.id', $first->json('data.id'));

    $this->withToken('tk_test')->postJson(route('api.v1.payments.store'), [...$payload, 'amount' => 20000])
        ->assertStatus(409);

    expect(ClickTransaction::count())->toBe(1);
});

test('a merchant can look up its payment by id or order_id but not another merchants', function () {
    $merchant = Merchant::factory()->withApiKey('tk_test')->create();
    Merchant::factory()->withApiKey('tk_other')->create();

    $transaction = ClickTransaction::create([
        'merchant_id' => $merchant->id, 'type' => 'external', 'external_user_id' => '5',
        'external_order_id' => 'ord-9', 'amount' => 15000, 'status' => 'paid',
    ]);

    $this->withToken('tk_test')->getJson(route('api.v1.payments.show', $transaction->id))
        ->assertOk()->assertJsonPath('data.status', 'paid')->assertJsonPath('data.checkout_url', null);
    $this->withToken('tk_test')->getJson(route('api.v1.payments.show', 'ord-9'))
        ->assertOk()->assertJsonPath('data.id', $transaction->id);
    $this->withToken('tk_other')->getJson(route('api.v1.payments.show', $transaction->id))
        ->assertNotFound();
});

test('click completing an external payment marks it paid and queues the merchant callback', function () {
    Queue::fake();
    $merchant = Merchant::factory()->create();
    $transaction = ClickTransaction::create([
        'merchant_id' => $merchant->id, 'type' => 'external', 'external_user_id' => '5',
        'external_order_id' => 'ord-1', 'amount' => 30000, 'status' => 'prepared',
    ]);

    $this->post(route('click.complete'), merchantCompletePayload($transaction))->assertJsonPath('error', 0);

    expect($transaction->fresh()->status)->toBe('paid');
    Queue::assertPushed(NotifyMerchantOfPayment::class, fn ($job) => $job->transaction->is($transaction));
});

test('click cancelling an external payment also notifies the merchant', function () {
    Queue::fake();
    $merchant = Merchant::factory()->create();
    $transaction = ClickTransaction::create([
        'merchant_id' => $merchant->id, 'type' => 'external', 'external_user_id' => '5',
        'external_order_id' => 'ord-2', 'amount' => 30000, 'status' => 'prepared',
    ]);

    $this->post(route('click.complete'), merchantCompletePayload($transaction, -9))->assertJsonPath('error', 0);

    expect($transaction->fresh()->status)->toBe('cancelled');
    Queue::assertPushed(NotifyMerchantOfPayment::class);
});

test('the merchant callback is signed with the merchant secret', function () {
    Http::fake(['startup.uz/*' => Http::response(['ok' => true])]);
    $merchant = Merchant::factory()->create(['callback_url' => 'https://startup.uz/click-callback', 'secret' => 'shh']);
    $transaction = ClickTransaction::create([
        'merchant_id' => $merchant->id, 'type' => 'external', 'external_user_id' => '5',
        'external_order_id' => 'ord-3', 'amount' => 30000, 'status' => 'paid',
    ]);

    (new NotifyMerchantOfPayment($transaction))->handle();

    Http::assertSent(function ($request) {
        return $request->url() === 'https://startup.uz/click-callback'
            && $request['event'] === 'payment.paid'
            && $request['payment']['order_id'] === 'ord-3'
            && $request->header('X-Talim-Signature')[0] === hash_hmac('sha256', $request->body(), 'shh');
    });
    expect($transaction->fresh()->callback_delivered_at)->not->toBeNull();
});

test('a failed merchant callback throws so the job is retried', function () {
    Http::fake(['*' => Http::response('down', 500)]);
    $merchant = Merchant::factory()->create(['callback_url' => 'https://startup.uz/cb']);
    $transaction = ClickTransaction::create([
        'merchant_id' => $merchant->id, 'type' => 'external', 'external_user_id' => '5',
        'external_order_id' => 'ord-4', 'amount' => 30000, 'status' => 'paid',
    ]);

    expect(fn () => (new NotifyMerchantOfPayment($transaction))->handle())->toThrow(Exception::class);
    expect($transaction->fresh()->callback_delivered_at)->toBeNull();
});

test('the merchant:create command issues a working api key', function () {
    $this->artisan('merchant:create', ['name' => 'Yangi loyiha', '--callback' => 'https://x.uz/cb'])
        ->expectsOutputToContain('API key:')
        ->assertSuccessful();

    $merchant = Merchant::first();
    expect($merchant->name)->toBe('Yangi loyiha');
    expect($merchant->callback_url)->toBe('https://x.uz/cb');
});
