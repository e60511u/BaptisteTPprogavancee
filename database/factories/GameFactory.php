<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Game>
 */
class GameFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(fake()->numberBetween(2, 4), true);

        return [
            'title' => ucwords($title),
            'synopsis' => fake()->paragraph(),
            'release_year' => fake()->numberBetween(2005, 2026),
            'rating' => fake()->randomFloat(1, 3.5, 5.0),
            'playtime_hours' => fake()->numberBetween(5, 150),
            'cover_url' => 'https://via.assets.so/game.png?id=' . fake()->unique()->numberBetween(10, 999) . '&q=95&w=300&h=450&fit=cover',
            'featured' => false,
            'status' => fake()->randomElement(['released', 'upcoming', 'early_access']),
            'category_id' => Category::factory(),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn () => ['featured' => true]);
    }
}
