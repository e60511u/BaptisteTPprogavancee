@extends('layouts.app')

@section('title', 'Accueil')

@section('styles')
  @vite('resources/css/home.css')
@endsection

@section('content')
  @if ($featured)
    <section class="hero wishflix-hero" aria-labelledby="hero-title">
      <figure class="wishflix-hero__backdrop">
        <img
          src="{{ $featured->cover_url }}"
          alt="Image de couverture de {{ $featured->title }}"
          width="1600"
          height="900"
        />
      </figure>
      <div class="wishflix-hero__veil" aria-hidden="true"></div>

      <div class="hero-content wishflix-hero__content">
        <div class="wishflix-hero__text">
          <p class="wishflix-hero__kicker">À la une WishFlix</p>
          <div class="wishflix-hero__meta">
            <span class="badge badge-primary">A la une</span>
            <span class="badge badge-ghost">{{ $featured->category->name }}</span>
            @if($featured->platforms->isNotEmpty())
              <span class="badge badge-outline">{{ $featured->platforms->pluck('name')->join(', ') }}</span>
            @endif
          </div>

          <h1 id="hero-title" class="wishflix-hero__title">{{ $featured->title }}</h1>
          <p class="wishflix-hero__description">{{ $featured->synopsis }}</p>
          <p class="wishflix-hero__details">{{ $featured->release_year }} | {{ number_format((float) $featured->rating, 1) }}/5 | {{ $featured->playtime_hours }}h de jeu</p>

          <div class="wishflix-hero__actions">
            <a class="btn btn-primary btn-lg" href="{{ route('games.show', $featured->id) }}">Voir la fiche</a>
            <button class="btn btn-outline btn-lg">Ajouter a la wishlist</button>
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($topRated->isNotEmpty())
    <section class="wish-section" aria-labelledby="top-rated-title">
      <header class="wish-section__header">
        <div>
          <h2 class="wish-section__title" id="top-rated-title">Mieux notés</h2>
          <p class="wish-section__subtitle">Les 6 jeux au meilleur score</p>
        </div>
      </header>
      <div class="wish-section__content">
        <div class="wish-home__grid">
          @foreach ($topRated as $game)
            <article class="card movie-card game-card" aria-label="Jeu {{ $game->title }}">
              <figure class="game-card__cover">
                <img src="{{ $game->cover_url }}" alt="Affiche de {{ $game->title }}" width="300" height="450" />
              </figure>
              <div class="card-body game-card__body">
                <div class="game-card__badges">
                  <span class="badge badge-secondary">{{ $game->category->name }}</span>
                  <span class="badge badge-success">{{ ucfirst(str_replace('_', ' ', $game->status)) }}</span>
                </div>
                <h3 class="card-title game-card__title">{{ $game->title }}</h3>
                <p class="game-card__meta">{{ $game->release_year }} @if($game->platforms->isNotEmpty()) - {{ $game->platforms->pluck('name')->join(', ') }} @endif</p>
                <div class="game-card__rating" aria-label="Note moyenne">
                  <span class="game-card__rating-value">{{ number_format((float) $game->rating, 1) }}</span>
                  <span class="game-card__rating-max">/5</span>
                </div>
                <p class="game-card__synopsis">{{ \Illuminate\Support\Str::limit($game->synopsis, 110) }}</p>
                <div class="card-actions game-card__actions">
                  <a class="btn btn-sm btn-ghost" href="{{ route('games.show', $game->id) }}">Details</a>
                  <button class="btn btn-sm btn-outline">Wishlist</button>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <section class="wish-section" aria-labelledby="catalogue-title">
    <header class="wish-section__header">
      <div>
        <h2 class="wish-section__title" id="catalogue-title">Catalogue</h2>
        <p class="wish-section__subtitle">Recherche, filtres et pagination</p>
      </div>
      <div class="wish-section__actions">
        <form method="GET" action="{{ route('home') }}" class="wish-home__filters">
          <label class="form-control wish-home__search" for="game-search">
            <span class="label-text">Rechercher</span>
            <input
              id="game-search"
              name="search"
              type="search"
              class="input input-bordered"
              placeholder="Titre ou mot-cle"
              value="{{ request('search') }}"
            />
          </label>

          <label class="form-control" for="game-category">
            <span class="label-text">Categorie</span>
            <select id="game-category" name="category" class="select select-bordered">
              <option value="">Toutes les catégories</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                  {{ $category->name }} ({{ $category->games_count }})
                </option>
              @endforeach
            </select>
          </label>

          <button class="btn btn-secondary" type="submit">Filtrer</button>
          <a class="btn btn-ghost" href="{{ route('home') }}">Réinitialiser</a>
        </form>
      </div>
    </header>

    <div class="wish-section__stats">
      <div class="stats shadow wish-home__stats" role="group" aria-label="Statistiques catalogue">
        <div class="stat">
          <div class="stat-title">Jeux (page)</div>
          <div class="stat-value text-primary">{{ $games->count() }}</div>
        </div>
        <div class="stat">
          <div class="stat-title">Total résultats</div>
          <div class="stat-value text-secondary">{{ $games->total() }}</div>
        </div>
        <div class="stat">
          <div class="stat-title">Catégories</div>
          <div class="stat-value text-accent">{{ $categories->count() }}</div>
        </div>
      </div>
    </div>

    <div class="wish-section__content">
      <div class="wish-home__grid">
        @forelse ($games as $game)
          <article class="card movie-card game-card" aria-label="Jeu {{ $game->title }}">
            <figure class="game-card__cover">
              <img src="{{ $game->cover_url }}" alt="Affiche de {{ $game->title }}" width="300" height="450" />
            </figure>

            <div class="card-body game-card__body">
              <div class="game-card__badges">
                <span class="badge badge-secondary">{{ $game->category->name }}</span>
                <span class="badge badge-success">{{ ucfirst(str_replace('_', ' ', $game->status)) }}</span>
              </div>

              <h3 class="card-title game-card__title">{{ $game->title }}</h3>
              <p class="game-card__meta">{{ $game->release_year }} @if($game->platforms->isNotEmpty()) - {{ $game->platforms->pluck('name')->join(', ') }} @endif</p>

              <div class="game-card__rating" aria-label="Note moyenne">
                <span class="game-card__rating-value">{{ number_format((float) $game->rating, 1) }}</span>
                <span class="game-card__rating-max">/5</span>
              </div>

              <p class="game-card__synopsis">{{ \Illuminate\Support\Str::limit($game->synopsis, 120) }}</p>

              <div class="card-actions game-card__actions">
                <a class="btn btn-sm btn-ghost" href="{{ route('games.show', $game->id) }}" aria-label="Voir les details de {{ $game->title }}">Details</a>
                <button class="btn btn-sm btn-outline">Wishlist</button>
              </div>
            </div>
          </article>
        @empty
          <p>Aucun jeu pour le moment.</p>
        @endforelse
      </div>

      <div class="mt-6">
        {{ $games->links() }}
      </div>
    </div>
  </section>
@endsection
