<!DOCTYPE html>
<html lang="id">
@php
  if (!isset($cleanWa) || empty($cleanWa)) {
      $cleanWa = '';
      if (!empty($contact->no_wa)) {
          $cleanWa = preg_replace('/[^0-9]/', '', $contact->no_wa);
          if (strpos($cleanWa, '08') === 0) {
              $cleanWa = '628' . substr($cleanWa, 2);
          } elseif (strpos($cleanWa, '8') === 0) {
              $cleanWa = '628' . substr($cleanWa, 1);
          }
      }
  }
  $isHome = request()->routeIs('homepage') || request()->routeIs('homepage.galeri');
@endphp
<head>
  @include('layouts.frontend.partials.live-runtime')
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="referrer" content="strict-origin-when-cross-origin">
  @include('layouts.frontend.partials.seo')

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets/img/logouis.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/img/logouis.png') }}">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- AOS Animation CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <!-- Swiper Slider CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

  <!-- Master Unified Frontend CSS -->
  <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}?v={{ file_exists(public_path('frontend/css/style.css')) ? filemtime(public_path('frontend/css/style.css')) : time() }}">

  <!-- Professional Motion & Transition CSS -->
  <link rel="stylesheet" href="{{ asset('frontend/css/animations.css') }}?v={{ file_exists(public_path('frontend/css/animations.css')) ? filemtime(public_path('frontend/css/animations.css')) : time() }}">

  @if(isset($themeSetting))
  <style id="dynamic-frontend-theme">
    :root {
      --uis-green: {{ $themeSetting->primary_color ?? '#046B26' }} !important;
      --uis-green-dark: {{ $themeSetting->primary_dark_color ?? '#03521d' }} !important;
      --uis-yellow: {{ $themeSetting->secondary_color ?? '#FED802' }} !important;
      --uis-yellow-hover: {{ $themeSetting->secondary_dark_color ?? '#e5c302' }} !important;
      --uis-purple: {{ $themeSetting->primary_color ?? '#046B26' }} !important;
      --uis-purple-dark: {{ $themeSetting->primary_dark_color ?? '#03521d' }} !important;
      --uis-orange: {{ $themeSetting->secondary_color ?? '#FED802' }} !important;
      --uis-orange-hover: {{ $themeSetting->secondary_dark_color ?? '#e5c302' }} !important;
      --obsidian-dark: {{ $themeSetting->primary_dark_color ?? '#03521d' }} !important;
      --obsidian-card: {{ $themeSetting->primary_color ?? '#046B26' }} !important;
    }

    /* Navbar Header Dynamic Overrides */
    .navbar-main {
      background: {{ $themeSetting->header_bg_color ?? '#046B26' }} !important;
      border-bottom: 3px solid {{ $themeSetting->header_border_color ?? '#FED802' }} !important;
      min-height: {{ $themeSetting->header_height ?? 68 }}px !important;
      padding-top: 8px !important;
      padding-bottom: 8px !important;
    }

    .navbar-main .brand-logo-img {
      height: var(--nav-logo-h, 44px);
      max-height: var(--nav-logo-h, 44px);
    }

    .navbar-main .brand-title-main,
    .navbar-main .nav-link-custom {
      color: {{ $themeSetting->header_text_color ?? '#ffffff' }} !important;
    }

    .navbar-main .nav-link-custom:hover,
    .navbar-main .nav-link-custom:focus,
    .navbar-main .nav-link-custom.active,
    .navbar-main .nav-link-custom.show,
    .navbar-main .show > .nav-link-custom,
    .navbar-main .nav-item.dropdown:hover > .nav-link-custom {
      background: {{ $themeSetting->header_active_bg_color ?? '#FED802' }} !important;
      color: {{ $themeSetting->header_active_text_color ?? '#046B26' }} !important;
    }

    .navbar-main .btn-pmb-nav {
      background: {{ $themeSetting->header_pmb_bg_color ?? '#FED802' }} !important;
      color: {{ $themeSetting->header_pmb_text_color ?? '#046B26' }} !important;
    }

    .navbar-main .btn-portal-nav {
      background: {{ $themeSetting->header_login_bg_color ?? '#ffffff' }} !important;
      color: {{ $themeSetting->header_login_text_color ?? '#046B26' }} !important;
    }

    .navbar-main .uis-lang-toggle {
      background: {{ $themeSetting->header_lang_bg_color ?? '#03521d' }} !important;
      color: {{ $themeSetting->header_lang_text_color ?? '#ffffff' }} !important;
    }

    /* Subpage Hero Banner Dynamic Overrides */
    .prestasi-hero, .dosen-hero, .news-hero, .article-hero, .about-hero,
    .sejarah-hero, .visimisi-hero, .rektor-hero, .detail-hero, .ormawa-hero,
    .layanan-hero, .galeri-hero, .fasilitas-hero, .kontak-hero, .faq-hero,
    .kerjasama-hero, .tracer-hero, .download-hero, .kurikulum-hero, .hero-subpage,
    .page-hero-banner, .akademik-hero, .sambutan-hero, .struktur-hero,
    .testimoni-hero, .humas-hero, .organisasi-hero {
      background: {{ $themeSetting->hero_bg_color ?? '#046B26' }} !important;
      border-bottom-color: {{ $themeSetting->hero_border_color ?? '#FED802' }} !important;
    }

    /* Footer Dynamic Overrides */
    .footer-main {
      background: {{ $themeSetting->footer_bg_color ?? '#03521d' }} !important;
      color: {{ $themeSetting->footer_text_color ?? '#ffffff' }} !important;
      border-top: 4px solid {{ $themeSetting->footer_border_top_color ?? '#FED802' }} !important;
    }

    .footer-main .footer-heading,
    .footer-main .footer-logo-text strong {
      color: {{ $themeSetting->footer_heading_color ?? '#FED802' }} !important;
    }

    .footer-main .footer-desc,
    .footer-main .footer-contact-item,
    .footer-main .footer-contact-item span,
    .footer-main .footer-bottom {
      color: {{ $themeSetting->footer_text_color ?? '#ffffff' }} !important;
    }

    .footer-main .footer-links a {
      color: {{ $themeSetting->footer_link_color ?? '#ffffff' }} !important;
    }

    .footer-main .footer-links a:hover {
      color: {{ $themeSetting->footer_link_hover_color ?? '#FED802' }} !important;
    }

    .footer-main .footer-social a {
      background: {{ $themeSetting->footer_social_bg_color ?? '#FED802' }} !important;
      color: {{ $themeSetting->footer_social_text_color ?? '#046B26' }} !important;
    }
  </style>
  @endif

  @stack('styles')
