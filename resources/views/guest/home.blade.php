<x-guest-layout>

    <x-slot name="header">
        @include('layouts.guest-nav',['warna'=>''])
    </x-slot>

    <x-slot name="footer">
        @include('layouts.guest-landing-footer')
    </x-slot>

    <x-slot name="stylehalaman">
    </x-slot>
    
    <x-slot name="scripthalaman">
    </x-slot>

    <div class="relative pt-16 pb-32 flex content-center items-center justify-center overflow-hidden" style="min-height: 75vh;">
        <div class="absolute top-0 w-full h-full bg-center bg-cover"
            style='background-image: url("{{asset('/images/landing.jpg')}}"); transform: scale(1.05); animation: zoomIn 20s ease-out forwards; @keyframes zoomIn { to { transform: scale(1) } }'>
            <span id="blackOverlay" class="w-full h-full absolute opacity-90 bg-primary-dark"></span>
            <div class="map-grid-overlay"></div>
        </div>
        <div class="container relative mx-auto" data-aos="zoom-out" data-aos-duration="1500">
            <div class="items-center flex flex-wrap">
                <div class="w-full lg:w-8/12 px-4 ml-auto mr-auto text-center">
                    <div>
                        <h1 class="text-white font-bold text-5xl tracking-tight">
                            Jasa Pembuatan Peta
                        </h1>
                        <p class="mt-4 text-lg text-gray-300 font-light">
                            Selamat datang di <span class="text-accent font-semibold">GeoMap</span>, <br>
                            Mulai buat Peta Anda Sekarang Juga
                        </p>
                        <div class="flex items-center justify-center mt-12">
                            <a href="https://api.whatsapp.com/send?phone={{ config('site.whatsapp_number') }}&text={{ urlencode(config('site.whatsapp_message')) }}"
                                class="text-lg bg-accent text-white hover-bg-accent font-bold uppercase px-8 py-3 rounded-md shadow-lg hover-glow-accent outline-none focus:outline-none lg:mr-1 lg:mb-0 ml-3 mb-3 border border-accent"
                                >
                                Hubungi Kami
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
    
    <section class="pb-20 -mt-24" style="background-color: var(--bg-main);">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap">
                <div class="lg:pt-12 pt-6 w-full md:w-4/12 px-4 text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="glass-card hover-glow-accent relative flex flex-col min-w-0 break-words w-full mb-8 rounded-lg outline-none">
                        <div class="px-4 py-5 flex-auto">
                            <div class="text-accent p-3 text-center inline-flex items-center justify-center w-12 h-12 mb-5 shadow-lg rounded-full bg-secondary-brown border border-accent border-opacity-30">
                                <i class="fas fa-award"></i>
                            </div>
                            <h6 class="text-xl font-bold text-primary-dark">Kerja Cepat & Profesional</h6>
                            <p class="mt-2 mb-4 text-body font-light">
                                Hasil yang berkualitas terbaik dalam waktu pengerjaan yang cepat, dan professional.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="w-full md:w-4/12 px-4 text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="glass-card hover-glow-accent relative flex flex-col min-w-0 break-words w-full mb-8 rounded-lg outline-none">
                        <div class="px-4 py-5 flex-auto">
                            <div class="text-accent p-3 text-center inline-flex items-center justify-center w-12 h-12 mb-5 shadow-lg rounded-full bg-secondary-brown border border-accent border-opacity-30">
                                <i class="fas fa-retweet"></i>
                            </div>
                            <h6 class="text-xl font-bold text-primary-dark">Bebas Revisi</h6>
                            <p class="mt-2 mb-4 text-body font-light">
                                Kami selalu memberikan kesempatan revisi tanpa batas, berdasarkan kesepakatan awal.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="pt-6 w-full md:w-4/12 px-4 text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="glass-card hover-glow-accent relative flex flex-col min-w-0 break-words w-full mb-8 rounded-lg outline-none">
                        <div class="px-4 py-5 flex-auto">
                            <div class="text-accent p-3 text-center inline-flex items-center justify-center w-12 h-12 mb-5 shadow-lg rounded-full bg-secondary-brown border border-accent border-opacity-30">
                                <i class="fas fa-donate"></i>
                            </div>
                            <h6 class="text-xl font-bold text-primary-dark">Terjangkau</h6>
                            <p class="mt-2 mb-4 text-body font-light">
                                Kami akan terus memprioritaskan untuk memberikan yang terbaik dengan harga yang terjangkau
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap items-center mt-32">
                <div class="w-full md:w-5/12 px-4 mr-auto ml-auto" data-aos="fade-right">
                    <div
                        class="text-accent p-3 text-center inline-flex items-center justify-center w-16 h-16 mb-6 shadow-lg rounded-full bg-secondary-brown border border-accent border-opacity-30">
                        <i class="fas fa-user-friends text-xl"></i>
                    </div>
                    <h3 class="text-3xl mb-2 font-bold leading-normal text-primary-dark">
                        Bekerja bersama kami dengan senang hati
                    </h3>
                    <p class="text-lg font-light leading-relaxed mt-4 mb-4 text-body">
                        Pada saat ini, pembuatan sebuah peta sebagian besar sudah berbasis digital. 
                        Software yang paling populer digunakan dalam pembuatan atau mensimulasikan peta tersebut 
                        salah satunya adalah <b class="font-semibold text-primary-dark">ArcGIS</b> yang merupakan aplikasi pemetaan pada tingkat lanjut. 
                        Namun saat ini tenaga yang mampu mengaplikasikan software ini masih kurang, 
                        karena tergolong rumit dalam pengoperasiannya.
                    </p>
                    <p class="text-lg font-light leading-relaxed mt-0 mb-4 text-body">
                        Kami menyediakan tenaga ahli dalam pembuatan peta dan pengolahan analisis data spasial berbasis <b class="font-semibold text-primary-dark">GIS <span class="italic">(Geographic Information System)</span></b>, 
                        untuk berbagai macam kebutuhan pengerjaan anda seperti tugas penelitian, skripsi, tesis, project pekerjaan pemetaan untuk Instansi Pemerintah, 
                        Swasta atau Perusahaan dan lain sebagainya. Dengan waktu pengerjaan yang cepat dan tidak ada batasan revisi hingga acc. 
                        Biaya pengerjaan terjangkau dan disesuaikan dengan ketersediaan data dan tingkat kesulitan.
                    </p>
                </div>
                <div class="w-full md:w-4/12 px-4 mr-auto ml-auto" data-aos="fade-left">
                    <div
                        class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-xl rounded-lg bg-primary-dark">
                        <img alt="..."
                            src="{{asset('images/DroneRSBayangkara.jpg')}}"
                            class="w-full align-middle rounded-t-lg" />
                        <blockquote class="relative p-8 mb-4">
                            <svg preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 583 95"
                                class="absolute left-0 w-full block" style="height: 95px; top: -94px;">
                                <polygon points="-30,95 583,95 583,65" style="fill: var(--primary-dark);"></polygon>
                            </svg>
                            <h4 class="text-xl font-bold text-accent">
                                Tenaga Ahli dan Terampil
                            </h4>
                            <p class="text-md font-light mt-2 text-white">
                                Kami menguasai pengaplikasian software <b>ArcGIS</b> untuk pembuatan peta dan pengolahan analisis data spasial berbasis <b>GIS (Geographic Information System)</b>.
                            </p>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
                        src="{{asset('images/map.webp')}}" />
                </div>
                <div class="w-full lg:w-7/12 px-4" data-aos="fade-left">
                    <div class="lg:pl-8">
                        <div
                            class="p-3 text-center inline-flex items-center justify-center w-16 h-16 mb-6 shadow-lg rounded-full text-accent bg-secondary-brown border border-accent border-opacity-30">
                            <i class="fas fa-map-marked-alt text-xl"></i>
                        </div>
                        <h3 class="text-3xl font-bold text-primary-dark">Jenis Peta</h3>
                        <p class="mt-4 text-lg leading-relaxed text-body font-light">
                            Kami melayani pembuatan berbagai Jenis Peta :
                        </p>
                        <ul class="list-none mt-6 grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-5">
                            @foreach ([
                                'Peta Administrasi Suatu Wilayah',
                                'Peta Tematik (Jaringan Jalan, Sungai, dll)',
                                'Peta untuk Penelitian (Skripsi/Tesis)',
                                'Peta Lokasi Penelitian/Sampel',
                                'Peta Citra Satelit',
                                'Peta Kontur',
                                'Peta Topografi',
                                'Peta Kemiringan Lereng',
                                'Peta Curah Hujan',
                                'Peta Jenis Tanah',
                                'Peta Geologi',
                                'Peta Penggunaan Lahan',
                                'Peta Tutupan Lahan',
                                'Peta DAS (Daerah Aliran Sungai)',
                                'Peta Kepadatan Penduduk',
                                'Peta Sebaran Fasilitas',
                                'Peta Izin Usaha (SHP untuk OSS)',
                                'Pengolahan Hasil Foto Udara Drone',
                                'Dan lain-lain'
                            ] as $key=>$item)
                            <li class="h-full" data-aos="zoom-in" data-aos-delay="{{ min($key * 50, 500) }}">
                                <div class="flex items-center glass-card py-3 px-4 rounded-md hover-glow-accent h-full w-full">
                                    <div class="flex-shrink-0">
                                        <span class="flex items-center justify-center w-7 h-7 text-xs font-semibold uppercase rounded-full text-accent bg-secondary-brown mr-3">
                                            <i class="fas fa-check"></i>
                                        </span>
                                    </div>
                                    <div class="flex-grow">
                                        <h4 class="text-body text-sm font-medium leading-snug">
                                            {{$item}}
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

    <section class="mt-40 pb-40 relative">
        <br>
        <div class="justify-center text-center flex flex-wrap mt-24">
            <div class="w-full md:w-6/12 px-12 md:px-4" data-aos="fade-up">
                <h2 class="font-bold text-4xl text-primary-dark">Pengolahan Data Spasial</h2>
                <p class="text-lg leading-relaxed mt-4 mb-4 text-body font-light">
                    Kami juga melayani berbagai Pengolahan data spasial diantaranya:
                </p>
                <ul class="list-none mt-8 grid grid-cols-1 md:grid-cols-2 text-left gap-4 lg:gap-5">
                    @foreach ([
                        'Digitasi Peta',
                        'Analisi Overlay (sesuai Pesanan)',
                        'Perubahan Penggunaan/Tutupan Lahan',
                        'Kemampuan Lahan',
                        'Kesesuaian Lahan',
                        'Potensi bencana (Longsor, Banjir, Tsunami, dll)',
                        'Penentuan Lokasi Optimum',
                        'Dan lain-lain',
                    ] as $key=>$item)
                    <li class="h-full" data-aos="fade-up" data-aos-delay="{{ $key * 50 }}">
                        <div class="flex items-center glass-card px-4 py-4 rounded-md hover-glow-accent h-full w-full">
                            <div class="flex-shrink-0">
                                <span class="flex items-center justify-center w-9 h-9 text-xs font-semibold uppercase rounded-full text-accent bg-secondary-brown mr-4">
                                    <i class="fas fa-layer-group"></i>
                                </span>
                            </div>
                            <div class="flex-grow">
                                <h4 class="text-body font-medium leading-snug">
                                    {{$item}}
                                </h4>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Section: Blog Terbaru --}}
    <section class="py-20" style="background-color: var(--bg-main);">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-center text-center mb-12" data-aos="fade-down">
                <div class="w-full lg:w-6/12 px-4">
                    <h2 class="text-4xl font-bold text-primary-dark">Artikel Terbaru</h2>
                    <p class="text-lg leading-relaxed mt-4 text-body font-light">
                        Baca artikel, portofolio, dan proses pekerjaan kami.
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

    <section class="pt-20 pb-48 bg-alt">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-center text-center mb-24" data-aos="fade-down">
                <div class="w-full lg:w-6/12 px-4">
                    <h2 class="text-4xl font-bold text-primary-dark">Tim kami</h2>
                    <p class="text-lg leading-relaxed m-4 text-body font-light">
                        Tim GeoMap.web.id terdiri dari tenaga ahli pada bidangnya:
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap">
                
                @foreach ([
                    'Fiqry Hidayat'=>[asset('images/tim/fikri1.jpg'),'Leader'],
                    'Algafari'=>[asset('images/tim/alga1.jpg'),'Drafter'],
                    'Rifky Reynaldi'=>[asset('images/tim/rifky1.jpg'),'Analis Data'],
                ] as $key=>$item)
                <div class="w-full md:w-6/12 lg:w-4/12 lg:mb-0 mb-12 px-4" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 150 }}">
                    <div class="px-6">
                        <img alt="..."  src="{{ asset($item[0]) }}"
                            class="shadow-lg rounded-full max-w-full mx-auto border-4 border-accent glow-accent hover-glow-accent" style="max-width: 120px; transition: all 0.3s;" />
                        <div class="pt-6 text-center">
                            <h5 class="text-xl font-bold text-primary-dark">{{$key}}</h5>
                            <p class="mt-1 text-sm text-accent uppercase font-bold">
                                {{$item[1]}}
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
                    <h2 class="text-4xl font-bold text-white">Proses Pemesanan</h2>
                </div>
            </div>
            <div class="md:px-12 lg:px-40 mt-12 relative">
                
                <ul class="list-none mt-6 relative">
                    <!-- Timeline vertical line -->
                    <div class="timeline-line hidden md:block" style="left: 20px;"></div>
                    
                    @foreach ([
                        'Client berkonsultasi tentang peta yang akan dibuat.',
                        'Admin akan mengirimkan contoh peta kepada client atau client mengirimkan contoh peta kepada operator.',
                        'Client akan mendapatkan informasi mengenai biaya yang akan dibayarkan.',
                        'Proses pembayaran atau DP terlebih dahulu.',
                        'Proses pengerjaan (durasi waktu pengerjaan tergantung tingkat kesulitan peta)',
                        'Peta atau data dikirimkan kepada client (jenis file yang dikirim berupa file JPEG, PDF, SHP dan lain-lain atau disesuaikan dengan kebutuhan client)',
                        'Jika peta atau data yang dikirimkan belum sesuai maka client dapat mengajukan revisi hingga sesuai.',
                    ] as $key=>$item)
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
                                {{$item}}
                            </h4>
                        </div>
                    </li>
                    @endforeach
                </ul>
                <div class="text-center mt-16 relative z-10" data-aos="zoom-in">
                    <p class="text-lg leading-relaxed mt-4 mb-4 text-gray-400 font-light">
                        Untuk proses negosiasi dan pemesanan, jangan sungkan untuk sekedar bertanya melalui no WhatsApp 0852-9897-2355 atau klik link dibawah ini :
                    </p>
                    <div class="flex items-center justify-center mt-8">
                        <a href="https://api.whatsapp.com/send?phone={{ config('site.whatsapp_number') }}&text={{ urlencode(config('site.whatsapp_message')) }}"
                            class="text-lg bg-accent text-white hover-bg-accent font-bold uppercase px-8 py-3 rounded-md shadow-lg hover-glow-accent outline-none focus:outline-none border border-accent"
                            style="transition: all 0.3s ease;"
                            >
                            Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


</x-guest-layout>
