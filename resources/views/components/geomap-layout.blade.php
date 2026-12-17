{{--
    Layout publik bertema "lembar peta" (landing page & /produk).
    Halaman blog masih memakai layouts/guest (x-guest-layout).

    Props:
      settings  array  — SiteSetting per key (landing_*, footer, site_contact, seo_home)
      products  Collection<Product> — produk aktif (untuk link menu)
      active    string — item menu aktif ('home' | 'products' | 'services' | 'drone' | 'blog')
    Slot: metatitle, metadeskripsi, metakeywords, ogimage, head, scripts
--}}
@props(['settings' => [], 'products' => null, 'active' => 'home'])
@php
    $products = $products ?? collect();
    $sections = $settings['landing_sections'] ?? [];
    $tools = $settings['landing_tools'] ?? [];
    $footerData = $settings['footer'] ?? [];
    $mapTypesHeading = $settings['landing_map_types']['heading'] ?? 'Jenis Peta';

    $toolsEnabled = $tools['enabled'] ?? true;
    $toolsLabel = $tools['menu_label'] ?? 'Tools';
    $toolsBadge = $tools['badge'] ?? 'SEGERA';
    $showProductsMenu = ($sections['show_products_menu'] ?? true) && $products->isNotEmpty();
    // Link "Layanan" (halaman katalog) menggantikan dua anchor landing kalau ada layanan aktif.
    $hasServices = \App\Models\Service::hasPublic();
    $showServicesMenu = ($sections['show_services_menu'] ?? true) && $hasServices;
    // Halaman /pemetaan-drone (revisi 2026-12), bisa disembunyikan dari menu lewat admin.
    $showDroneMenu = (bool) ($sections['show_drone_menu'] ?? true);
    $onHome = $active === 'home';
    $anchor = fn (string $id) => $onHome ? '#'.$id : route('home').'#'.$id;
    $waUrl = \App\Support\SiteContact::whatsappUrl();

    $metatitle = trim((string) ($metatitle ?? '')) ?: 'Jasa Pembuatan Peta ArcGIS (Profesional, Cepat dan Terjangkau)';
    $metadeskripsi = trim((string) ($metadeskripsi ?? '')) ?: 'Kami melayani Jasa Pembuatan Peta untuk berbagai macam kebutuhan peta anda seperti Project, Penelitian, Skripsi dll. Hubungi WhatsApp : 0852-9897-2355';
    $metakeywords = trim((string) ($metakeywords ?? '')) ?: 'Jasa pembuatan peta, jasa pembuatan peta arcgis, jasa pemetaan, peta desa, peta skripsi, peta lokasi penelitian, shp polygon,peta tematik, peta analisis overlay, peta kontur, peta topografi, jasa digitasi peta';
    $ogimage = trim((string) ($ogimage ?? '')) ?: asset('logo-geomap-square.webp');
    $ver = fn (string $path) => asset($path).'?v='.(@filemtime(public_path($path)) ?: '1');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#F2EEE4" />

    {{-- SEO Meta Tags — sama dengan layouts/guest (dipertahankan dari situs lama) --}}
    <title>{{ $metatitle }}</title>
    <meta name="description" content="{{ $metadeskripsi }}"/>
    <meta name="keywords" content="{{ $metakeywords }}"/>
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="{{ url()->current() }}" />

    {{-- Open Graph --}}
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ $metatitle }}" />
    <meta property="og:description" content="{{ $metadeskripsi }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:site_name" content="GeoMap.web.id" />
    <meta property="og:image" content="{{ $ogimage }}" />

    <link rel="shortcut icon" href="{{ asset('logo-geomap-square.webp') }}" />
    <link rel="icon" type="image/webp" href="{{ asset('logo-geomap-square.webp') }}" />
    <link rel="apple-touch-icon" href="{{ asset('logo-geomap-square.webp') }}" />
    <meta name="msapplication-TileImage" content="{{ asset('logo-geomap-square.webp') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,300..900&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="stylesheet" href="{{ $ver('css/geomap/landing.css') }}" />

    {{ $head ?? '' }}
