<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $meusLivros = [
            [
                'name' => 'O Cortiço',
                'description' => 'Romance naturalista que retrata a vida cotidiana e as relações sociais em um cortiço no Rio de Janeiro.',
                'author' => 'Aluísio Azevedo',
                'genre' => 'Romance',
                'year_of_publication' => 1890,
            ],
            [
                'name' => 'Vidas Secas',
                'description' => 'A jornada de uma família de retirantes nordestinos lutando para sobreviver à seca e à miséria.',
                'author' => 'Graciliano Ramos',
                'genre' => 'Drama',
                'year_of_publication' => 1938,
            ],
            [
                'name' => 'Duna',
                'description' => 'Em um planeta desértico onde a especiaria melange é o bem mais valioso do universo, Paul Atreides enfrenta intrigas políticas.',
                'author' => 'Frank Herbert',
                'genre' => 'Ficção Científica',
                'year_of_publication' => 1965,
            ],
        ];
        foreach ($meusLivros as $livro) {
            Book::firstOrCreate(
                ['name' => $livro['name'], 'author' => $livro['author']],
                $livro
            );
        }
        Book::factory()->count(10)->create();
    }
}
