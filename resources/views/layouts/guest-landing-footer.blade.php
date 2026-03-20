@php
    $footerData = $footerData ?? [];
@endphp
<footer class="relative pt-8 pb-6 bg-primary-dark">

    <div class="bottom-auto top-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden -mt-20" style="height: 80px; transform: translateZ(0px);">
        <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 100" x="0" y="0">
            <polygon style="fill: var(--primary-dark);" points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap" data-aos="fade-up">
            <div class="w-full lg:w-6/12 px-4">
                <h4 class="text-3xl font-bold text-white">{{ $footerData['company_name'] ?? 'Geomap.web.id' }}</h4>
                <h5 class="text-lg mt-0 mb-2 text-gray-300 font-light">
                    {{ $footerData['description'] ?? 'Sebuah website jasa yang bergerak dalam bidang Planologi, menyediakan jasa pembuatan peta dan analisis data spasial.' }}
                    {!! $footerData['founder_info'] ?? 'Dibangun oleh Fiqry Hidayat seorang lulusan <b class="text-sm text-accent">Teknik Perencanaan Wilayah UIN Alauiddin Makassar</b>. Salam teknokrat' !!}
                </h5>
                <div class="mt-6 flex items-center">
                    <a href="{{ $footerData['instagram_url'] ?? 'https://www.instagram.com/geomap_web.id/' }}" target="_blank" class="bg-secondary-brown text-accent hover-bg-accent hover:text-white shadow-lg font-normal justify-center items-center flex rounded-full outline-none focus:outline-none mr-2 transition-all" style="width: 40px; height: 40px;" type="button">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <span class="text-accent font-medium ml-2">{{ $footerData['instagram_handle'] ?? '@geomap_web.id' }}</span>
                </div>
            </div>
        </div>

        <hr class="my-6 border-secondary-brown" />
        @include('layouts.guest-footer')

    </div>

</footer>
