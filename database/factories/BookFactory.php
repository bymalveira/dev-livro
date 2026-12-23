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
            'name' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'author' => fake()->name(),
            'genre' => fake()->randomElement([
                'Ficção',
                'Romance',
                'Fantasia',
                'Suspense',
                'Biografia',
                'Tecnologia',
            ]),
            'year_of_publication' => (int) fake()->year(),
        ];
    }
}
