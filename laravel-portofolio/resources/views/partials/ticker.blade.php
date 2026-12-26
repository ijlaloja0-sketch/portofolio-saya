{{-- ================= TICKER ATAS ================= --}}
<div class="ticker" aria-hidden="true">
  <div class="ticker-track">
    @for ($group = 0; $group < 2; $group++)
      <ul class="ticker-group">
        @foreach ($items as $item)
          <li>{{ $item }}</li>
        @endforeach
      </ul>
    @endfor
  </div>
</div>
