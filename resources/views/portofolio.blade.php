@extends('layouts.app')

@section('content')
  {{-- ================= HERO ================= --}}
  <section class="hero" aria-labelledby="hero-title">
    <div class="wrap hero-grid">
      <div class="hero-copy">
        <p class="chip"><span class="chip-dot" aria-hidden="true"></span>{{ $profile['role'] }}</p>
        <h1 class="hero-title" id="hero-title">
          <span class="hero-line">{{ $profile['first_name'] }}</span>
          <span class="hero-line hero-line--outline">{{ $profile['last_name'] }}<span class="hero-dot" aria-hidden="true">.</span></span>
        </h1>
        <p class="hero-lead">{{ $profile['role'] }} yang ingin menjadi <mark>developer</mark> &amp; sedang belajar membangun web dengan <strong>Laravel</strong>.</p>

        <div class="hero-actions">
          <a class="btn btn-ink" href="#tentang">
            Kenali saya
            <svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="square" stroke-linejoin="miter" aria-hidden="true"><path d="M12 4v16M5 13l7 7 7-7"/></svg>
          </a>
          <a class="btn btn-ghost" href="#pendidikan">
            Lihat pendidikan
            <svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="square" stroke-linejoin="miter" aria-hidden="true"><path d="M4 12h16M13 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>

      <div class="hero-visual">
        <figure class="hero-figure">
          <img src="{{ asset($profile['photo']) }}" alt="{{ $profile['photo_alt'] }}" width="960" height="1280" fetchpriority="high" decoding="async">
          <figcaption><span>{{ $profile['full_name'] }}</span><span>{{ $profile['major'] }}</span></figcaption>
        </figure>
        <span class="sticker sticker--one" aria-hidden="true">{{ $profile['stickers'][0] }}</span>
        <span class="sticker sticker--two" aria-hidden="true">{{ $profile['stickers'][1] }}</span>
      </div>
    </div>

    <div class="wrap">
      <dl class="hero-facts">
        <div>
          <dt>Kampus</dt>
          <dd>{{ $profile['campus'] }}</dd>
        </div>
        <div>
          <dt>Jurusan</dt>
          <dd>{{ $profile['major'] }}</dd>
        </div>
        <div>
          <dt>Fokus</dt>
          <dd>{{ $profile['focus'] }}</dd>
        </div>
      </dl>
    </div>
  </section>

  {{-- ================= MARQUEE ================= --}}
  <div class="marquee" aria-hidden="true">
    <div class="marquee-track">
      @for ($group = 0; $group < 2; $group++)
        <ul class="marquee-group">
          @foreach ($marquee as $item)
            <li>{{ $item }}</li>
          @endforeach
        </ul>
      @endfor
    </div>
  </div>

  {{-- ================= TENTANG ================= --}}
  <section class="section about" id="tentang" aria-labelledby="tentang-title">
    <div class="wrap about-grid">
      <div class="about-head reveal">
        <p class="section-label"><span>01</span> Tentang</p>
        <h2 class="section-title" id="tentang-title">Kenalan dulu.</h2>
      </div>

      <div class="about-body">
        <p class="about-lead reveal">
          Halo, saya {{ $profile['full_name'] }}, mahasiswa jurusan {{ $profile['major'] }} di {{ $profile['campus'] }}.
          Saya ingin menjadi <mark>developer</mark> dan sedang belajar membangun web dengan <strong>Laravel</strong>.
        </p>

        <dl class="about-facts reveal" style="--delay: 90ms">
          <div>
            <dt>Sedang belajar</dt>
            <dd>{{ $profile['learning'] }}</dd>
          </div>
          <div>
            <dt>Cita-cita</dt>
            <dd>{{ $profile['focus'] }}</dd>
          </div>
          <div>
            <dt>Waktu luang</dt>
            <dd>{{ $profile['hobby_summary'] }}</dd>
          </div>
        </dl>
      </div>
    </div>
  </section>

  {{-- ================= PENDIDIKAN ================= --}}
  <section class="section education" id="pendidikan" aria-labelledby="pendidikan-title">
    <div class="wrap">
      <header class="section-head reveal">
        <div>
          <p class="section-label"><span>02</span> Pendidikan</p>
          <h2 class="section-title" id="pendidikan-title">Riwayat pendidikan</h2>
        </div>
        <p class="section-sub">Dari sekolah dasar sampai bangku kuliah.</p>
      </header>

      <ol class="edu-list">
        @foreach ($education as $item)
          <li class="edu-item reveal" @if ($item['delay'] > 0) style="--delay: {{ $item['delay'] }}ms" @endif>
            <span class="edu-num" aria-hidden="true">{{ $item['num'] }}</span>
            <div class="edu-main">
              <h3 class="edu-school">{{ $item['school'] }}</h3>
              @if ($item['major'])
                <p class="edu-major">{{ $item['major'] }}</p>
              @endif
            </div>
            <span class="edu-level">{{ $item['level'] }}</span>
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- ================= KEGIATAN ================= --}}
  <section class="section hobbies" id="kegiatan" aria-labelledby="kegiatan-title">
    <div class="wrap">
      <header class="section-head reveal">
        <div>
          <p class="section-label"><span>03</span> Kegiatan</p>
          <h2 class="section-title" id="kegiatan-title">Di luar ngoding</h2>
        </div>
        <p class="section-sub">Saya menjaga keseimbangan antara studi dan aktivitas fisik melalui hiking, lari casual, dan badminton.</p>
      </header>

      <div class="hobby-grid">
        <div class="reveal hobby-wide">
          <article class="hike-card">
            <div class="hike-gallery">
              <span class="sticker sticker--hike" aria-hidden="true">{{ $hiking['sticker'] }}</span>
              @foreach ($hiking['photos'] as $photo)
                <figure class="hike-photo hike-photo--{{ $photo['modifier'] }}">
                  <img src="{{ asset($photo['src']) }}" alt="{{ $photo['alt'] }}" width="900" height="1200" loading="lazy" decoding="async">
                  <figcaption><span>{{ $photo['caption'] }}</span><span aria-hidden="true">{{ $photo['num'] }}</span></figcaption>
                </figure>
              @endforeach
            </div>
            <div class="hike-body">
              <div class="hobby-top">
                <span class="hobby-icon" aria-hidden="true">
                  <svg viewBox="0 0 200 200">
                    <g fill="none" stroke="currentColor" stroke-width="10" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M18 158 L74 66 L104 114 L126 88 L182 158 Z"/>
                      <path d="M74 66 V26"/>
                      <path d="M74 28 h42 l-13 15 13 15 h-42 z" fill="currentColor" stroke-width="7"/>
                    </g>
                  </svg>
                </span>
                <span class="hobby-num" aria-hidden="true">{{ $hiking['num'] }}</span>
              </div>
              <h3 class="hike-title">{{ $hiking['title'] }}</h3>
              <p class="hike-text">{{ $hiking['text'] }}</p>
              <ul class="hike-tags" aria-label="Nilai yang dilatih">
                @foreach ($hiking['tags'] as $tag)
                  <li>{{ $tag }}</li>
                @endforeach
              </ul>
            </div>
          </article>
        </div>

        @foreach ($activities as $activity)
          <div class="reveal" style="--delay: {{ $activity['delay'] }}ms">
            <article class="hobby-card hobby-card--{{ $activity['theme'] }} hobby-card--foto">
              <figure class="hobby-figure">
                <img src="{{ asset($activity['image']) }}" alt="{{ $activity['alt'] }}" width="1000" height="1250" loading="lazy" decoding="async">
                <figcaption><span>{{ $activity['caption'] }}</span><span aria-hidden="true">{{ $activity['num'] }}</span></figcaption>
              </figure>
              <div class="hobby-body">
                <div class="hobby-top">
                  <span class="hobby-icon" aria-hidden="true">
                    @if ($activity['slug'] === 'lari-casual')
                      <svg viewBox="0 0 200 200">
                        <g transform="translate(100 100) scale(1.12) translate(-100 -100)" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                          <path d="M58 142 C 90 122 114 164 110 122 S 68 86 98 68 S 130 84 132 60" stroke-width="9" stroke-dasharray="0.5 22"/>
                          <circle cx="58" cy="142" r="12" fill="currentColor" stroke="none"/>
                          <path d="M134 34 c-13 0 -23 9 -23 22 c0 17 23 36 23 36 s23 -19 23 -36 c0 -13 -10 -22 -23 -22 z" fill="currentColor" stroke="none"/>
                          <circle cx="134" cy="56" r="8" fill="#07130c" stroke="none"/>
                        </g>
                      </svg>
                    @else
                      <svg viewBox="0 0 200 200">
                        <g transform="translate(100 100) scale(1.16) rotate(-30) translate(-100 -100)" fill="none" stroke="currentColor" stroke-width="8" stroke-linecap="round" stroke-linejoin="round">
                          <path d="M84 124 L46 46 L68 58 L78 30 L90 54 L100 22 L110 54 L122 30 L132 58 L154 46 L116 124 Z"/>
                          <path d="M90 124 L68 58 M96 124 L90 54 M104 124 L110 54 M110 124 L132 58"/>
                          <path d="M84 124 h32 v22 a16 16 0 0 1 -32 0 z" fill="currentColor"/>
                        </g>
                      </svg>
                    @endif
                  </span>
                  <span class="hobby-num" aria-hidden="true">{{ $activity['num'] }}</span>
                </div>
                <h3 class="hobby-title">{{ $activity['title'] }}</h3>
                <p class="hobby-text">{{ $activity['text'] }}</p>
              </div>
            </article>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= KONTAK ================= --}}
  <section class="contact" id="kontak" aria-labelledby="kontak-title">
    <div class="wrap contact-grid reveal">
      <div class="contact-copy">
        <p class="section-label"><span>04</span> Kontak</p>
        <h2 class="contact-title" id="kontak-title">Mari terhubung<span class="contact-dot" aria-hidden="true">.</span></h2>
        <p class="contact-text">Saya terbuka untuk diskusi, kolaborasi, atau sekadar bertukar pikiran seputar dunia web development.</p>
      </div>

      {{-- Email & media sosial diatur dari config/portofolio.php --}}
      <div class="contact-actions">
        <a class="btn btn-mail" href="mailto:{{ $profile['email'] }}">
          Kirim Email
          <svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="square" stroke-linejoin="miter" aria-hidden="true"><path d="M6 18 18 6M8 6h10v10"/></svg>
        </a>
        <a class="contact-mail" href="mailto:{{ $profile['email'] }}">{{ $profile['email'] }}</a>

        @if (! empty($socials))
          <ul class="social-list" aria-label="Media sosial">
            @foreach ($socials as $social)
              <li>
                <a class="social-link" href="{{ $social['href'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }}: {{ $social['handle'] }}">
                  <span class="social-icon" aria-hidden="true">
                    @include('partials.social-icon', ['platform' => $social['platform']])
                  </span>
                  <span class="social-meta">
                    <span class="social-label">{{ $social['label'] }}</span>
                    <span class="social-handle">{{ $social['handle'] }}</span>
                  </span>
                </a>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    </div>
  </section>
@endsection
