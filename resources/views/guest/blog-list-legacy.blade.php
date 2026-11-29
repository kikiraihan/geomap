<x-guest-layout>

    <x-slot name="metatitle">Blog — GeoMap Jasa Pembuatan Peta ArcGIS</x-slot>
    <x-slot name="metadeskripsi">Baca artikel, portofolio, dan proses pekerjaan kami di blog GeoMap.web.id — Jasa Pembuatan Peta Profesional.</x-slot>

    <x-slot name="header">
        @include('layouts.guest-nav',['warna'=>''])
    </x-slot>

    <x-slot name="footer">
        <div class="bg-primary-dark pb-6 pt-28">
            @include('layouts.guest-footer')
        </div>
    </x-slot>

    <x-slot name="stylehalaman">
    </x-slot>

    <x-slot name="scripthalaman">
    </x-slot>

    {{-- Hero Banner --}}
    <div class="relative pt-16 pb-6 flex content-center items-center justify-center overflow-hidden" style="min-height: 15vh;">
        <div class="absolute top-0 w-full h-full bg-center bg-cover"
        style='background-image: url("{{asset('/images/landing1.jpeg')}}"); transform: scale(1.05); animation: zoomIn 20s ease-out forwards; @keyframes zoomIn { to { transform: scale(1) } }'>
        <span id="blackOverlay" class="w-full h-full absolute opacity-90 bg-primary-dark"></span>
        <div class="map-grid-overlay"></div>
    </div>
    
    <div class="container relative mx-auto mt-16 mb-24" data-aos="zoom-out" data-aos-duration="1500">
        <div class="items-center flex flex-wrap">
            <div class="w-full lg:w-8/12 px-4 ml-auto mr-auto text-center">
                <div class="pr-12">
                    <h1 class="text-white font-bold text-5xl tracking-tight">
                        Blog
                    </h1>
                    <p class="mt-4 text-lg text-gray-300 font-light">
                        Sharing Artikel, Proses Pekerjaan, Portofolio dll.
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="top-auto bottom-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden"
    style="height: 70px; transform: translateZ(0px);">
    <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg"
    preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 100" x="0" y="0">
    <polygon style="fill: var(--bg-alt);" points="2560 0 2560 100 0 100"></polygon>
</svg>
</div>


</div>



{{-- Blog Grid --}}
<div class="py-4 md:px-28 bg-alt">
    <div class="md:grid sm:grid-cols-2 lg:grid-cols-3 gap-6 -mt-20">
        
        @foreach ($blog as $key => $item)
        <a class="cursor-pointer flex justify-center mb-6 w-full" href="{{ route('guest.blog.show', ['id'=>$item->id]) }}" data-aos="fade-up" data-aos-delay="{{ min($key * 100, 600) }}">
            <div class="relative glass-card flex flex-col justify-between hover-glow-accent w-full rounded-lg overflow-hidden transition-all duration-300 border border-secondary-brown border-opacity-10 shadow-lg">
                
                <img alt="{{ $item->title }}" src="{{ $item->gambar_url }}" class="w-full align-middle h-56 object-cover object-center">
                
                <div class="p-4 flex-grow flex flex-col justify-between">
                    <h2 class="block text-primary-dark hover-text-accent font-bold md:text-base lg:text-lg tracking-wide mb-3 transition-colors duration-300">
                        {{ $item->title }}
                    </h2>
                    
                    <div class="w-full flex justify-between mt-auto pt-2 border-t border-secondary-brown border-opacity-10">
                        <p class="text-sm font-light text-body opacity-70">
                            {{ $item->created_at->locale('id')->diffForHumans() }}
                        </p>
                        <div class="flex items-center text-accent">
                            <i class="fas fa-user text-xs mr-2"></i>
                            <p class="font-medium text-sm">GeoMap</p>
                        </div>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
        
    </div>
    
    
    <div class="px-3 py-2">
        {{ $blog->links() }}
    </div>
</div>

</x-guest-layout>
