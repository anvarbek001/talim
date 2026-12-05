<?php

namespace Database\Factories;

use App\Models\TeacherPayout;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeacherPayout>
 */
class TeacherPayoutFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'teacher_id' => User::factory(),
            'admin_id' => User::factory(),
            'amount' => fake()->numberBetween(5, 100) * 1000,
            'note' => null,
        ];
    }
}
