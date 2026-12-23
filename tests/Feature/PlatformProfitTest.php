<?php

use App\Models\AllAccessPlan;
use App\Models\Book;
use App\Models\ClickTransaction;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\TeacherEarning;
use App\Models\TeacherPayout;
use App\Models\User;
use App\Services\AdminStatisticsService;
use App\Services\PlatformProfitService;
use App\Services\PurchaseService;
use App\Services\TeacherEarningService;
use App\Support\SaleFees;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

function profitUser(string $role, int $balance = 0, array $attributes = []): User
{
    $user = User::factory()->create($attributes);
    $user->forceFill(['balance' => $balance])->save();
    $user->assignRole($role);

    return $user;
}

test('a teacher subscription sale keeps 2% for click and 1% for tax', function () {
    $teacher = profitUser('teacher', 0, ['subscription_price' => 30000]);

    app(PurchaseService::class)->purchase(profitUser('student', 30000), $teacher);

    $sale = Sale::sole();
    expect($sale->only(['price', 'click_fee', 'tax', 'teacher_amount', 'platform_amount']))
        ->toBe(['price' => 30000, 'click_fee' => 600, 'tax' => 300, 'teacher_amount' => 29100, 'platform_amount' => 0])
        ->and($sale->teacher_id)->toBe($teacher->id)
        ->and($teacher->fresh()->balance)->toBe(29100);
});

test('a platform plan sale leaves the rest as profit and renewals are kept as separate sales', function () {
    $teacher = profitUser('teacher', 1000000);
    $plan = AllAccessPlan::current();

    app(PurchaseService::class)->purchase($teacher, $plan);
    Purchase::sole()->update(['expires_at' => now()->subDay()]);
    app(PurchaseService::class)->purchase($teacher, $plan);

    $totals = app(PlatformProfitService::class)->totals();
    expect(Purchase::count())->toBe(1)
        ->and($totals['sales_count'])->toBe(2)
        ->and($totals['gross'])->toBe(2 * $plan->price)
        ->and($totals['teacher_amount'])->toBe(0)
        ->and($totals['profit'])->toBe(2 * ($plan->price - SaleFees::clickFee($plan->price) - SaleFees::tax($plan->price)));
});

test('the parts of any price always add up', function (int $price) {
    $parts = SaleFees::clickFee($price) + SaleFees::tax($price) + SaleFees::teacherShare($price);

    expect($parts)->toBe($price);
})->with([1, 33, 49, 999, 12345, 230000]);

test('the profit page shows the split, the period and paginated sales', function () {
    $admin = profitUser('admin');
    Sale::factory()->count(11)->create(['teacher_id' => null, 'purchasable_type' => AllAccessPlan::class, 'price' => 100000]);
    Sale::factory()->create(['teacher_id' => null, 'purchasable_type' => AllAccessPlan::class, 'price' => 100000, 'created_at' => now()->subYears(2)]);

    $this->actingAs($admin)->get(route('admin.profit'))->assertOk()
        ->assertSee("1 067 000 so'm")->assertSee("22 000 so'm")->assertSee("11 000 so'm")
        ->assertSee('Premium paket')->assertSee('1–10 / jami 11 ta');

    $this->actingAs($admin)->get(route('admin.profit', ['davr' => 'hammasi']))
        ->assertSee("1 164 000 so'm")->assertSee('davr=hammasi&amp;sotuvlar=2#sotuvlar', false);
    $this->actingAs($admin)->get(route('admin.profit', ['davr' => ['massiv']]))->assertOk();

    $this->actingAs(profitUser('teacher'))->get(route('admin.profit'))->assertForbidden();
});

test('the teacher sees what was withheld on the wallet page', function () {
    $teacher = profitUser('teacher');
    TeacherEarning::factory()->create(['teacher_id' => $teacher->id, 'price' => 50000, 'amount' => 48500]);

    $this->actingAs($teacher)->get(route('teacher-wallet.index'))->assertOk()
        ->assertSee('qolgan 97% balansingizga')->assertSee("1 500 so'm")->assertSee("+48 500 so'm");
});

test('old sales are imported with the money that was really credited', function () {
    $teacher = profitUser('teacher');
    $buyer = profitUser('teacher');
    $plan = AllAccessPlan::current();
    $book = Book::create(['user_id' => $teacher->id, 'title' => 'Kitob', 'price' => 10000]);

    $bookPurchase = $book->purchases()->create(['user_id' => $buyer->id, 'price' => 10000]);
    TeacherEarning::factory()->create([
        'teacher_id' => $teacher->id, 'buyer_id' => $buyer->id, 'purchase_id' => $bookPurchase->id,
        'purchasable_id' => $book->id, 'price' => 10000, 'amount' => 10000,
    ]);

    Purchase::create(['user_id' => $buyer->id, 'purchasable_type' => AllAccessPlan::class, 'purchasable_id' => $plan->id, 'price' => 200000]);
    foreach ([300000, 200000] as $amount) {
        ClickTransaction::create([
            'user_id' => $buyer->id, 'type' => 'purchase', 'purchasable_type' => AllAccessPlan::class,
            'purchasable_id' => $plan->id, 'amount' => $amount, 'status' => 'paid',
        ]);
    }

    $migration = require database_path('migrations/2026_12_18_140000_create_sales_table.php');
    $migration->down();
    $migration->up();

    expect(Schema::hasTable('sales'))->toBeTrue()
        ->and(DB::table('sales')->orderBy('id')->get(['price', 'teacher_amount', 'platform_amount'])->map(fn ($row) => array_map(intval(...), (array) $row))->all())->toBe([
            ['price' => 10000, 'teacher_amount' => 10000, 'platform_amount' => -300],
            ['price' => 300000, 'teacher_amount' => 0, 'platform_amount' => 291000],
            ['price' => 200000, 'teacher_amount' => 0, 'platform_amount' => 194000],
        ]);
});

