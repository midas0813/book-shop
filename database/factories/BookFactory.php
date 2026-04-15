<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Author;
use App\Models\Book;

class BookFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Book::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $authorId = Author::inRandomOrder()->first()->id;
        return [
            'author_id' => $authorId,
            'title' => fake()->sentence(4),
            'isbn' => fake()->word(),
            'publication_year' => fake()->numberBetween(1900, 2025),
            'genre' => fake()->randomElement(\App\Enums\BookGenreEnum::cases()),
        ];
    }
}
