<x-guest-layout>

    <x-slot name="header">
        @include('layouts.guest-nav',['warna'=>''])
    </x-slot>

    <x-slot name="footer">
        @include('layouts.guest-landing-footer', ['footerData' => $settings['footer'] ?? []])
    </x-slot>

    @php
        $hero = $settings['landing_hero'] ?? [];
        $features = $settings['landing_features'] ?? [];
        $about = $settings['landing_about'] ?? [];
        $mapTypes = $settings['landing_map_types'] ?? [];
        $dataProcessing = $settings['landing_data_processing'] ?? [];
        $blogSection = $settings['landing_blog'] ?? [];
        $team = $settings['landing_team'] ?? [];
        $orderProcess = $settings['landing_order_process'] ?? [];
        $seo = $settings['seo_home'] ?? [];
    @endphp

    <x-slot name="metatitle">{{ $seo['title'] ?? 'Jasa Pembuatan Peta ArcGIS (Profesional, Cepat dan Terjangkau)' }}</x-slot>
    <x-slot name="metadeskripsi">{{ $seo['description'] ?? 'Kami melayani Jasa Pembuatan Peta untuk berbagai macam kebutuhan peta anda seperti Project, Penelitian, Skripsi dll. Hubungi WhatsApp : 0852-9897-2355' }}</x-slot>
    <x-slot name="metakeywords">{{ is_array($seo['keywords'] ?? null) ? implode(', ', $seo['keywords']) : ($seo['keywords'] ?? 'Jasa pembuatan peta, jasa pembuatan peta arcgis, jasa pemetaan') }}</x-slot>

    <x-slot name="stylehalaman">
    </x-slot>

    <x-slot name="scripthalaman">
    </x-slot>

    {{-- Hero Section --}}
    @php
        $heroBg = !empty($hero['background_image']) ? Storage::disk('public')->url($hero['background_image']) : asset('/images/landing.jpg');
    @endphp
    <div class="relative pt-16 pb-32 flex content-center items-center justify-center overflow-hidden" style="min-height: 75vh;">
        <div class="absolute top-0 w-full h-full bg-center bg-cover"
            style='background-image: url("{{ $heroBg }}"); transform: scale(1.05); animation: zoomIn 20s ease-out forwards; @keyframes zoomIn { to { transform: scale(1) } }'>
            <span id="blackOverlay" class="w-full h-full absolute opacity-90 bg-primary-dark"></span>
            <div class="map-grid-overlay"></div>
        </div>
        <div class="container relative mx-auto" data-aos="zoom-out" data-aos-duration="1500">
            <div class="items-center flex flex-wrap">
                <div class="w-full lg:w-8/12 px-4 ml-auto mr-auto text-center">
                    <div>
                        <h1 class="text-white font-bold text-5xl tracking-tight">
                            {{ $hero['heading'] ?? 'Jasa Pembuatan Peta' }}
                        </h1>
                        <p class="mt-4 text-lg text-gray-300 font-light">
                            {!! $hero['subheading'] ?? 'Selamat datang di <span class="text-accent font-semibold">GeoMap</span>, <br> Mulai buat Peta Anda Sekarang Juga' !!}
                        </p>
                        <div class="flex items-center justify-center mt-12">
                            <a href="https://api.whatsapp.com/send?phone={{ config('site.whatsapp_number') }}&text={{ urlencode(config('site.whatsapp_message')) }}"
                                class="text-lg bg-accent text-white hover-bg-accent font-bold uppercase px-8 py-3 rounded-md shadow-lg hover-glow-accent outline-none focus:outline-none lg:mr-1 lg:mb-0 ml-3 mb-3 border border-accent"
                                >
                                {{ $hero['cta_text'] ?? 'Hubungi Kami' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="top-auto bottom-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden"
            style="height: 70px; transform: translateZ(0px);">
            <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg"
                preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 100" x="0" y="0">
                <polygon style="fill: var(--bg-main);" points="2560 0 2560 100 0 100"></polygon>
            </svg>
        </div>
    </div>

    {{-- Features + About Section --}}
    <section class="pb-20 -mt-24" style="background-color: var(--bg-main);">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap">
                @foreach (($features['items'] ?? []) as $key => $feature)
                <div class="{{ $key === 0 ? 'lg:pt-12 pt-6' : ($key === 2 ? 'pt-6' : '') }} w-full md:w-4/12 px-4 text-center" data-aos="fade-up" data-aos-delay="{{ ($key + 1) * 100 }}">
                    <div class="glass-card hover-glow-accent relative flex flex-col min-w-0 break-words w-full mb-8 rounded-lg outline-none">
                        <div class="px-4 py-5 flex-auto">
                            <div class="text-accent p-3 text-center inline-flex items-center justify-center w-12 h-12 mb-5 shadow-lg rounded-full bg-secondary-brown border border-accent border-opacity-30">
                                <i class="{{ $feature['icon'] ?? 'fas fa-check' }}"></i>
                            </div>
                            <h6 class="text-xl font-bold text-primary-dark">{{ $feature['title'] ?? '' }}</h6>
                            <p class="mt-2 mb-4 text-body font-light">
                                {{ $feature['description'] ?? '' }}
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- About Section --}}
            @php
                $aboutImage = !empty($about['image']) ? Storage::disk('public')->url($about['image']) : asset('images/DroneRSBayangkara.jpg');
            @endphp
            <div class="flex flex-wrap items-center mt-32">
                <div class="w-full md:w-5/12 px-4 mr-auto ml-auto" data-aos="fade-right">
                    <div
                        class="text-accent p-3 text-center inline-flex items-center justify-center w-16 h-16 mb-6 shadow-lg rounded-full bg-secondary-brown border border-accent border-opacity-30">
                        <i class="{{ $about['icon'] ?? 'fas fa-user-friends' }} text-xl"></i>
                    </div>
                    <h3 class="text-3xl mb-2 font-bold leading-normal text-primary-dark">
                        {{ $about['heading'] ?? 'Bekerja bersama kami dengan senang hati' }}
                    </h3>
                    <p class="text-lg font-light leading-relaxed mt-4 mb-4 text-body">
                        {!! $about['paragraph_1'] ?? '' !!}
                    </p>
                    <p class="text-lg font-light leading-relaxed mt-0 mb-4 text-body">
                        {!! $about['paragraph_2'] ?? '' !!}
                    </p>
                </div>
                <div class="w-full md:w-4/12 px-4 mr-auto ml-auto" data-aos="fade-left">
                    <div
                        class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-xl rounded-lg bg-primary-dark">
                        <img alt="..."
                            src="{{ $aboutImage }}"
                            class="w-full align-middle rounded-t-lg" />
                        <blockquote class="relative p-8 mb-4">
                            <svg preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 583 95"
                                class="absolute left-0 w-full block" style="height: 95px; top: -94px;">
                                <polygon points="-30,95 583,95 583,65" style="fill: var(--primary-dark);"></polygon>
                            </svg>
                            <h4 class="text-xl font-bold text-accent">
                                {{ $about['expert_title'] ?? 'Tenaga Ahli dan Terampil' }}
                            </h4>
                            <p class="text-md font-light mt-2 text-white">
                                {!! $about['expert_description'] ?? '' !!}
                            </p>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Map Types Section --}}
    @php
        $mapImage = !empty($mapTypes['image']) ? Storage::disk('public')->url($mapTypes['image']) : asset('images/map.webp');
    @endphp
    <section class="relative py-20 bg-alt">
        <div class="bottom-auto top-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden -mt-20"
            style="height: 80px; transform: translateZ(0px);">
            <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg"
                preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 100" x="0" y="0">
                <polygon style="fill: var(--bg-alt);" points="2560 0 2560 100 0 100"></polygon>
            </svg>
        </div>
        <div class="container mx-auto px-4">
            <div class="lg:items-center flex flex-wrap">
                <div class="w-full lg:w-5/12 px-4 mb-12 lg:mb-0" data-aos="fade-right">
                    <img alt="Map" class="w-full h-auto rounded-lg shadow-lg object-cover"
                        src="{{ $mapImage }}" />
                </div>
                <div class="w-full lg:w-7/12 px-4" data-aos="fade-left">
                    <div class="lg:pl-8">
                        <div
                            class="p-3 text-center inline-flex items-center justify-center w-16 h-16 mb-6 shadow-lg rounded-full text-accent bg-secondary-brown border border-accent border-opacity-30">
                            <i class="{{ $mapTypes['icon'] ?? 'fas fa-map-marked-alt' }} text-xl"></i>
                        </div>
                        <h3 class="text-3xl font-bold text-primary-dark">{{ $mapTypes['heading'] ?? 'Jenis Peta' }}</h3>
                        <p class="mt-4 text-lg leading-relaxed text-body font-light">
                            {{ $mapTypes['intro_text'] ?? 'Kami melayani pembuatan berbagai Jenis Peta :' }}
                        </p>
                        <ul class="list-none mt-6 grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-5">
                            @foreach (($mapTypes['items'] ?? []) as $key => $item)
                            <li class="h-full" data-aos="zoom-in" data-aos-delay="{{ min($key * 50, 500) }}">
                                <div class="flex items-center glass-card py-3 px-4 rounded-md hover-glow-accent h-full w-full">
                                    <div class="flex-shrink-0">
                                        <span class="flex items-center justify-center w-7 h-7 text-xs font-semibold uppercase rounded-full text-accent bg-secondary-brown mr-3">
                                            <i class="fas fa-check"></i>
                                        </span>
                                    </div>
                                    <div class="flex-grow">
                                        <h4 class="text-body text-sm font-medium leading-snug">
                                            {{ is_array($item) ? ($item['name'] ?? '') : $item }}
                                        </h4>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Data Processing Section --}}
    <section class="mt-40 pb-40 relative">
        <br>
        <div class="justify-center text-center flex flex-wrap mt-24">
            <div class="w-full md:w-6/12 px-12 md:px-4" data-aos="fade-up">
                <h2 class="font-bold text-4xl text-primary-dark">{{ $dataProcessing['heading'] ?? 'Pengolahan Data Spasial' }}</h2>
                <p class="text-lg leading-relaxed mt-4 mb-4 text-body font-light">
                    {{ $dataProcessing['intro_text'] ?? 'Kami juga melayani berbagai Pengolahan data spasial diantaranya:' }}
                </p>
                <ul class="list-none mt-8 grid grid-cols-1 md:grid-cols-2 text-left gap-4 lg:gap-5">
                    @foreach (($dataProcessing['items'] ?? []) as $key => $item)
                    <li class="h-full" data-aos="fade-up" data-aos-delay="{{ $key * 50 }}">
                        <div class="flex items-center glass-card px-4 py-4 rounded-md hover-glow-accent h-full w-full">
                            <div class="flex-shrink-0">
                                <span class="flex items-center justify-center w-9 h-9 text-xs font-semibold uppercase rounded-full text-accent bg-secondary-brown mr-4">
                                    <i class="fas fa-layer-group"></i>
                                </span>
                            </div>
                            <div class="flex-grow">
                                <h4 class="text-body font-medium leading-snug">
                                    {{ is_array($item) ? ($item['name'] ?? '') : $item }}
                                </h4>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Blog Section --}}
    <section class="py-20" style="background-color: var(--bg-main);">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-center text-center mb-12" data-aos="fade-down">
                <div class="w-full lg:w-6/12 px-4">
                    <h2 class="text-4xl font-bold text-primary-dark">{{ $blogSection['heading'] ?? 'Artikel Terbaru' }}</h2>
                    <p class="text-lg leading-relaxed mt-4 text-body font-light">
                        {{ $blogSection['description'] ?? 'Baca artikel, portofolio, dan proses pekerjaan kami.' }}
                    </p>
                </div>
            </div>

            @if($latestBlogs->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($latestBlogs as $key => $post)
                <a href="{{ route('guest.blog.show', ['id' => $post->id]) }}"
                   data-aos="fade-up" data-aos-delay="{{ $key * 100 }}"
                   class="cursor-pointer flex group">
                    <div class="glass-card flex flex-col justify-between w-full rounded-lg overflow-hidden transition-all duration-300 border border-secondary-brown border-opacity-10 shadow-lg hover-glow-accent">
                        <img alt="{{ $post->title }}" src="{{ $post->gambar_url }}" class="w-full h-48 object-cover object-center">
                        <div class="p-5 flex-grow flex flex-col justify-between">
                            <h3 class="text-primary-dark font-bold text-lg mb-3 leading-snug">
                                {{ $post->title }}
                            </h3>
                            <div class="flex justify-between items-center mt-auto pt-3 border-t border-secondary-brown border-opacity-10">
                                <span class="text-sm font-light text-body opacity-70">
                                    <i class="far fa-calendar-alt mr-1 text-accent"></i>
                                    {{ $post->updated_at->locale('id')->diffForHumans() }}
                                </span>
                                <span class="text-accent text-sm font-semibold group-hover:underline">
                                    Baca →
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            @endif

            <div class="text-center mt-12" data-aos="zoom-in">
                <a href="{{ route('guest.blog') }}"
                   class="bg-secondary-brown text-accent hover-bg-accent hover:text-white font-bold uppercase px-8 py-3 rounded-md shadow-lg hover-glow-accent outline-none border border-secondary-brown transition-all duration-300">
                    Lihat Semua Artikel
                </a>
            </div>
        </div>
    </section>

    {{-- Team Section --}}
    <section class="pt-20 pb-48 bg-alt">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-center text-center mb-24" data-aos="fade-down">
                <div class="w-full lg:w-6/12 px-4">
                    <h2 class="text-4xl font-bold text-primary-dark">{{ $team['heading'] ?? 'Tim kami' }}</h2>
                    <p class="text-lg leading-relaxed m-4 text-body font-light">
                        {{ $team['description'] ?? 'Tim GeoMap.web.id terdiri dari tenaga ahli pada bidangnya:' }}
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap">
                @php
                    $defaultTeamImages = [
                        0 => asset('images/tim/fikri1.jpg'),
                        1 => asset('images/tim/alga1.jpg'),
                        2 => asset('images/tim/rifky1.jpg'),
                    ];
                @endphp
                @foreach (($team['members'] ?? []) as $key => $member)
                @php
                    $memberImage = !empty($member['image']) ? Storage::disk('public')->url($member['image']) : ($defaultTeamImages[$key] ?? asset('images/tim/default.jpg'));
                @endphp
                <div class="w-full md:w-6/12 lg:w-4/12 lg:mb-0 mb-12 px-4" data-aos="zoom-in" data-aos-delay="{{ $key * 150 }}">
                    <div class="px-6">
                        <img alt="{{ $member['name'] ?? '' }}" src="{{ $memberImage }}"
                            class="shadow-lg rounded-full max-w-full mx-auto border-4 border-accent glow-accent hover-glow-accent" style="max-width: 120px; transition: all 0.3s;" />
                        <div class="pt-6 text-center">
                            <h5 class="text-xl font-bold text-primary-dark">{{ $member['name'] ?? '' }}</h5>
                            <p class="mt-1 text-sm text-accent uppercase font-bold">
                                {{ $member['role'] ?? '' }}
                            </p>
                            <div class="mt-6">
                                <button
                                    class="bg-secondary-brown text-accent hover-bg-accent hover:text-white w-8 h-8 rounded-full outline-none focus:outline-none mr-1 mb-1 transition-all"
                                    type="button">
                                    <i class="fab fa-twitter"></i>
                                </button>
                                <button
                                    class="bg-secondary-brown text-accent hover-bg-accent hover:text-white w-8 h-8 rounded-full outline-none focus:outline-none mr-1 mb-1 transition-all"
                                    type="button">
                                    <i class="fab fa-facebook-f"></i>
                                </button>
                                <button
                                    class="bg-secondary-brown text-accent hover-bg-accent hover:text-white w-8 h-8 rounded-full outline-none focus:outline-none mr-1 mb-1 transition-all"
                                    type="button"><i class="fab fa-instagram"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </section>

    {{-- Order Process Section --}}
    <section class="pb-20 relative block bg-primary-dark">
        <div class="bottom-auto top-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden -mt-20"
            style="height: 80px; transform: translateZ(0px);">
            <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg"
                preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 100" x="0" y="0">
                <polygon style="fill: var(--primary-dark);" points="2560 0 2560 100 0 100"></polygon>
            </svg>
        </div>
        <div class="container mx-auto px-4 lg:pt-24 lg:pb-64">
            <div class="flex flex-wrap text-center justify-center" data-aos="fade-up">
                <div class="w-full lg:w-6/12 px-4">
                    <h2 class="text-4xl font-bold text-white">{{ $orderProcess['heading'] ?? 'Proses Pemesanan' }}</h2>
                </div>
            </div>
            <div class="md:px-12 lg:px-40 mt-12 relative">

                <ul class="list-none mt-6 relative">
                    <!-- Timeline vertical line -->
                    <div class="timeline-line hidden md:block" style="left: 20px;"></div>

                    @foreach (($orderProcess['steps'] ?? []) as $key => $item)
                    @php
                        $stepText = is_array($item) ? ($item['description'] ?? '') : $item;
                    @endphp
                    <li class="py-4 relative w-full md:pl-16 text-left" data-aos="fade-up" data-aos-delay="{{ min($key * 100, 600) }}">
                        <!-- Timeline dot desktop -->
                        <div class="hidden md:flex absolute top-10 items-center justify-center w-8 h-8 rounded-full bg-accent border-4 border-primary-dark z-10 text-white font-bold text-sm shadow-lg" style="left: 21px; transform: translateX(-50%);">
                            {{ $key+1 }}
                        </div>

                        <div class="glass-card-dark p-6 rounded-lg shadow-lg relative glow-accent hover-glow-accent" style="transition: all 0.3s ease;">
                            <!-- Mobile dot -->
                            <div class="md:hidden inline-block mb-3 px-3 py-1 bg-accent text-white rounded-full text-xs font-bold">
                                Langkah {{ $key+1 }}
                            </div>
                            <h4 class="text-gray-200 font-light leading-relaxed mb-0">
                                {{ $stepText }}
                            </h4>
                        </div>
                    </li>
                    @endforeach
                </ul>
                <div class="text-center mt-16 relative z-10" data-aos="zoom-in">
                    <p class="text-lg leading-relaxed mt-4 mb-4 text-gray-400 font-light">
                        {{ $orderProcess['intro_text'] ?? 'Untuk proses negosiasi dan pemesanan, jangan sungkan untuk sekedar bertanya melalui no WhatsApp 0852-9897-2355 atau klik link dibawah ini :' }}
                    </p>
                    <div class="flex items-center justify-center mt-8">
                        <a href="https://api.whatsapp.com/send?phone={{ config('site.whatsapp_number') }}&text={{ urlencode(config('site.whatsapp_message')) }}"
                            class="text-lg bg-accent text-white hover-bg-accent font-bold uppercase px-8 py-3 rounded-md shadow-lg hover-glow-accent outline-none focus:outline-none border border-accent"
                            style="transition: all 0.3s ease;"
                            >
                            {{ $orderProcess['cta_text'] ?? 'Hubungi Kami' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


</x-guest-layout>
