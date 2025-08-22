<?php

namespace Database\Factories;

use App\Models\Movie;
use App\Models\Actor; // Import the Actor model
use Illuminate\Database\Eloquent\Factories\Factory;

class MovieFactory extends Factory
{
    protected $model = Movie::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'poster_path' => $this->faker->imageUrl(),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Movie $movie) {
            // Create 3 fake actors and attach them to the movie
            $actors = Actor::factory()->count(3)->create();
            $movie->actors()->attach($actors);
        });
    }
}