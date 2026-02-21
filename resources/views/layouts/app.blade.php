<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- <title>{{ config('app.name', 'Laravel') }}</title> --}}
        <link rel="shortcut icon" href="{{ asset('grid-3x3.svg') }}" />
        <title>Jasa Pembuatan Peta ArcGIS (Profesional, Cepat dan Terjangkau)</title>
        <meta name="description" content="@isset($metadeskripsi) {{$metadeskripsi}} @else Kami melayani Jasa Pembuatan Peta untuk berbagai macam kebutuhan peta anda seperti Project, Penelitian, Skripsi dll. Hubungi WhatsApp : 0852-9897-2355 @endisset"/>
        <meta name="keywords" content="Jasa pembuatan peta, jasa pembuatan peta arcgis, jasa pemetaan, peta desa, peta skripsi, peta lokasi penelitian, shp polygon,peta tematik, peta analisis overlay, peta kontur, peta topografi, jasa digitasi peta"/>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
        


        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
        <script src="{{ asset('js/app.js') }}" defer></script>

        {{$stylehalaman}}

    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">

            {{$header}}

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        {{$footer}}
    </body>


    {{$scripthalaman}}
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</html>
