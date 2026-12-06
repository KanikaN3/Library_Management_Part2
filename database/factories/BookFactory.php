<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
{
    return [
        'isbn'     => fake()->unique()->isbn13(),
        'title'    => rtrim(fake()->sentence(3), '.'),
        'author'   => fake()->name(),
        'category' => fake()->randomElement(\App\Models\Book::CATEGORIES),
        'year'     => fake()->numberBetween(1990, 2026),
        'copies'   => fake()->numberBetween(0, 6),
        'shelf'    => fake()->randomElement(['A', 'B', 'C', 'D']) . '-' . fake()->numberBetween(10, 20),
    ];
}
}
