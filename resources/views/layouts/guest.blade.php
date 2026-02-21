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

    <link rel="shortcut icon" href="{{ asset('grid-3x3.svg') }}" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('astem/img/apple-icon.png')}}" />
    <link rel="stylesheet" href="{{ asset('astem/vendor/css/all.min.css') }}" />

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    
    {{ $stylehalaman ?? '' }}

</head>

<body class="text-gray-800 antialiased">

    {{ $header ?? '' }}

    <main>
        {{ $slot }}
    </main>

    {{ $footer ?? '' }}

    
</body>

    {{ $scripthalaman ?? '' }}
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</html>