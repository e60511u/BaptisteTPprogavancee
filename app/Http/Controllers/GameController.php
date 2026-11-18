<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;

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

    public function wishlist()
    {
        return view('wishlist');
    }

    public function login()
    {
        return view('login');
    }
}
