<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#000000" />

    {{-- SEO Meta Tags — preserved from old site --}}
    <title>{{ $metatitle ?? 'Jasa Pembuatan Peta ArcGIS (Profesional, Cepat dan Terjangkau)' }}</title>
    <meta name="description" content="{{ $metadeskripsi ?? 'Kami melayani Jasa Pembuatan Peta untuk berbagai macam kebutuhan peta anda seperti Project, Penelitian, Skripsi dll. Hubungi WhatsApp : 0852-9897-2355' }}"/>
    <meta name="keywords" content="{{ $metakeywords ?? 'Jasa pembuatan peta, jasa pembuatan peta arcgis, jasa pemetaan, peta desa, peta skripsi, peta lokasi penelitian, shp polygon,peta tematik, peta analisis overlay, peta kontur, peta topografi, jasa digitasi peta' }}"/>
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="{{ url()->current() }}" />

    {{-- Open Graph --}}
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ $metatitle ?? 'GeoMap — Jasa Pembuatan Peta ArcGIS' }}" />
    <meta property="og:description" content="{{ $metadeskripsi ?? 'Kami melayani Jasa Pembuatan Peta untuk berbagai macam kebutuhan peta anda.' }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:site_name" content="GeoMap.web.id" />

    <link rel="shortcut icon" href="{{ asset('logo-geomap-square.webp') }}" />
    <link rel="icon" type="image/webp" href="{{ asset('logo-geomap-square.webp') }}" />
    <link rel="apple-touch-icon" href="{{ asset('logo-geomap-square.webp') }}" />
    <meta name="msapplication-TileImage" content="{{ asset('logo-geomap-square.webp') }}" />
    <meta property="og:image" content="{{ $ogimage ?? asset('logo-geomap-square.webp') }}" />
    <meta property="og:image:width" content="200" />
    <meta property="og:image:height" content="200" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-dark: #2B1E1A;
            --secondary-brown: #4A342E;
            --accent-orange: #E3A12B;
            --accent-hover: #C8881F;
            --bg-main: #F4EFE9;
            --bg-alt: #E8DFD6;
            --text-body: #2F2A28;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-body);
            overflow-x: hidden;
            max-width: 100vw;
        }
        .bg-primary-dark { background-color: var(--primary-dark); }
        .bg-secondary-brown { background-color: var(--secondary-brown); }
        .bg-accent { background-color: var(--accent-orange); }
        .bg-alt { background-color: var(--bg-alt); }
        
        .text-primary-dark { color: var(--primary-dark); }
        .text-accent { color: var(--accent-orange); }
        .text-body { color: var(--text-body); }
        
        .hover-bg-accent:hover { background-color: var(--accent-hover); transition: background-color 0.3s ease; }
        .hover-text-accent:hover { color: var(--accent-orange); transition: color 0.3s ease; }
        
        .border-accent { border-color: var(--accent-orange); }
        
        .glow-accent {
            box-shadow: 0 0 15px rgba(227, 161, 43, 0.4);
        }
        .hover-glow-accent {
            transition: all 0.3s ease;
        }
        .hover-glow-accent:hover {
            box-shadow: 0 0 20px rgba(227, 161, 43, 0.6);
            transform: translateY(-5px);
        }
        
        /* Map grid overlay */
        .map-grid-overlay {
            background-image: 
                linear-gradient(rgba(227, 161, 43, 0.15) 1px, transparent 1px),
                linear-gradient(90deg, rgba(227, 161, 43, 0.15) 1px, transparent 1px);
            background-size: 40px 40px;
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            pointer-events: none;
        }

        /* Glassmorphism */
        .glass-card {
            background: rgba(244, 239, 233, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(43, 30, 26, 0.1);
        }
        .glass-card-dark {
            background: rgba(74, 52, 46, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(227, 161, 43, 0.2);
        }
        
        /* Timeline */
        .timeline-line {
            width: 2px;
            background-color: var(--accent-orange);
            position: absolute;
            top: 0;
            bottom: 0;
            left: 20px;
            opacity: 0.5;
        }

        /* Pulse Glow Animation */
    </style>

    {{ $stylehalaman ?? '' }}

</head>

<body class="antialiased text-body bg-main">

    {{ $header ?? '' }}

    <main>
        {{ $slot }}
    </main>

    {{ $footer ?? '' }}

    {{-- Floating WhatsApp Button --}}
    {{-- Nomor/pesan default dari admin → Landing Page → Kontak (fallback: config/site.php) --}}
    <a href="https://api.whatsapp.com/send?phone={{ $waPhone ?? \App\Support\SiteContact::whatsappNumber() }}&text={{ urlencode($waMessage ?? \App\Support\SiteContact::whatsappMessage()) }}"
       target="_blank"
       title="Hubungi Kami via WhatsApp"
       class="fixed bottom-6 right-4 z-50 flex items-center justify-center group hover:brightness-110 transition-all duration-300">
        <!-- Pulse Indicator -->
        <span class="absolute top-0 right-0 flex h-4 w-4 transform -translate-y-1">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 border border-white"></span>
        </span>
        <!-- Button -->
        <div class="bg-accent text-white w-14 h-14 rounded-full shadow-xl flex items-center justify-center">
            <i class="fab fa-whatsapp text-3xl"></i>
        </div>
    </a>
    
</body>

    {{ $scripthalaman ?? '' }}
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                once: true,
                offset: 100,
            });
        });
    </script>


</html>