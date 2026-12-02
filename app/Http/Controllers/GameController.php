<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $games = Game::query()
            ->with(['category', 'platforms'])
            ->when($request->query('category'), fn ($query, $id) => $query->where('category_id', $id))
            ->when($request->query('search'), fn ($query, $search) => $query->where('title', 'like', "%{$search}%"))
            ->orderByDesc('rating')
            ->paginate(9)
            ->withQueryString();

        $featured = Game::with(['category', 'platforms'])->where('featured', true)->first();
        $topRated = Game::with(['category', 'platforms'])->orderByDesc('rating')->limit(6)->get();
        $categories = Category::withCount('games')->orderBy('name')->get();

        return view('home', [
            'games' => $games,
            'categories' => $categories,
            'featured' => $featured,
            'topRated' => $topRated,
        ]);
    }

    public function show(int $id)
    {
        $game = Game::with(['category', 'platforms'])->findOrFail($id);

        return view('game-detail', ['game' => $game]);
    }

    public function create()
    {
        return view('games.create', [
            'categories' => Category::all(),
            'platforms' => Platform::all(),
        ]);
    }

    public function store(StoreGameRequest $request)
    {
        $validated = $request->validated();
        $game = Game::create(Arr::except($validated, 'platform_ids'));
        $game->platforms()->sync($validated['platform_ids'] ?? []);

        return redirect()->route('games.show', $game)->with('success', 'Jeu créé !');
    }

    public function edit(Game $game)
    {
        return view('games.edit', [
            'game' => $game->load('platforms'),
            'categories' => Category::all(),
            'platforms' => Platform::all(),
        ]);
    }

    public function update(UpdateGameRequest $request, Game $game)
    {
        $validated = $request->validated();
        $game->update(Arr::except($validated, 'platform_ids'));
        $game->platforms()->sync($validated['platform_ids'] ?? []);

        return redirect()->route('games.show', $game)->with('success', 'Jeu mis à jour !');
    }

    public function destroy(Game $game)
    {
        $game->platforms()->detach();
        $game->delete();

        return redirect()->route('home')->with('success', 'Jeu supprimé !');
    }

    public function wishlist()
    {
        return view('wishlist');
    }

    public function login()
    {
        return view('login');
    }
}
