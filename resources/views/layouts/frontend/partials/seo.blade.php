{{--
  SEO head: meta, canonical, Open Graph, Twitter Card & structured data (JSON-LD).
  Halaman dapat mengisi: title, meta_description, meta_keywords, meta_author, robots, canonical,
  og_type, og_title, og_description, og_image, og_image_width, og_image_height, og_image_type,
  article_published, article_modified, article_section — serta @push('schema') untuk JSON-LD tambahan.
--}}
@php
  $seo = config('seo');
  $clean = function ($text, $limit = null) {
      $t = html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
      $t = trim(preg_replace('/\s+/u', ' ', $t));
      return $limit ? \Illuminate\Support\Str::limit($t, $limit, '…') : $t;
  };
  $section = fn ($name, $default = '') => trim(View::yieldContent($name)) !== '' ? trim(View::yieldContent($name)) : $default;

  $homeUrl   = route('homepage');
  $isHomeSeo = request()->routeIs('homepage');

  $seoTitle  = $clean($section('title', $seo['default_title']));
  $seoDesc   = $clean($section('meta_description', $seo['default_description']), 158) ?: $seo['default_description'];
  $seoKeys   = $clean($section('meta_keywords', $seo['default_keywords']));
  $seoAuthor = $clean($section('meta_author', $seo['site_name']));

  // Canonical: tanpa query string kecuali nomor halaman (?page=2)
  $page = (int) request()->query('page', 1);
  $canonical = $section('canonical', url()->current().($page > 1 ? '?page='.$page : ''));

  // Robots
  $noindex = request()->filled('q')
      || in_array(optional(request()->route())->getName(), $seo['noindex_routes'], true);
  $robots = $section('robots', $noindex
      ? 'noindex, follow'
      : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1');

  // Open Graph
  $ogTitle = $clean($section('og_title', $seoTitle));
  $ogDesc  = $clean($section('og_description', $seoDesc), 200);
  $ogType  = $section('og_type', 'website');
  $ogImage = $section('og_image', asset($seo['default_image']));
  if (! \Illuminate\Support\Str::startsWith($ogImage, ['http://', 'https://'])) {
      $ogImage = url($ogImage);
  }
  $ogW = $section('og_image_width');
  $ogH = $section('og_image_height');
  $ogMime = $section('og_image_type');
  if (! $ogW && $ogImage === asset($seo['default_image'])) {
      $info = @getimagesize(public_path($seo['default_image']));
      if ($info) { $ogW = $info[0]; $ogH = $info[1]; $ogMime = $info['mime'] ?? 'image/png'; }
  }
  $isLogoImage = $ogImage === asset($seo['default_image']);

  // Organisasi (CollegeOrUniversity)
  $orgId  = $homeUrl.'#organization';
  $siteId = $homeUrl.'#website';
  $logo   = asset($seo['default_image']);
  $phone  = !empty($cleanWa) ? '+'.$cleanWa : null;
  try {
      $sameAs = \App\Models\SocialMedia::where('is_active', true)->whereNotNull('url')
          ->pluck('url')->filter(fn ($u) => \Illuminate\Support\Str::startsWith($u, 'http'))->unique()->values()->all();
  } catch (\Throwable $e) { $sameAs = []; }

  $org = array_filter([
      '@type' => 'CollegeOrUniversity',
      '@id' => $orgId,
      'name' => $seo['site_name'],
      'alternateName' => $seo['alternate_names'],
      'url' => $homeUrl,
      'logo' => ['@type' => 'ImageObject', 'url' => $logo],
      'image' => $logo,
      'description' => $seo['default_description'],
      'email' => $contact->email ?? null,
      'telephone' => $phone,
      'address' => array_filter([
          '@type' => 'PostalAddress',
          'streetAddress' => !empty($contact?->alamat) ? $clean($contact->alamat) : null,
          'addressLocality' => $seo['address']['locality'],
          'addressRegion' => $seo['address']['region'],
          'postalCode' => $seo['address']['postal_code'],
          'addressCountry' => $seo['address']['country'],
      ]),
      'geo' => (!empty($contact?->latitude) && !empty($contact?->longitude))
          ? ['@type' => 'GeoCoordinates', 'latitude' => (float) $contact->latitude, 'longitude' => (float) $contact->longitude]
          : null,
      'parentOrganization' => [
          '@type' => 'CollegeOrUniversity',
          'name' => $seo['parent_organization']['name'],
          'url' => $seo['parent_organization']['url'],
      ],
      'sameAs' => $sameAs ?: null,
  ]);

  $website = [
      '@type' => 'WebSite',
      '@id' => $siteId,
      'url' => $homeUrl,
      'name' => $seo['site_name'],
      'alternateName' => $seo['short_name'],
      'inLanguage' => $seo['language'],
      'publisher' => ['@id' => $orgId],
      'potentialAction' => [
          '@type' => 'SearchAction',
          'target' => ['@type' => 'EntryPoint', 'urlTemplate' => route('homepage.news').'?q={search_term_string}'],
          'query-input' => 'required name=search_term_string',
      ],
  ];

  // Breadcrumb otomatis: Beranda › (induk) › halaman ini
  $pageName = trim(preg_split('/\s+[—|–-]\s+/u', $seoTitle)[0] ?? $seoTitle);
  $parents = [
      'homepage.news.detail' => ['Berita', 'homepage.news'],
      'homepage.news.category' => ['Berita', 'homepage.news'],
      'homepage.layanan.detail' => ['Program Studi', 'homepage.layanan'],
      'homepage.galeri.detail' => ['Galeri', 'homepage.galeri'],
      'homepage.prestasi.detail' => ['Prestasi Mahasiswa', 'homepage.prestasi'],
      'homepage.organisasi.detail' => ['Organisasi Mahasiswa', 'homepage.organisasi'],
      'homepage.pimpinan.detail' => ['Profil Pimpinan', 'homepage.pimpinan'],
      'homepage.pengumuman.detail' => ['Pengumuman', 'homepage.pengumuman'],
      'homepage.agenda.detail' => ['Agenda', 'homepage.agenda'],
  ];
  $crumbs = [['Beranda', $homeUrl]];
  $routeName = optional(request()->route())->getName();
  if (isset($parents[$routeName])) {
      $crumbs[] = [$parents[$routeName][0], route($parents[$routeName][1])];
  }
  if (! $isHomeSeo) {
      $crumbs[] = [$pageName, $canonical];
  }
  $breadcrumb = [
      '@type' => 'BreadcrumbList',
      '@id' => $canonical.'#breadcrumb',
      'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => [
          '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1],
      ])->all(),
  ];

  $webpage = array_filter([
      '@type' => 'WebPage',
      '@id' => $canonical.'#webpage',
      'url' => $canonical,
      'name' => $seoTitle,
      'description' => $seoDesc,
      'inLanguage' => $seo['language'],
      'isPartOf' => ['@id' => $siteId],
      'about' => ['@id' => $orgId],
      'breadcrumb' => ['@id' => $canonical.'#breadcrumb'],
      'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $ogImage],
  ]);

  $graph = ['@context' => 'https://schema.org', '@graph' => [$org, $website, $webpage, $breadcrumb]];
  $jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG;
