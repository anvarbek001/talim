<?php

use App\Jobs\NotifyMerchantOfPayment;
use App\Models\ClickTransaction;
use Illuminate\Cache\Events\CacheFailedOver;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Session;

/**
 * Redis'ni yopiq portga yo'naltiradi — "Redis ishlamayapti" holati.
 */
function simulateRedisOutage(): void
{
    foreach (['default', 'cache', 'session'] as $connection) {
        config(["database.redis.{$connection}.port" => 1]);
    }

    Redis::purge();
    Cache::forgetDriver(['redis', 'redis_session', 'failover', 'session_failover']);
}

test('redis uses the predis client with a short timeout by default', function () {
    expect(config('database.redis.client'))->toBe('predis');

    foreach (['default', 'cache', 'session'] as $connection) {
        expect(config("database.redis.{$connection}.timeout"))->toBe(1.0);
    }

    expect(config('database.redis.session.database'))->not->toBe(config('database.redis.cache.database'));
});

test('the failover cache falls back to the database when redis is down', function () {
    simulateRedisOutage();
    Event::fake([CacheFailedOver::class]);

    Cache::store('failover')->put('redis-outage-key', 'saqlandi', 60);

    expect(Cache::store('failover')->get('redis-outage-key'))->toBe('saqlandi');
    expect(Cache::store('database')->get('redis-outage-key'))->toBe('saqlandi');
    Event::assertDispatched(CacheFailedOver::class);
});

test('the failover session driver keeps sessions working when redis is down', function () {
    simulateRedisOutage();
    config(['session.store' => null]);

    $handler = Session::driver('failover')->getHandler();
    $handler->write('session-id-123', 'payload');

    expect($handler->read('session-id-123'))->toBe('payload');
    expect(Cache::store('database')->get('session-id-123'))->toBe('payload');
});

test('the failover queue stores jobs in the database when redis is down', function () {
    simulateRedisOutage();

    Queue::connection('failover')->push(new NotifyMerchantOfPayment(new ClickTransaction));

    expect(DB::table('jobs')->count())->toBe(1);
});
