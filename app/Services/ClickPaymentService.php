<?php

namespace App\Services;

use App\Contracts\Subscribable;
use App\Jobs\NotifyMerchantOfPayment;
use App\Models\AllAccessPlan;
use App\Models\Book;
use App\Models\ClickTransaction;
use App\Models\DtmTest;
use App\Models\GamePlan;
use App\Models\GroupPlan;
use App\Models\LanguageExamTest;
use App\Models\Merchant;
use App\Models\Purchase;
use App\Models\Section;
use App\Models\SertifikatTest;
use App\Models\TeacherEarning;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Click.uz Merchant Shop-API integration — https://docs.click.uz/en/click-request/
 *
 * Flow: initiate() creates a pending ClickTransaction and returns the
 * checkout URL the student is redirected to. Click then calls our
 * prepare()/complete() webhooks (signed with CLICK_SECRET_KEY) to confirm
 * the payment; complete() is what actually creates the Purchase row.
 *
 * Won't do anything useful until CLICK_MERCHANT_ID / CLICK_SERVICE_ID /
 * CLICK_SECRET_KEY are filled in .env (see config/services.php).
 */
class ClickPaymentService
{
    public function __construct(protected SaleService $saleServ) {}

    /** @var array<string, class-string> */
    protected const TYPE_MAP = [
        'section' => Section::class,
        'dtm' => DtmTest::class,
        'sertifikat' => SertifikatTest::class,
        'language_exam' => LanguageExamTest::class,
        'book' => Book::class,
        'teacher' => User::class,
        'group_plan' => GroupPlan::class,
        // "Qiziqarli darslar" oylik obunasi (o'qituvchilar uchun).
        'game_plan' => GamePlan::class,
        // "Premium paket" — o'qituvchining barcha pullik xizmatlari bitta obunada.
        'all_access' => AllAccessPlan::class,
    ];

    public const MIN_TOPUP_AMOUNT = 5000;

    /**
     * Creates a pending transaction and returns the Click checkout URL to
     * redirect the student to — buys a specific item directly. Subscribable
     * items can be paid for several months at once.
     */
    public function initiate(User $user, string $type, int $id, int $months = 1): string
    {
        $class = self::TYPE_MAP[$type] ?? null;

        abort_if($class === null, 404);

        $purchasable = $class::findOrFail($id);

        if ($type === 'teacher') {
            abort_unless($purchasable->hasRole('teacher'), 404);
        }

        abort_if($purchasable->isFree(), 422, __("Bu material bepul — to'lov qilish shart emas"));
        abort_if($purchasable->isPurchasedBy($user), 422, __('Bu material allaqachon sotib olingan'));

        $months = $purchasable instanceof Subscribable ? max(1, min(Purchase::MAX_MONTHS, $months)) : 1;

        $transaction = ClickTransaction::create([
            'user_id' => $user->id,
            'type' => 'purchase',
            'purchasable_type' => $class,
            'purchasable_id' => $purchasable->id,
            'amount' => (int) $purchasable->price * $months,
            'months' => $months,
            'status' => 'pending',
        ]);

        return $this->checkoutUrl($transaction);
    }

    /**
     * Creates a pending "top up" transaction (no specific item attached) and
     * returns the Click checkout URL — Click's complete() webhook credits
     * the user's balance once payment is confirmed.
     */
    public function initiateTopUp(User $user, int $amount, ?string $returnUrl = null): string
    {
        abort_if($amount < self::MIN_TOPUP_AMOUNT, 422, __("Eng kamida :amount so'm to'ldirish mumkin", ['amount' => number_format(self::MIN_TOPUP_AMOUNT, 0, '.', ' ')]));

        $transaction = ClickTransaction::create([
            'user_id' => $user->id,
            'type' => 'topup',
            'purchasable_type' => null,
            'purchasable_id' => null,
            'amount' => $amount,
            'return_url' => $returnUrl,
            'status' => 'pending',
        ]);

        return $this->checkoutUrl($transaction);
    }

    /**
     * Tashqi loyiha (merchant) API orqali o'z foydalanuvchisi uchun to'lov
     * yaratadi. Bir xil order_id qayta yuborilsa, mavjud tranzaksiya
     * qaytariladi (idempotent) — summasi farq qilsa, 409.
     *
     * @param  array{amount: int, user_id: string, order_id: string, description?: ?string, return_url?: ?string}  $data
     */
    public function initiateForMerchant(Merchant $merchant, array $data): ClickTransaction
    {
        $existing = ClickTransaction::where('merchant_id', $merchant->id)
            ->where('external_order_id', $data['order_id'])
            ->first();

        if ($existing) {
            abort_if((int) $existing->amount !== (int) $data['amount'], 409, 'Bu order_id boshqa summa bilan allaqachon yaratilgan');

            return $existing;
        }

        return ClickTransaction::create([
            'user_id' => null,
            'merchant_id' => $merchant->id,
            'external_user_id' => $data['user_id'],
            'external_order_id' => $data['order_id'],
            'type' => 'external',
            'amount' => (int) $data['amount'],
            'description' => $data['description'] ?? null,
            'return_url' => $data['return_url'] ?? $merchant->return_url,
            'status' => 'pending',
        ]);
    }