@endphp
  <title>{{ $seoTitle }}</title>
  <meta name="description" content="{{ $seoDesc }}">
  <meta name="keywords" content="{{ $seoKeys }}">
  <meta name="author" content="{{ $seoAuthor }}">
  <meta name="robots" content="{{ $robots }}">
  <meta name="googlebot" content="{{ $robots }}">
  <link rel="canonical" href="{{ $canonical }}">
  <link rel="alternate" hreflang="id" href="{{ $canonical }}">
  <link rel="alternate" hreflang="x-default" href="{{ $canonical }}">
  <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ route('seo.sitemap') }}">
  <meta name="application-name" content="{{ $seo['short_name'] }}">
  <meta name="apple-mobile-web-app-title" content="{{ $seo['short_name'] }}">
  <meta name="theme-color" content="{{ $seo['theme_color'] }}">
  <meta name="format-detection" content="telephone=no">
  @if(!empty($seo['verification']['google']))
  <meta name="google-site-verification" content="{{ $seo['verification']['google'] }}">
  @endif
  @if(!empty($seo['verification']['bing']))
  <meta name="msvalidate.01" content="{{ $seo['verification']['bing'] }}">
  @endif

  <!-- Open Graph (Facebook, WhatsApp, LinkedIn, Telegram) -->
  <meta property="og:locale" content="{{ $seo['locale'] }}">
  <meta property="og:site_name" content="{{ $seo['site_name'] }}">
  <meta property="og:type" content="{{ $ogType }}">
  <meta property="og:url" content="{{ $canonical }}">
  <meta property="og:title" content="{{ $ogTitle }}">
  <meta property="og:description" content="{{ $ogDesc }}">
  <meta property="og:image" content="{{ $ogImage }}">
  <meta property="og:image:secure_url" content="{{ $ogImage }}">
  <meta property="og:image:alt" content="{{ $ogTitle }}">
  @if($ogW && $ogH)
  <meta property="og:image:width" content="{{ $ogW }}">
  <meta property="og:image:height" content="{{ $ogH }}">
  @endif
  @if($ogMime)
  <meta property="og:image:type" content="{{ $ogMime }}">
  @endif
  @if($ogType === 'article')
    @if($section('article_published'))<meta property="article:published_time" content="{{ $section('article_published') }}">@endif
    @if($section('article_modified'))<meta property="article:modified_time" content="{{ $section('article_modified') }}">@endif
    @if($section('article_section'))<meta property="article:section" content="{{ $section('article_section') }}">@endif
    <meta property="article:publisher" content="{{ $homeUrl }}">
  @endif

  <!-- Twitter / X -->
  <meta name="twitter:card" content="{{ $isLogoImage ? 'summary' : 'summary_large_image' }}">
  <meta name="twitter:title" content="{{ $ogTitle }}">
  <meta name="twitter:description" content="{{ $ogDesc }}">
  <meta name="twitter:image" content="{{ $ogImage }}">
  <meta name="twitter:image:alt" content="{{ $ogTitle }}">

  <!-- Structured Data (schema.org) -->
  <script type="application/ld+json">{!! json_encode($graph, $jsonFlags) !!}</script>
  @stack('schema')
