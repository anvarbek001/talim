<?php

namespace Database\Factories;

use App\Models\PlatformClick;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlatformClick>
 */
class PlatformClickFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'platform' => 'instagram',
            'visitor_id' => fake()->uuid(),
            'is_mobile' => true,
            'registered_at' => null,
        ];
    }
}
