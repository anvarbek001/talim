<?php

namespace Database\Factories;

use App\Enums\SuggestionStatus;
use App\Enums\SuggestionType;
use App\Models\Suggestion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Suggestion>
 */
class SuggestionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => fake()->randomElement(SuggestionType::cases()),
            'message' => fake()->sentence(12),
            'page_url' => fake()->url(),
            'status' => SuggestionStatus::New,
        ];
    }

    public function bug(): static
    {
        return $this->state(fn (array $attributes) => ['type' => SuggestionType::Bug]);
    }

    public function resolved(): static
    {
        return $this->state(fn (array $attributes) => ['status' => SuggestionStatus::Resolved]);
    }
}