</head>

<body>

<!-- Reading & Navigation Progress Bar -->
<div id="fst-scroll-progress" aria-hidden="true"></div>

<!-- ═══════════════════════════════════════════════
     NAVBAR HEADER UTAMA
═══════════════════════════════════════════════ -->
@include('layouts.frontend.header')

<!-- ═══════════════════════════════════════════════
     MAIN CONTENT
═══════════════════════════════════════════════ -->
<script>__live.enter();</script>
<div id="frontend-live-content">
@yield('content')
</div>
{{-- Salinan HTML konten dari server (sebelum diubah animasi) — pembanding live-sync --}}
<script>window.__liveBaseHtml = document.getElementById('frontend-live-content').innerHTML; __live.exit();</script>

<!-- ═══════════════════════════════════════════════
     FOOTER
═══════════════════════════════════════════════ -->
@include('layouts.frontend.footer')

<!-- Back to Top -->
<a href="#" class="back-to-top" id="backToTop">
  <i class="bi bi-chevron-up"></i>
</a>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<!-- Swiper Slider JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  AOS.init({
    once: true,
    duration: 680,
    easing: 'ease-out-cubic',
    offset: 45,
    delay: 0
  });

  // Scroll Progress Bar, Navbar Elevation & Back to Top
  (function() {
    const progressBar = document.getElementById('fst-scroll-progress');
    const navbar = document.querySelector('.navbar-main');
    const btn = document.getElementById('backToTop');
    let ticking = false;

    function updateOnScroll() {
      const scrollY = window.scrollY || window.pageYOffset;
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;

      if (progressBar && !progressBar.classList.contains('is-navigating')) {
        const pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollY / docHeight) * 100)) : 0;
        progressBar.style.width = pct + '%';
      }

      if (navbar) {
        navbar.classList.toggle('is-scrolled', scrollY > 24);
      }

      if (btn) {
        btn.classList.toggle('show', scrollY > 400);
      }

      ticking = false;
    }

    window.addEventListener('scroll', function() {
      if (!ticking) {
        window.requestAnimationFrame(updateOnScroll);
        ticking = true;
      }
    }, { passive: true });

    updateOnScroll();

    if (btn) {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }

    // Smooth Page Exit Transition for internal navigations
    document.addEventListener('click', function(e) {
      if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
      const link = e.target.closest('a[href]');
      if (!link) return;
      if (link.hasAttribute('download') || link.getAttribute('target') === '_blank') return;
      if (link.getAttribute('data-bs-toggle') || link.classList.contains('prodi-tab-btn')) return;

      const rawHref = link.getAttribute('href') || '';
      if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) return;

      try {
        const dest = new URL(link.href, window.location.origin);
        if (dest.origin !== window.location.origin) return;
        if (dest.pathname === window.location.pathname && dest.search === window.location.search) return;

        e.preventDefault();
        if (progressBar) progressBar.classList.add('is-navigating');
        document.body.classList.add('fst-page-leaving');
        setTimeout(function() {
          window.location.href = dest.href;
        }, 180);
      } catch (err) {}
    });

    // Reset state when navigating via browser Back/Forward cache (bfcache)
    window.addEventListener('pageshow', function() {
      document.body.classList.remove('fst-page-leaving');
      if (progressBar) {
        progressBar.classList.remove('is-navigating');
        updateOnScroll();
      }
    });
  })();

  function toggleFaq(id) {
    const item = document.getElementById(id);
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(f => f.classList.remove('open'));
    if (!isOpen) item.classList.add('open');
  }
