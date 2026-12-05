<?php

namespace Database\Factories;

use App\Enums\GameType;
use App\Models\GameSet;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<GameSet>
 */
class GameSetFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'game' => GameType::Quiz,
            'name' => fake()->words(2, true),
            'token' => Str::random(32),
        ];
    }

    public function game(GameType $game): static
    {
        return $this->state(fn () => ['game' => $game]);
    }
}
