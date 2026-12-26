{{-- ================= FOOTER ================= --}}
<footer class="site-footer">
  <div class="wrap footer-inner">
    <p class="footer-brand">{{ $profile['full_name'] }}<span class="footer-dot" aria-hidden="true">.</span></p>

    <nav class="footer-nav" aria-label="Navigasi footer">
      @foreach ($nav as $item)
        <a href="{{ $item['href'] }}">{{ $item['label'] }}</a>
      @endforeach
    </nav>

    <p class="footer-copy">© <span id="year">{{ date('Y') }}</span> {{ $profile['full_name'] }}</p>
  </div>
</footer>
