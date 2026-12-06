<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
{
    return [
        'code'      => fake()->unique()->numerify('MEM-####'),
        'name'      => fake()->name(),
        'email'     => fake()->optional(0.8)->unique()->safeEmail(),
        'phone'     => fake()->optional(0.8)->numerify('0## ### ###'),
        'joined_at' => fake()->dateTimeBetween('2026-09-01', '2026-12-01'),
    ];
}
}
