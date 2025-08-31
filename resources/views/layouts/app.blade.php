<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>{{ config('app.name', 'MiniShop') }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
  <style>.grid{display:grid;gap:1rem;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));}</style>
</head>
<body>
  <nav class="container">
    <ul><li><strong><a href="{{ route('home') }}">MiniShop</a></strong></li></ul>
    <ul>
      <li><a href="{{ route('admin.products.index') }}">Admin</a></li>
      <li><a href="/health.php">health</a></li>
      <li>
        <form method="get" action="{{ route('home') }}">
          <input name="q" placeholder="Search…" value="{{ $q ?? '' }}">
        </form>
      </li>
    </ul>
  </nav>
  <main class="container">
    @if(session('ok')) <mark>{{ session('ok') }}</mark> @endif
    @yield('content')
  </main>
</body>
</html>
