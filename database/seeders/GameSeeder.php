<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $platforms = Platform::all();
        $categories = Category::all()->keyBy('name');

        $baseGames = [
            [
                'title' => 'The Witcher 3',
                'synopsis' => 'Incarnez Geralt de Riv, un chasseur de monstres professionnel, dans un monde ouvert fantastique rempli de quêtes épiques et de choix moraux difficiles.',
                'release_year' => 2015,
                'rating' => 4.8,
                'playtime_hours' => 100,
                'cover_url' => 'https://via.assets.so/game.png?id=1&q=95&w=300&h=450&fit=cover',
                'featured' => true,
                'status' => 'released',
                'category_id' => $categories['RPG']->id,
                'platform_names' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Elden Ring',
                'synopsis' => "Un RPG d'action en monde ouvert développé par FromSoftware et George R.R. Martin.",
                'release_year' => 2022,
                'rating' => 4.9,
                'playtime_hours' => 80,
                'cover_url' => 'https://via.assets.so/game.png?id=2&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'released',
                'category_id' => $categories['Action']->id,
                'platform_names' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Cyberpunk 2077',
                'synopsis' => 'Plongez dans Night City, une mégalopole obsédée par le pouvoir, le glamour et les modifications corporelles.',
                'release_year' => 2020,
                'rating' => 4.5,
                'playtime_hours' => 60,
                'cover_url' => 'https://via.assets.so/game.png?id=3&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'released',
                'category_id' => $categories['RPG']->id,
                'platform_names' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Red Dead Redemption 2',
                'synopsis' => "L'épopée de hors-la-loi Arthur Morgan et de la bande de Dutch van der Linde.",
                'release_year' => 2018,
                'rating' => 4.7,
                'playtime_hours' => 90,
                'cover_url' => 'https://via.assets.so/game.png?id=4&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'released',
                'category_id' => $categories['Aventure']->id,
                'platform_names' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Hollow Knight',
                'synopsis' => "Explorez un royaume souterrain en ruines dans ce metroidvania exigeant et atmosphérique.",
                'release_year' => 2017,
                'rating' => 4.6,
                'playtime_hours' => 40,
                'cover_url' => 'https://via.assets.so/game.png?id=5&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'released',
                'category_id' => $categories['Action']->id,
                'platform_names' => ['PC', 'PS5', 'Switch'],
            ],
            [
                'title' => 'Civilization VI',
                'synopsis' => "Bâtissez un empire capable de résister au passage du temps dans ce jeu de stratégie au tour par tour.",
                'release_year' => 2016,
                'rating' => 4.4,
                'playtime_hours' => 120,
                'cover_url' => 'https://via.assets.so/game.png?id=6&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'released',
                'category_id' => $categories['Strategie']->id,
                'platform_names' => ['PC', 'Switch'],
            ],
        ];

        foreach ($baseGames as $data) {
            $platformNames = $data['platform_names'];
            unset($data['platform_names']);
            $game = Game::create($data);
            $game->platforms()->attach($platforms->whereIn('name', $platformNames)->pluck('id'));
        }

        // Complète avec des jeux variés via la factory (US1 ex3) pour atteindre ~20 jeux.
        $existing = Game::count();
        $toCreate = max(0, 20 - $existing);
        if ($toCreate > 0) {
            Game::factory()
                ->count($toCreate)
                ->recycle($categories->values())
                ->create()
                ->each(fn (Game $game) => $game->platforms()->attach(
                    $platforms->random(rand(1, 3))->pluck('id')
                ));
        }

        // Garantit au moins un jeu "featured".
        if (! Game::where('featured', true)->exists()) {
            Game::factory()->featured()->recycle($categories->values())->create()
                ->platforms()->attach($platforms->random(2)->pluck('id'));
        }
    }
}
