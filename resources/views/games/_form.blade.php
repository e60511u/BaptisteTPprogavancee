@csrf
@isset($game)
  @method('PUT')
@endisset

<fieldset class="fieldset">
  <legend class="fieldset-legend">Titre</legend>
  <input type="text" name="title" class="input w-full" value="{{ old('title', $game->title ?? '') }}" />
  @error('title') <p class="label text-error">{{ $message }}</p> @enderror
</fieldset>

<fieldset class="fieldset">
  <legend class="fieldset-legend">Synopsis</legend>
  <textarea name="synopsis" class="textarea w-full h-28">{{ old('synopsis', $game->synopsis ?? '') }}</textarea>
  @error('synopsis') <p class="label text-error">{{ $message }}</p> @enderror
</fieldset>

<div class="grid sm:grid-cols-3 gap-3">
  <fieldset class="fieldset">
    <legend class="fieldset-legend">Année de sortie</legend>
    <input type="number" name="release_year" class="input w-full" value="{{ old('release_year', $game->release_year ?? '') }}" />
    @error('release_year') <p class="label text-error">{{ $message }}</p> @enderror
  </fieldset>

  <fieldset class="fieldset">
    <legend class="fieldset-legend">Note (sur 10)</legend>
    <input type="number" step="0.1" name="rating" class="input w-full" value="{{ old('rating', $game->rating ?? '') }}" />
    @error('rating') <p class="label text-error">{{ $message }}</p> @enderror
  </fieldset>

  <fieldset class="fieldset">
    <legend class="fieldset-legend">Durée (heures)</legend>
    <input type="number" name="playtime_hours" class="input w-full" value="{{ old('playtime_hours', $game->playtime_hours ?? '') }}" />
    @error('playtime_hours') <p class="label text-error">{{ $message }}</p> @enderror
  </fieldset>
</div>

<fieldset class="fieldset">
  <legend class="fieldset-legend">URL de la jaquette</legend>
  <input type="text" name="cover_url" class="input w-full" placeholder="https://…" value="{{ old('cover_url', $game->cover_url ?? '') }}" />
  @error('cover_url') <p class="label text-error">{{ $message }}</p> @enderror
</fieldset>

<div class="grid sm:grid-cols-2 gap-3">
  <fieldset class="fieldset">
    <legend class="fieldset-legend">Statut</legend>
    <select name="status" class="select w-full">
      @foreach (['released' => 'Sorti', 'upcoming' => 'À venir', 'early_access' => 'Accès anticipé'] as $value => $label)
        <option value="{{ $value }}" @selected(old('status', $game->status ?? 'released') === $value)>{{ $label }}</option>
      @endforeach
    </select>
    @error('status') <p class="label text-error">{{ $message }}</p> @enderror
  </fieldset>

  <fieldset class="fieldset">
    <legend class="fieldset-legend">Catégorie</legend>
    <select name="category_id" class="select w-full">
      <option value="">-- Choisir --</option>
      @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected((int) old('category_id', $game->category_id ?? 0) === $category->id)>{{ $category->name }}</option>
      @endforeach
    </select>
    @error('category_id') <p class="label text-error">{{ $message }}</p> @enderror
  </fieldset>
</div>

<fieldset class="fieldset bg-base-100 border border-base-300 rounded-box p-4">
  <legend class="fieldset-legend">Plateformes</legend>
  <div class="flex flex-wrap gap-4">
    @foreach ($platforms as $platform)
      <label class="label">
        <input
          type="checkbox"
          name="platform_ids[]"
          value="{{ $platform->id }}"
          class="checkbox checkbox-primary"
          @checked(in_array($platform->id, old('platform_ids', isset($game) ? $game->platforms->pluck('id')->all() : [])))
        />
        {{ $platform->name }}
      </label>
    @endforeach
  </div>
  @error('platform_ids') <p class="label text-error">{{ $message }}</p> @enderror
  @error('platform_ids.*') <p class="label text-error">{{ $message }}</p> @enderror
</fieldset>

<fieldset class="fieldset">
  <input type="hidden" name="featured" value="0" />
  <label class="label">
    <input type="checkbox" name="featured" value="1" class="toggle toggle-primary" @checked((bool) old('featured', $game->featured ?? false)) />
    À la une
  </label>
  @error('featured') <p class="label text-error">{{ $message }}</p> @enderror
</fieldset>
