<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        $faker = fake('pt_BR');

        return [
            'name' => 'Livro ' . ucfirst($faker->words(2, true)),
            'description' => $faker->realText(150),
            'author' => $faker->name(),
            'genre' => $faker->randomElement(['Romance', 'Fantasia', 'Ficção Científica', 'Drama', 'Suspense', 'Biografia']),
            'year_of_publication' => $faker->numberBetween(1950, (int) date('Y')),
        ];
    }
}
