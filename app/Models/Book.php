<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description', 'author', 'genre_id', 'year_of_publication'])]
class Book extends Model
{
    use HasFactory;
    protected function casts(): array
    {
        return [
            'year_of_publication' => 'integer'
        ];
    }
}
