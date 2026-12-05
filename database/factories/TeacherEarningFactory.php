<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\TeacherEarning;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeacherEarning>
 */
class TeacherEarningFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = fake()->numberBetween(5, 100) * 1000;

        return [
            'teacher_id' => User::factory(),
            'buyer_id' => User::factory(),
            'purchase_id' => null,
            'purchasable_type' => Book::class,
            'purchasable_id' => fake()->numberBetween(1, 1000),
            'price' => $price,
            'amount' => $price,
            'source' => TeacherEarning::SOURCE_BALANCE,
        ];
    }
}
