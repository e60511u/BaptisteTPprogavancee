<!doctype html>
<html lang="fr" data-theme="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'WishFlix')</title>
    <link
      href="https://cdn.jsdelivr.net/npm/daisyui@5"
      rel="stylesheet"
      type="text/css"
    />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @vite(['resources/css/app.css'])
    @yield('styles')
  </head>
  <body>
    <div class="wishflix-shell">
      @include('partials.nav')

      <main class="wishflix-main" id="contenu-principal">
        @if (session('success'))
          <div role="alert" class="alert alert-success my-4">
            <span>{{ session('success') }}</span>
          </div>
        @endif
        @if (session('error'))
          <div role="alert" class="alert alert-error my-4">
            <span>{{ session('error') }}</span>
          </div>
        @endif
        @yield('content')
      </main>

      <footer class="wishflix-footer" aria-label="Pied de page">
        <p class="wishflix-footer__text">WishFlix - Gaming Catalog</p>
      </footer>
    </div>
  </body>
</html>
