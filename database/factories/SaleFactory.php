<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Sale;
use App\Models\TeacherEarning;
use App\Models\User;
use App\Support\SaleFees;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * O'qituvchi kitobining sotuvi.
 *
 * @extends Factory<Sale>
 */
class SaleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'buyer_id' => User::factory(),
            'teacher_id' => User::factory(),
            'purchasable_type' => Book::class,
            'purchasable_id' => fake()->numberBetween(1, 1000),
            'price' => fake()->numberBetween(5, 100) * 1000,
            'click_fee' => fn (array $sale) => SaleFees::clickFee($sale['price']),
            'tax' => fn (array $sale) => SaleFees::tax($sale['price']),
            'teacher_amount' => fn (array $sale) => $sale['teacher_id'] ? SaleFees::teacherShare($sale['price']) : 0,
            'platform_amount' => fn (array $sale) => $sale['price'] - $sale['click_fee'] - $sale['tax'] - $sale['teacher_amount'],
            'source' => TeacherEarning::SOURCE_CLICK,
        ];
    }
}
