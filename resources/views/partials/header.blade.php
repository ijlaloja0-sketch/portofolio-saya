{{-- ================= HEADER ================= --}}
<header class="site-header" id="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="#top" aria-label="{{ $profile['full_name'] }} — kembali ke atas">
      <span class="brand-mark" aria-hidden="true">{{ $profile['brand_mark'] }}</span>
      <span class="brand-name">{{ $profile['full_name'] }}</span>
    </a>

    <nav class="nav" id="primary-nav" aria-label="Navigasi utama">
      @foreach ($nav as $item)
        <a @class(['nav-cta' => $item['is_cta']]) href="{{ $item['href'] }}">{{ $item['label'] }}</a>
      @endforeach
    </nav>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Buka menu navigasi">
      <span></span>
      <span></span>
    </button>
  </div>
  <div class="scroll-progress" id="scroll-progress" aria-hidden="true"></div>
</header>