function oldFullyCreditedSale(User $teacher, int $price): Sale
{
    $earning = TeacherEarning::factory()->create(['teacher_id' => $teacher->id, 'price' => $price, 'amount' => $price]);

    return Sale::factory()->create([
        ...$earning->only(['teacher_id', 'buyer_id', 'purchasable_type', 'purchasable_id', 'price', 'source', 'created_at']),
        'teacher_amount' => $price,
    ]);
}

test('old fully credited sales are corrected once and only with --apply', function () {
    $teacher = profitUser('teacher', 150000);
    $subscription = oldFullyCreditedSale($teacher, 30000);
    $book = oldFullyCreditedSale($teacher, 120000);

    $this->artisan('sales:correct-old')->expectsOutputToContain("Hech narsa o'zgarmadi")->assertSuccessful();
    expect($teacher->fresh()->balance)->toBe(150000)
        ->and($subscription->fresh()->platform_amount)->toBe(-900);

    $this->artisan('sales:correct-old --apply')->expectsOutputToContain("4 500 so'm ayrildi")->assertSuccessful();
    $this->artisan('sales:correct-old --apply')->expectsOutputToContain("eski sotuv yo'q")->assertSuccessful();

    expect($teacher->fresh()->balance)->toBe(145500)
        ->and($subscription->fresh()->only(['teacher_amount', 'platform_amount']))->toBe(['teacher_amount' => 29100, 'platform_amount' => 0])
        ->and($book->fresh()->only(['teacher_amount', 'platform_amount']))->toBe(['teacher_amount' => 116400, 'platform_amount' => 0])
        ->and((int) TeacherEarning::sum('amount'))->toBe(145500);
});

test('an old sale is left alone when the teacher has already been paid', function () {
    $teacher = profitUser('teacher', 20000);
    $sale = oldFullyCreditedSale($teacher, 30000);
    TeacherPayout::factory()->create(['teacher_id' => $teacher->id, 'amount' => 30000]);

    $this->artisan('sales:correct-old --apply')->expectsOutputToContain('Qoldirildi')->assertSuccessful();

    expect($teacher->fresh()->balance)->toBe(20000)
        ->and($sale->fresh()->teacher_amount)->toBe(30000);
});

test('with --debt an already paid sale is corrected and withheld from the next income', function () {
    $teacher = profitUser('teacher', 0, ['subscription_price' => 30000]);
    $sale = oldFullyCreditedSale($teacher, 30000);
    TeacherPayout::factory()->create(['teacher_id' => $teacher->id, 'amount' => 30000]);

    $this->artisan('sales:correct-old --debt')->expectsOutputToContain("Hech narsa o'zgarmadi")->assertSuccessful();
    expect($teacher->fresh()->balance)->toBe(0);

    $this->artisan('sales:correct-old --apply --debt')->expectsOutputToContain("900 so'm ayrildi")->assertSuccessful();
    $this->artisan('sales:correct-old --apply --debt')->expectsOutputToContain("eski sotuv yo'q")->assertSuccessful();

    expect($teacher->fresh()->balance)->toBe(-900)
        ->and($sale->fresh()->only(['teacher_amount', 'platform_amount']))->toBe(['teacher_amount' => 29100, 'platform_amount' => 0]);
    $this->actingAs($teacher->fresh())->get(route('teacher-wallet.index'))->assertOk()->assertSee('Balansingiz manfiy');

    app(PurchaseService::class)->purchase(profitUser('student', 30000), $teacher->fresh());

    expect($teacher->fresh()->balance)->toBe(28200)
        ->and(app(TeacherEarningService::class)->withdrawable($teacher->fresh()))->toBe(28200);
});

test('after the correction the dashboard shows the same figures as the profit page', function () {
    $teacher = profitUser('teacher');
    oldFullyCreditedSale($teacher, 30000);
    oldFullyCreditedSale($teacher, 120000);
    Sale::factory()->create(['teacher_id' => null, 'purchasable_type' => AllAccessPlan::class, 'price' => 210000]);

    $this->artisan('sales:correct-old --apply --debt')->assertSuccessful();

    $overview = app(AdminStatisticsService::class)->overview();
    expect($overview)->toMatchArray([
        'purchases_count' => 3, 'gross_revenue' => 360000, 'teacher_payouts' => 145500,
        'click_fee' => 7200, 'tax' => 3600, 'platform_profit' => 203700,
    ])->and(app(PlatformProfitService::class)->totals()['profit'])->toBe(203700)
        ->and(app(AdminStatisticsService::class)->monthlyRevenue()->last()['platform_profit'])->toBe(203700);
});