</head>
<body class="gm">
    <a class="skip" href="#konten">Lewati ke konten</a>

    {{-- ---------- NAV ---------- --}}
    <nav class="nav" aria-label="Menu utama">
        <div class="wrap">
            <a class="logo" href="{{ route('home') }}" aria-label="GeoMap — beranda"><img src="{{ asset('logo-geomap.png') }}" alt="GeoMap" width="150" height="34"></a>
            <ul>
                @if ($showServicesMenu)
                    <li><a href="{{ route('guest.services') }}" @if($active === 'services') aria-current="page" @endif>Layanan</a></li>
                @else
                    <li><a href="{{ $anchor('layanan') }}">{{ $mapTypesHeading }}</a></li>
                    <li><a href="{{ $anchor('olah-data') }}">Pengolahan Data</a></li>
                @endif
                @if ($showDroneMenu)
                    <li><a href="{{ route('guest.drone') }}" @if($active === 'drone') aria-current="page" @endif>Pemetaan Drone</a></li>
                @endif
                @if ($showProductsMenu)
                    <li><a href="{{ route('guest.products') }}" @if($active === 'products') aria-current="page" @endif>Produk</a></li>
                @endif
                @if ($toolsEnabled)
                    <li><button type="button" data-open-tools aria-haspopup="dialog">{{ $toolsLabel }}@if(filled($toolsBadge))<span class="badge">{{ $toolsBadge }}</span>@endif</button></li>
                @endif
                <li><a href="{{ route('guest.blog') }}" @if($active === 'blog') aria-current="page" @endif>Blog</a></li>
            </ul>
            <a class="btn btn-ink" href="{{ $waUrl }}" target="_blank" rel="noopener">Konsultasi via WhatsApp</a>
            <button type="button" class="burger" data-open-menu aria-label="Buka menu" aria-controls="gm-mnav"><span></span></button>
        </div>
    </nav>

    {{-- Menu layar penuh untuk HP --}}
    <div class="mnav" id="gm-mnav" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="top">
            <img src="{{ asset('logo-geomap.png') }}" alt="GeoMap">
            <button type="button" class="burger" style="display:flex" data-close-menu aria-label="Tutup menu">✕</button>
        </div>
        <ul>
            <li><a href="{{ route('home') }}">Beranda <span class="mono">→</span></a></li>
            @if ($showServicesMenu)
                <li><a href="{{ route('guest.services') }}">Layanan <span class="mono">→</span></a></li>
            @endif
            <li><a href="{{ $anchor('layanan') }}">{{ $mapTypesHeading }} <span class="mono">→</span></a></li>
            <li><a href="{{ $anchor('olah-data') }}">Pengolahan Data <span class="mono">→</span></a></li>
            @if ($showDroneMenu)
                <li><a href="{{ route('guest.drone') }}">Pemetaan Drone <span class="mono">→</span></a></li>
            @endif
            @if ($showProductsMenu)
                <li><a href="{{ route('guest.products') }}">Produk <span class="mono">→</span></a></li>
            @endif
            @if ($toolsEnabled)
                <li><button type="button" data-open-tools>{{ $toolsLabel }} @if(filled($toolsBadge))<span class="badge">{{ $toolsBadge }}</span>@endif</button></li>
            @endif
            <li><a href="{{ route('guest.blog') }}">Blog <span class="mono">→</span></a></li>
        </ul>
        <a class="btn btn-or" href="{{ $waUrl }}" target="_blank" rel="noopener">Konsultasi via WhatsApp →</a>
    </div>

    <main id="konten">
        {{ $slot }}
    </main>

    {{-- ---------- FOOTER ---------- --}}
    <footer class="foot">
        <div class="wrap">
            <div class="g">
                <div>
                    <span class="logo-w"><img src="{{ asset('logo-geomap.png') }}" alt="{{ $footerData['company_name'] ?? 'Geomap.web.id' }}"></span>
                    <p class="about">
                        {{ $footerData['description'] ?? 'Sebuah website jasa yang bergerak dalam bidang Planologi, menyediakan jasa pembuatan peta dan analisis data spasial.' }}
                        {!! $footerData['founder_info'] ?? 'Dibangun oleh Fiqry Hidayat seorang lulusan <b>Teknik Perencanaan Wilayah UIN Alauiddin Makassar</b>. Salam teknokrat' !!}
                    </p>
                </div>
                <div>
                    <h2>Layanan</h2>
                    <ul>
                        @if ($hasServices)
                            <li><a href="{{ route('guest.services') }}">Semua layanan & harga</a></li>
                        @endif
                        <li><a href="{{ $anchor('layanan') }}">{{ $mapTypesHeading }}</a></li>
                        <li><a href="{{ $anchor('olah-data') }}">Pengolahan Data</a></li>
                        <li><a href="{{ route('guest.drone') }}">Pemetaan Drone</a></li>
                        <li><a href="{{ $anchor('pemesanan') }}">Cara Pemesanan</a></li>
                    </ul>
                </div>
                <div>
                    <h2>Jelajahi</h2>
                    <ul>
                        @if ($products->isNotEmpty())
                            <li><a href="{{ route('guest.products') }}">Produk</a></li>
                        @endif
                        @if ($toolsEnabled)
                            <li><button type="button" data-open-tools>{{ $toolsLabel }}@if(filled($toolsBadge))<span class="badge" style="background:#2e3033">{{ $toolsBadge }}</span>@endif</button></li>
                        @endif
                        <li><a href="{{ route('guest.blog') }}">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h2>Kontak</h2>
                    <ul>
                        <li><a href="{{ $waUrl }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> {{ \App\Support\SiteContact::whatsappDisplay() }}</a></li>
                        <li><a href="{{ $footerData['instagram_url'] ?? 'https://www.instagram.com/geomap_web.id/' }}" target="_blank" rel="noopener"><i class="fab fa-instagram"></i> {{ $footerData['instagram_handle'] ?? '@geomap_web.id' }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="bot">
                <span>© {{ date('Y') }} {{ $footerData['company_name'] ?? 'Geomap.web.id' }}</span>
                <span class="mono">Peta · Analisis Spasial · Foto Udara</span>
            </div>
        </div>
    </footer>

    <a class="wa-float" href="{{ $waUrl }}" target="_blank" rel="noopener" aria-label="Hubungi kami via WhatsApp"><i class="fab fa-whatsapp"></i></a>

    @if ($toolsEnabled)
        @include('guest.partials.tools-modal', ['tools' => $tools])
    @endif

    <script src="{{ $ver('js/geomap/landing.js') }}" defer></script>
    {{ $scripts ?? '' }}
</body>
</html>