    public function checkoutUrl(ClickTransaction $transaction): string
    {
        $query = http_build_query([
            'service_id' => config('services.click.service_id'),
            'merchant_id' => config('services.click.merchant_id'),
            'amount' => $transaction->amount,
            'transaction_param' => $this->formatTransactionParam($transaction),
            'return_url' => $transaction->return_url ?: config('services.click.return_url'),
        ]);

        return config('services.click.checkout_url').'?'.$query;
    }

    /**
     * Click shows this raw value back to the payer on its checkout page
     * under "ФИО отправителя" ("sender's full name") — a plain numeric ID
     * there looks broken, so the student's name is embedded alongside our
     * own transaction ID (still parsed back out by extractTransactionId()).
     */
    protected function formatTransactionParam(ClickTransaction $transaction): string
    {
        $name = $transaction->type === 'external'
            ? trim("{$transaction->merchant?->name} {$transaction->external_user_id}")
            : trim((string) ($transaction->user?->name));

        $name = $name ?: 'Talaba';

        return "{$name} #{$transaction->id}";
    }

    /**
     * Recovers our internal ClickTransaction id from Click's echoed-back
     * merchant_trans_id, which formatTransactionParam() turned into
     * "Ism Familya #<id>" instead of a bare id.
     */
    protected function extractTransactionId(array $params): ?int
    {
        $raw = (string) ($params['merchant_trans_id'] ?? '');

        if (preg_match('/#(\d+)\s*$/', $raw, $matches)) {
            return (int) $matches[1];
        }

        return is_numeric($raw) ? (int) $raw : null;
    }

