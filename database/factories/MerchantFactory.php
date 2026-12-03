<?php

namespace Database\Factories;

use App\Models\Merchant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Merchant>
 */
class MerchantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'api_key_hash' => Merchant::hashApiKey('tk_'.Str::random(40)),
            'secret' => Str::random(48),
            'callback_url' => fake()->url(),
            'return_url' => fake()->url(),
            'is_active' => true,
        ];
    }

    public function withApiKey(string $apiKey): static
    {
        return $this->state(fn () => ['api_key_hash' => Merchant::hashApiKey($apiKey)]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
