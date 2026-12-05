<?php

namespace Database\Factories;

use App\Enums\FeedbackStatus;
use App\Models\Feedback;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Feedback>
 */
class FeedbackFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'name' => fake()->firstName(),
            'role' => null,
            'rating' => fake()->numberBetween(3, 5),
            'message' => fake()->sentence(12),
            'status' => FeedbackStatus::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => ['status' => FeedbackStatus::Approved]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => ['status' => FeedbackStatus::Rejected]);
    }
}