    /**
     * Click's "Prepare" step (action=0) — confirms the transaction exists
     * and the amount matches before the user is actually charged.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function prepare(array $params): array
    {
        $response = [
            'click_trans_id' => $params['click_trans_id'] ?? null,
            'merchant_trans_id' => $params['merchant_trans_id'] ?? null,
        ];

        if (! $this->hasValidSignature($params, false)) {
            return $response + $this->error(-1, 'SIGN CHECK FAILED');
        }

        $transaction = ClickTransaction::find($this->extractTransactionId($params));

        if (! $transaction) {
            return $response + $this->error(-5, 'Transaction does not exist');
        }

        if ((int) ($params['amount'] ?? 0) !== (int) $transaction->amount) {
            return $response + $this->error(-2, 'Incorrect parameter amount');
        }

        if ($transaction->isPaid()) {
            return $response + $this->error(-4, 'Already paid');
        }

        $transaction->update([
            'click_trans_id' => $params['click_trans_id'] ?? null,
            'status' => 'prepared',
        ]);

        return $response + [
            'merchant_prepare_id' => $transaction->id,
            'error' => 0,
            'error_note' => 'Success',
        ];
    }

    /**
     * Click's "Complete" step (action=1) — the payment has actually been
     * taken (or cancelled, if error < 0), so this is where the Purchase
     * row gets created.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function complete(array $params): array
    {
        $response = [
            'click_trans_id' => $params['click_trans_id'] ?? null,
            'merchant_trans_id' => $params['merchant_trans_id'] ?? null,
        ];

        if (! $this->hasValidSignature($params, true)) {
            return $response + $this->error(-1, 'SIGN CHECK FAILED');
        }

        // Click bir xil complete'ni bir vaqtda qayta yuborishi mumkin — qator
        // qulflanadi, aks holda balans/xarid ikki marta yozilib ketadi.
        return DB::transaction(fn () => $this->completeLocked($params, $response));
    }

    /**
     * complete() ning qulf ostidagi qismi.
     *
     * @param  array<string, mixed>  $params
     * @param  array<string, mixed>  $response
     * @return array<string, mixed>
     */
    protected function completeLocked(array $params, array $response): array
    {
        $transaction = ClickTransaction::whereKey($this->extractTransactionId($params))->lockForUpdate()->first();

        if (! $transaction) {
            return $response + $this->error(-5, 'Transaction does not exist');
        }

        if ((int) ($params['amount'] ?? 0) !== (int) $transaction->amount) {
            return $response + $this->error(-2, 'Incorrect parameter amount');
        }

        if ((int) ($params['merchant_prepare_id'] ?? 0) !== $transaction->id) {
            return $response + $this->error(-6, 'Transaction does not exist');
        }

        if ($transaction->isPaid()) {
            return $response + ['merchant_confirm_id' => $transaction->id, 'error' => 0, 'error_note' => 'Already confirmed'];
        }

        if ($transaction->status === 'cancelled') {
            return $response + $this->error(-9, 'Transaction cancelled');
        }

        if ((int) ($params['error'] ?? 0) < 0) {
            $transaction->update([
                'status' => 'cancelled',
                'error_code' => $params['error'],
                'error_note' => $params['error_note'] ?? null,
            ]);

            $this->notifyMerchant($transaction);

            return $response + ['error' => 0, 'error_note' => 'Success'];
        }

        if ($transaction->type === 'external') {
            $transaction->update([
                'status' => 'paid',
                'click_paydoc_id' => $params['click_paydoc_id'] ?? null,
            ]);

            $this->notifyMerchant($transaction);

            return $response + [
                'merchant_confirm_id' => $transaction->id,
                'error' => 0,
                'error_note' => 'Success',
            ];
        }

        if ($transaction->type === 'topup') {
            DB::transaction(function () use ($transaction, $params) {
                $transaction->update([
                    'status' => 'paid',
                    'click_paydoc_id' => $params['click_paydoc_id'] ?? null,
                ]);

                User::whereKey($transaction->user_id)->increment('balance', $transaction->amount);
            });

            return $response + [
                'merchant_confirm_id' => $transaction->id,
                'error' => 0,
                'error_note' => 'Success',
            ];
        }

        DB::transaction(function () use ($transaction, $params) {
            $transaction->update([
                'status' => 'paid',
                'click_paydoc_id' => $params['click_paydoc_id'] ?? null,
            ]);

            // Bir foydalanuvchining parallel to'lovlari muddatni ustma-ust yozib yubormasligi uchun.
            User::whereKey($transaction->user_id)->lockForUpdate()->first();

            $existing = Purchase::where('user_id', $transaction->user_id)
                ->where('purchasable_type', $transaction->purchasable_type)
                ->where('purchasable_id', $transaction->purchasable_id)
                ->first();

            // Subscribable turlarga to'langan oylar beriladi; obuna hali faol bo'lsa, ustiga qo'shiladi.
            $expiresAt = is_a($transaction->purchasable_type, Subscribable::class, true)
                ? Purchase::expiryAfter($existing, max(1, (int) $transaction->months))
                : null;

            if ($existing) {
                $existing->update(['price' => $transaction->amount, 'expires_at' => $expiresAt]);
                $purchase = $existing;
            } else {
                $purchase = Purchase::create([
                    'user_id' => $transaction->user_id,
                    'purchasable_type' => $transaction->purchasable_type,
                    'purchasable_id' => $transaction->purchasable_id,
                    'price' => $transaction->amount,
                    'expires_at' => $expiresAt,
                ]);
            }

            // Sotuv qayd etiladi; o'qituvchi resursi bo'lsa — ulushi avtomatik hisobiga tushadi.
            if ($transaction->purchasable) {
                $this->saleServ->record($purchase, $transaction->purchasable, (int) $transaction->amount, TeacherEarning::SOURCE_CLICK);
            }
        });

        return $response + [
            'merchant_confirm_id' => $transaction->id,
            'error' => 0,
            'error_note' => 'Success',
        ];
    }

    /**
     * Tashqi loyihaga to'lov natijasini navbat (queue) orqali yuboradi —
     * Click webhook'i merchant serverini kutib qolmasligi uchun.
     */
    protected function notifyMerchant(ClickTransaction $transaction): void
    {
        if ($transaction->type === 'external' && $transaction->merchant?->callback_url) {
            NotifyMerchantOfPayment::dispatch($transaction)->afterCommit();
        }
    }

    /**
     * @param  array<string, mixed>  $params
     */
    protected function hasValidSignature(array $params, bool $isComplete): bool
    {
        $secretKey = config('services.click.secret_key');

        if (! $secretKey || ! isset($params['sign_string'])) {
            return false;
        }

        return hash_equals($this->signString($params, $isComplete), (string) $params['sign_string']);
    }

    /**
     * @param  array<string, mixed>  $params
     */
    protected function signString(array $params, bool $isComplete): string
    {
        $serviceId = config('services.click.service_id');
        $secretKey = config('services.click.secret_key');

        $parts = [
            $params['click_trans_id'] ?? '',
            $serviceId,
            $secretKey,
            $params['merchant_trans_id'] ?? '',
        ];

        if ($isComplete) {
            $parts[] = $params['merchant_prepare_id'] ?? '';
        }

        $parts[] = $params['amount'] ?? '';
        $parts[] = $params['action'] ?? '';
        $parts[] = $params['sign_time'] ?? '';

        return md5(implode('', $parts));
    }

    /**
     * @return array{error: int, error_note: string}
     */
    protected function error(int $code, string $note): array
    {
        return ['error' => $code, 'error_note' => $note];
    }
}
