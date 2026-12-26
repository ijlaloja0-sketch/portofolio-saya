<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $meta['title'] }}</title>
  <meta name="description" content="{{ $meta['description'] }}">
  <meta name="author" content="{{ $meta['author'] }}">
  <meta name="theme-color" content="{{ $meta['theme_color'] }}">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="{{ $meta['locale'] }}">
  <meta property="og:title" content="{{ $meta['title'] }}">
  <meta property="og:description" content="{{ $meta['og_description'] }}">
  <meta property="og:image" content="{{ asset($profile['photo']) }}">

  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ $meta['asset_version'] }}">

  <script>
    {{-- Penanda bahwa JavaScript aktif. Jika main.js gagal dimuat, class "js" dilepas
         supaya seluruh konten tetap terlihat (tidak tersembunyi oleh animasi reveal). --}}
    document.documentElement.classList.add('js');
    setTimeout(function () {
      if (!window.__pfReady) document.documentElement.classList.remove('js');
    }, 2500);
  </script>
</head>
<body id="top">
  <a class="skip-link" href="#main">Lewati ke konten utama</a>

  @include('partials.ticker', ['items' => $ticker])
  @include('partials.header', ['profile' => $profile, 'nav' => $nav])

  <main id="main">
    @yield('content')
  </main>

  @include('partials.footer', ['profile' => $profile, 'nav' => $nav])

  <a class="to-top" id="to-top" href="#top" aria-label="Kembali ke atas">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="square" stroke-linejoin="miter" aria-hidden="true"><path d="M12 20V4M5 11l7-7 7 7"/></svg>
  </a>

  <script src="{{ asset('assets/js/main.js') }}?v={{ $meta['asset_version'] }}" defer></script>
</body>
</html>
