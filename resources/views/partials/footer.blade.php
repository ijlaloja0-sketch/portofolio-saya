{{-- ================= FOOTER ================= --}}
<footer class="site-footer">
  <div class="wrap footer-inner">
    <p class="footer-brand">{{ $profile['full_name'] }}<span class="footer-dot" aria-hidden="true">.</span></p>

    <nav class="footer-nav" aria-label="Navigasi footer">
      @foreach ($nav as $item)
        <a href="{{ $item['href'] }}">{{ $item['label'] }}</a>
      @endforeach
    </nav>

    @if (! empty($socials))
      <ul class="footer-socials" aria-label="Media sosial">
        @foreach ($socials as $social)
          <li>
            <a href="{{ $social['href'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }}: {{ $social['handle'] }}">
              @include('partials.social-icon', ['platform' => $social['platform']])
            </a>
          </li>
        @endforeach
      </ul>
    @endif

    <p class="footer-copy">© <span id="year">{{ date('Y') }}</span> {{ $profile['full_name'] }}</p>
  </div>
</footer>