</script>

<!-- ═══════════════════════════════════════════════
     GOOGLE TRANSLATE MULTI-LANGUAGE SYSTEM
═══════════════════════════════════════════════ -->
<div id="google_translate_element" style="display:none; position:absolute; left:-9999px; top:-9999px;"></div>

@php
  $includedCodes = (isset($bahasaList) && $bahasaList->count() > 0)
      ? $bahasaList->pluck('kode')->implode(',')
      : 'id,en,ar,zh-CN,nl,tl,fr,de,hi,it,ko,ja';
@endphp

<script type="text/javascript">
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'id',
      includedLanguages: '{{ $includedCodes }}',
      autoDisplay: false
    }, 'google_translate_element');
  }

  function getCookie(name) {
    var match = document.cookie.match(new RegExp('(^|;\\s*)(' + name + ')=([^;]*)'));
    return match ? decodeURIComponent(match[3]) : null;
  }

  function clearGoogTransCookie() {
    var hostname = window.location.hostname;
    document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
    document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=" + hostname;
    var domainParts = hostname.split('.');
    while (domainParts.length > 1) {
      document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=." + domainParts.join('.');
      domainParts.shift();
    }
  }

  function setGoogTransCookie(langCode) {
    var val = '/id/' + langCode;
    var hostname = window.location.hostname;
    document.cookie = "googtrans=" + val + "; path=/;";
    document.cookie = "googtrans=" + val + "; path=/; domain=" + hostname;
    var domainParts = hostname.split('.');
    if (domainParts.length > 1) {
      document.cookie = "googtrans=" + val + "; path=/; domain=." + domainParts.slice(-2).join('.');
    }
  }

  function updateActiveLangUI(langCode, langName, flagUrl) {
    var nameEl = document.getElementById('uisCurrentName');
    var shortEl = document.getElementById('uisCurrentShort');
    var codeEl = document.getElementById('uisCurrentCode');
    var flagImgEl = document.getElementById('uisCurrentFlagImg');

    if (nameEl) nameEl.textContent = langName;
    if (shortEl) {
      var shortName = langName.indexOf(' ') !== -1 ? langName.split(' ')[1] : langName;
      shortEl.textContent = shortName;
    }
    if (codeEl && langCode) {
      codeEl.textContent = String(langCode).split('-')[0].toUpperCase();
    }
    if (flagImgEl && flagUrl) {
      flagImgEl.src = flagUrl;
    }

    document.querySelectorAll('.uis-lang-item').forEach(function(item) {
      item.classList.remove('active-lang');
    });
    document.querySelectorAll('.uis-check-icon').forEach(function(icon) {
      icon.classList.add('d-none');
    });

    var activeItem = document.querySelector('.uis-lang-item[data-code="' + langCode + '"]');
    if (activeItem) {
      activeItem.classList.add('active-lang');
      var checkIcon = document.getElementById('check-lang-' + langCode);
      if (checkIcon) checkIcon.classList.remove('d-none');
    }
  }

  function uisChangeLanguage(langCode, langName, flagUrl) {
    if (langCode === 'id') {
      clearGoogTransCookie();
      localStorage.setItem('uis_selected_lang', 'id');
      localStorage.setItem('uis_selected_lang_name', 'Bahasa Indonesia');
      localStorage.setItem('uis_selected_lang_flag', flagUrl || '{{ asset('assets/img/flags/id.png') }}');
      
      var combo = document.querySelector('.goog-te-combo');
      if (combo) {
        combo.value = 'id';
        combo.dispatchEvent(new Event('change'));
      }
      setTimeout(function() {
        window.location.reload();
      }, 150);
      return;
    }

    setGoogTransCookie(langCode);
    localStorage.setItem('uis_selected_lang', langCode);
    localStorage.setItem('uis_selected_lang_name', langName);
    localStorage.setItem('uis_selected_lang_flag', flagUrl);

    var combo = document.querySelector('.goog-te-combo');
    if (combo) {
      combo.value = langCode;
      combo.dispatchEvent(new Event('change'));
      updateActiveLangUI(langCode, langName, flagUrl);
    } else {
      window.location.reload();
    }
  }

  // Restore active language selection UI on load
  document.addEventListener('DOMContentLoaded', function() {
    var savedCode = localStorage.getItem('uis_selected_lang');
    var savedName = localStorage.getItem('uis_selected_lang_name');
    var savedFlag = localStorage.getItem('uis_selected_lang_flag');

    var googCookie = getCookie('googtrans');
    if (googCookie) {
      var parts = googCookie.split('/');
      var currentCookieLang = parts[parts.length - 1];
      if (currentCookieLang && currentCookieLang !== 'id') {
        savedCode = currentCookieLang;
      } else if (currentCookieLang === 'id') {
        savedCode = 'id';
      }
    }

    if (savedCode) {
      var item = document.querySelector('.uis-lang-item[data-code="' + savedCode + '"]');
      if (item) {
        var flag = item.getAttribute('data-flag') || savedFlag;
        var name = item.getAttribute('data-name') || savedName || savedCode;
        updateActiveLangUI(savedCode, name, flag);
      }
    }
  });
