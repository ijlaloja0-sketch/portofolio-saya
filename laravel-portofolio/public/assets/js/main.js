/* ==========================================================================
   Portofolio Roja Ijlal — main.js
   Interaksi ringan tanpa library:
   1. Header berbayang saat halaman digulir + progress bar + tombol "kembali ke atas"
   2. Menu navigasi mobile (buka/tutup, Escape, klik di luar)
   3. Sorotan tautan navigasi sesuai bagian yang sedang dibaca
   4. Animasi "reveal" & sorotan highlighter saat elemen masuk layar
   5. Efek tilt brutalist halus pada kartu foto hero (desktop)
   6. Efek ripple/stamp cepat pada tombol CTA & magnet kecil
   7. Tahun otomatis di footer
   ========================================================================== */
(function () {
  'use strict';

  var doc = document;
  var header = doc.getElementById('site-header');
  var progressBar = doc.getElementById('scroll-progress');
  var toggle = doc.querySelector('.nav-toggle');
  var nav = doc.getElementById('primary-nav');
  var toTop = doc.getElementById('to-top');
  var footer = doc.querySelector('.site-footer');
  var footerInView = false;
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* ---------- 1. Header, scroll progress bar & tombol kembali ke atas ---------- */
  var ticking = false;
  function onScroll() {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(function () {
      var y = window.scrollY || window.pageYOffset;
      var maxScroll = Math.max(1, doc.documentElement.scrollHeight - window.innerHeight);
      var ratio = Math.min(1, Math.max(0, y / maxScroll));

      if (header) header.classList.toggle('is-scrolled', y > 12);
      if (progressBar) progressBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
      /* Tombol disembunyikan saat footer terlihat supaya tidak menutupi teks footer. */
      if (toTop) toTop.classList.toggle('is-visible', y > 640 && !footerInView);
      ticking = false;
    });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll, { passive: true });
  if (footer && 'IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      footerInView = entries[0].isIntersecting;
      onScroll();
    }, { threshold: 0.02 }).observe(footer);
  }
  onScroll();

  /* ---------- 2. Menu navigasi mobile ---------- */
  function isNavOpen() {
    return !!(toggle && toggle.getAttribute('aria-expanded') === 'true');
  }
  function setNav(open) {
    if (!toggle || !nav) return;
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    nav.classList.toggle('is-open', open);
  }
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      setNav(!isNavOpen());
    });
    nav.addEventListener('click', function (e) {
      var link = e.target.closest ? e.target.closest('a') : null;
      if (link) setNav(false);
    });
    doc.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && isNavOpen()) {
        setNav(false);
        toggle.focus();
      }
    });
    doc.addEventListener('click', function (e) {
      if (isNavOpen() && !nav.contains(e.target) && !toggle.contains(e.target)) {
        setNav(false);
      }
    });
    window.addEventListener('resize', function () {
      if (window.innerWidth > 880 && isNavOpen()) setNav(false);
    });
  }

  /* ---------- 3. Tautan navigasi aktif ---------- */
  var navLinks = Array.prototype.slice.call(doc.querySelectorAll('.nav a[href^="#"]'));
  var sections = Array.prototype.slice.call(doc.querySelectorAll('main section[id]'));

  function setActiveLink(id) {
    navLinks.forEach(function (a) {
      var active = a.getAttribute('href') === '#' + id;
      a.classList.toggle('is-active', active);
      if (active) a.setAttribute('aria-current', 'true');
      else a.removeAttribute('aria-current');
    });
  }

  if ('IntersectionObserver' in window && sections.length && navLinks.length) {
    var ratios = {};
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        ratios[entry.target.id] = entry.isIntersecting ? entry.intersectionRatio : 0;
      });
      var bestId = '';
      var bestRatio = 0;
      Object.keys(ratios).forEach(function (id) {
        if (ratios[id] > bestRatio) {
          bestRatio = ratios[id];
          bestId = id;
        }
      });
      if (bestId) setActiveLink(bestId);
    }, { rootMargin: '-35% 0px -45% 0px', threshold: [0, 0.01, 0.25, 0.5, 0.75, 1] });
    sections.forEach(function (section) { spy.observe(section); });
  }

  /* ---------- 4. Animasi reveal & highlighter <mark> saat digulir ---------- */
  var reveals = Array.prototype.slice.call(doc.querySelectorAll('.reveal'));
  if (reveals.length) {
    if ('IntersectionObserver' in window && !reduceMotion) {
      var revealObserver = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
      reveals.forEach(function (el) { revealObserver.observe(el); });
    } else {
      reveals.forEach(function (el) { el.classList.add('is-visible'); });
    }
  }

  var marks = Array.prototype.slice.call(doc.querySelectorAll('mark'));
  if (marks.length) {
    if ('IntersectionObserver' in window && !reduceMotion) {
      var markObserver = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-marked');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.6 });
      marks.forEach(function (el) { markObserver.observe(el); });
    } else {
      marks.forEach(function (el) { el.classList.add('is-marked'); });
    }
  }

  /* ---------- 5. Efek tilt brutalist halus pada kartu hero (desktop) ---------- */
  var heroVisual = doc.querySelector('.hero-visual');
  var heroFigure = doc.querySelector('.hero-figure');
  if (heroVisual && heroFigure && canHover && !reduceMotion) {
    var tiltFrame = null;
    heroVisual.addEventListener('pointermove', function (e) {
      if (tiltFrame) cancelAnimationFrame(tiltFrame);
      tiltFrame = requestAnimationFrame(function () {
        var rect = heroVisual.getBoundingClientRect();
        var nx = (e.clientX - rect.left) / rect.width - 0.5;
        var ny = (e.clientY - rect.top) / rect.height - 0.5;
        var rx = (-ny * 6).toFixed(2);
        var ry = (nx * 7).toFixed(2);
        heroFigure.style.setProperty('--tilt-x', rx + 'deg');
        heroFigure.style.setProperty('--tilt-y', ry + 'deg');
        heroVisual.classList.add('is-tilting');
      });
    });
    heroVisual.addEventListener('pointerleave', function () {
      if (tiltFrame) cancelAnimationFrame(tiltFrame);
      heroFigure.style.setProperty('--tilt-x', '0deg');
      heroFigure.style.setProperty('--tilt-y', '0deg');
      heroVisual.classList.remove('is-tilting');
    });
  }

  /* ---------- 6. Tahun di footer ---------- */
  var yearEl = doc.getElementById('year');
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());

  /* Aktifkan animasi pembuka hero setelah script siap. */
  doc.documentElement.classList.add('is-ready');

  /* Tanda bahwa script utama selesai dimuat tanpa error. */
  window.__pfReady = true;
})();
