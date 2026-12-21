<?php

namespace Database\Factories;

use App\Models\PayoutRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PayoutRequest>
 */
class PayoutRequestFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'teacher_id' => User::factory(),
            'amount' => fake()->numberBetween(5, 100) * 1000,
            'card_number' => '8600'.fake()->numerify('############'),
            'card_holder' => strtoupper(fake()->name()),
            'status' => PayoutRequest::STATUS_PENDING,
        ];
    }
}