</script>
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" defer></script>

{{-- Skrip halaman (dijalankan ulang otomatis saat konten diperbarui tanpa refresh) --}}
<script>__live.enter();</script>
<div id="frontend-live-scripts" hidden>
@stack('scripts')
</div>
<script>__live.exit();</script>

<!-- ═══════════════════════════════════════════════
     LIVE AUTO-SYNC ENGINE (UPDATE OTOMATIS DARI ADMIN TANPA RELOAD)
═══════════════════════════════════════════════ -->
<script>
(function() {
  var currentThemeHash = null;
  var currentContentHash = null;
  var isRefreshingDom = false;

  window.applyLiveFrontendTheme = function(t) {
    if (!t) return;
    var styleEl = document.getElementById('dynamic-frontend-theme');
    if (!styleEl) {
      styleEl = document.createElement('style');
      styleEl.id = 'dynamic-frontend-theme';
      document.head.appendChild(styleEl);
    }

    var hHeight = parseInt(t.header_height || 68, 10);
    styleEl.textContent = `
      :root {
        --uis-green: ${t.primary_color || '#046B26'} !important;
        --uis-green-dark: ${t.primary_dark_color || '#03521d'} !important;
        --uis-yellow: ${t.secondary_color || '#FED802'} !important;
        --uis-yellow-hover: ${t.secondary_dark_color || '#e5c302'} !important;
        --uis-purple: ${t.primary_color || '#046B26'} !important;
        --uis-purple-dark: ${t.primary_dark_color || '#03521d'} !important;
        --uis-orange: ${t.secondary_color || '#FED802'} !important;
        --uis-orange-hover: ${t.secondary_dark_color || '#e5c302'} !important;
        --obsidian-dark: ${t.primary_dark_color || '#03521d'} !important;
        --obsidian-card: ${t.primary_color || '#046B26'} !important;
      }
      .navbar-main {
        background: ${t.header_bg_color || '#046B26'} !important;
        border-bottom: 3px solid ${t.header_border_color || '#FED802'} !important;
        min-height: ${hHeight}px !important;
        padding-top: 8px !important;
        padding-bottom: 8px !important;
      }
      .navbar-main .brand-logo-img {
        height: var(--nav-logo-h, 44px);
        max-height: var(--nav-logo-h, 44px);
      }
      .navbar-main .brand-title-main,
      .navbar-main .nav-link-custom {
        color: ${t.header_text_color || '#ffffff'} !important;
      }
      .navbar-main .nav-link-custom:hover,
      .navbar-main .nav-link-custom:focus,
      .navbar-main .nav-link-custom.active,
      .navbar-main .nav-link-custom.show,
      .navbar-main .show > .nav-link-custom,
      .navbar-main .nav-item.dropdown:hover > .nav-link-custom {
        background: ${t.header_active_bg_color || '#FED802'} !important;
        color: ${t.header_active_text_color || '#046B26'} !important;
      }
      .navbar-main .btn-pmb-nav {
        background: ${t.header_pmb_bg_color || '#FED802'} !important;
        color: ${t.header_pmb_text_color || '#046B26'} !important;
      }
      .navbar-main .btn-portal-nav {
        background: ${t.header_login_bg_color || '#ffffff'} !important;
        color: ${t.header_login_text_color || '#046B26'} !important;
      }
      .navbar-main .uis-lang-toggle {
        background: ${t.header_lang_bg_color || '#03521d'} !important;
        color: ${t.header_lang_text_color || '#ffffff'} !important;
      }
      .prestasi-hero, .dosen-hero, .news-hero, .article-hero, .about-hero,
      .sejarah-hero, .visimisi-hero, .rektor-hero, .detail-hero, .ormawa-hero,
      .layanan-hero, .galeri-hero, .fasilitas-hero, .kontak-hero, .faq-hero,
      .kerjasama-hero, .tracer-hero, .download-hero, .kurikulum-hero, .hero-subpage,
      .page-hero-banner, .akademik-hero, .sambutan-hero, .struktur-hero,
      .testimoni-hero, .humas-hero, .organisasi-hero {
        background: ${t.hero_bg_color || '#046B26'} !important;
        border-bottom-color: ${t.hero_border_color || '#FED802'} !important;
      }
      .footer-main {
        background: ${t.footer_bg_color || '#03521d'} !important;
        color: ${t.footer_text_color || '#ffffff'} !important;
        border-top: 4px solid ${t.footer_border_top_color || '#FED802'} !important;
      }
      .footer-main .footer-heading,
      .footer-main .footer-logo-text strong {
        color: ${t.footer_heading_color || '#FED802'} !important;
      }
      .footer-main .footer-desc,
      .footer-main .footer-contact-item,
      .footer-main .footer-contact-item span,
      .footer-main .footer-bottom {
        color: ${t.footer_text_color || '#ffffff'} !important;
      }
      .footer-main .footer-links a {
        color: ${t.footer_link_color || '#ffffff'} !important;
      }
      .footer-main .footer-links a:hover {
        color: ${t.footer_link_hover_color || '#FED802'} !important;
      }
      .footer-main .footer-social a {
        background: ${t.footer_social_bg_color || '#FED802'} !important;
        color: ${t.footer_social_text_color || '#046B26'} !important;
      }
    `;

    var navEl = document.querySelector('.navbar-main');
    if (navEl) {
      var sticky = (t.header_is_sticky === undefined || t.header_is_sticky === null) ? true : Boolean(t.header_is_sticky);
      navEl.classList.toggle('sticky-top', sticky);
    }

    if (t.layout && typeof t.layout === 'object') {
      var layoutStyle = document.getElementById('uis-home-layout-style');
      if (layoutStyle) {
        var cssLines = [
          '#uisHomeLayout { display: flex; flex-direction: column; }',
          '#uisHomeLayout > section { width: 100%; }'
        ];
        Object.keys(t.layout).forEach(function(key) {
          var row = t.layout[key];
          var ord = parseInt(row.order || 1, 10);
          var vis = Boolean(row.visible);
          cssLines.push('#uisHomeLayout > section#' + key + ', #uisHomeLayout > section[data-layout="' + key + '"] { order: ' + ord + ';' + (!vis ? ' display: none !important;' : '') + ' }');
        });
        layoutStyle.textContent = cssLines.join('\n');
      }
    }
  };

  // Bandingkan konten tanpa memperhitungkan spasi
  function normHtml(h) { return (h || '').replace(/\s+/g, ' ').trim(); }
  var baseContent = normHtml(window.__liveBaseHtml);
  var pendingDoc = null;

  // Sedang mengetik di formulir / popup terbuka? → tunda agar isian tidak hilang
  function userBusy() {
    var a = document.activeElement, root = document.getElementById('frontend-live-content');
    if (a && root && root.contains(a) && (a.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(a.tagName))) return true;
    // Formulir yang sudah diisi pengguna (belum dikirim) → jangan ditukar agar isian tidak hilang
    return !!document.querySelector('#frontend-live-content .modal.show, .swal2-container, #frontend-live-content form[data-dirty]');
  }

  // Tukar konten di tempat (tanpa refresh): matikan skrip lama → ganti HTML → jalankan ulang skrip halaman
  function liveSwap(doc) {
    if (document.hidden || userBusy()) { pendingDoc = doc; return; }
    pendingDoc = null;
    var cur = document.getElementById('frontend-live-content'), nc = doc.getElementById('frontend-live-content');
    if (!cur || !nc) return;
    var L = window.__live, y = window.scrollY;
    var newScripts = doc.getElementById('frontend-live-scripts');

    L.teardown();
    cur.innerHTML = nc.innerHTML;

    // Elemen AOS yang sudah terlihat langsung tampil (tanpa animasi muncul ulang)
    [].forEach.call(cur.querySelectorAll('[data-aos]'), function (el) {
      if (el.getBoundingClientRect().top < window.innerHeight) el.classList.add('aos-init', 'aos-animate');
    });
    window.scrollTo(0, y);

    var scripts = [].slice.call(cur.querySelectorAll('script'))
      .concat(newScripts ? [].slice.call(newScripts.querySelectorAll('script')) : []);
    L.runScripts(scripts).then(function () {
      L.enter();
      try {
        if (window.bootstrap && bootstrap.Carousel) {
          [].forEach.call(cur.querySelectorAll('[data-bs-ride="carousel"]'), function (el) { bootstrap.Carousel.getOrCreateInstance(el).cycle(); });
        }
      } catch (e) {}
      L.exit();
      if (window.AOS && typeof AOS.refreshHard === 'function') AOS.refreshHard();
      window.scrollTo(0, y);
      document.dispatchEvent(new CustomEvent('live:updated'));
    });
  }
  document.addEventListener('input', function (e) { var f = e.target && e.target.form; if (f) f.setAttribute('data-dirty', '1'); }, true);
  document.addEventListener('focusout', function () { if (pendingDoc) setTimeout(function () { if (pendingDoc) liveSwap(pendingDoc); }, 1500); });

  window.hotSwapFrontendContent = function() {
    if (isRefreshingDom) return;
    isRefreshingDom = true;

    fetch(window.location.href, {
      headers: { 'X-Requested-With': 'LiveSync', 'Cache-Control': 'no-cache' },
      cache: 'no-store'
    })
    .then(function(res) { return res.ok ? res.text() : null; })
    .then(function(html) {
      if (!html) return;
      var doc = new DOMParser().parseFromString(html, 'text/html');

      // Navbar & footer: cukup ganti isinya bila berubah
      [['.navbar-main'], ['.footer-main']].forEach(function (sel) {
        var n = doc.querySelector(sel[0]), c = document.querySelector(sel[0]);
        if (n && c && normHtml(n.innerHTML) !== normHtml(c.innerHTML)) c.innerHTML = n.innerHTML;
      });

      // Konten: hanya bila halaman ini benar-benar berubah → ditukar di tempat, animasi dijalankan ulang
      var newContent = doc.getElementById('frontend-live-content');
      if (!newContent) return;
      var fresh = normHtml(newContent.innerHTML);
      if (fresh === baseContent) return;
      baseContent = fresh;
      liveSwap(doc);
    })
    .catch(function() {})
    .finally(function() {
      isRefreshingDom = false;
    });
  };

  // 1. Instant Cross-Tab Sync via BroadcastChannel & localStorage
  if ('BroadcastChannel' in window) {
    var bc = new BroadcastChannel('webfst_live_sync');
    bc.onmessage = function(ev) {
      if (!ev.data) return;
      if (ev.data.type === 'theme_update' && ev.data.theme) {
        window.applyLiveFrontendTheme(ev.data.theme);
      } else if (ev.data.type === 'content_update') {
        if (ev.data.theme) window.applyLiveFrontendTheme(ev.data.theme);
        window.hotSwapFrontendContent();
      }
    };
  }

  window.addEventListener('storage', function(ev) {
    if (ev.key === 'webfst_live_theme' && ev.newValue) {
      try {
        var payload = JSON.parse(ev.newValue);
        if (payload && payload.theme) {
          window.applyLiveFrontendTheme(payload.theme);
        }
      } catch (e) {}
    } else if (ev.key === 'webfst_live_content_ping' && ev.newValue) {
      window.hotSwapFrontendContent();
    }
  });

  // 2. Background Polling (/api/live-state) Every 2.5 Seconds
  function checkLiveState() {
    if (document.hidden) return;
    if (pendingDoc) { liveSwap(pendingDoc); return; }
    fetch('{{ route("api.live-state") }}?t=' + Date.now(), { cache: 'no-store' })
      .then(function(r) { return r.json(); })
      .then(function(data) {
        if (!data) return;
        if (currentThemeHash === null) {
          currentThemeHash = data.theme_hash;
          currentContentHash = data.content_hash;
          return;
        }
        if (data.theme_hash && data.theme_hash !== currentThemeHash) {
          currentThemeHash = data.theme_hash;
          window.applyLiveFrontendTheme(data.theme);
        }
        if (data.content_hash && data.content_hash !== currentContentHash) {
          currentContentHash = data.content_hash;
          window.hotSwapFrontendContent();
        }
      })
      .catch(function() {});
  }

  setInterval(checkLiveState, 2500);
  document.addEventListener('visibilitychange', function() {
    if (document.hidden) return;
    if (pendingDoc) { liveSwap(pendingDoc); return; }
    checkLiveState();
  });
  checkLiveState();
})();
</script>

</body>
</html>
