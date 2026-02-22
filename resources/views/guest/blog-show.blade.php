<x-guest-layout>

    <x-slot name="metatitle">{{ $blog->title }} — GeoMap Blog</x-slot>
    <x-slot name="metadeskripsi">{{ $plain }}</x-slot>

    <x-slot name="header">
        @include('layouts.guest-nav',['warna'=>''])
    </x-slot>

    <x-slot name="footer">
        <div class="pb-6 pt-28 bg-primary-dark">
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
    
    <div class="container relative mx-auto mt-16 mb-24">
        <div class="items-center flex flex-wrap">
            <div class="w-full lg:w-8/12 px-4 ml-auto mr-auto text-center">
                <div class="pr-12">
                    
                </div>
            </div>
        </div>
    </div>
    
    <div class="top-auto bottom-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden"
    style="height: 70px; transform: translateZ(0px);">
    <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 100" x="0" y="0">
        <polygon style="fill: var(--bg-main);" points="2560 0 2560 100 0 100"></polygon>
    </svg>
</div>

</div>


{{-- Blog Image --}}
<div class="-mt-32 px-5" data-aos="fade-up">
    <div class="w-1/2 relative rounded-lg overflow-hidden md:ml-24 shadow-xl border-4 border-white opacity-90 border-opacity-10">
        <img alt="{{ $blog->title }}" src="{{ $blog->gambar_url }}" class="w-full align-middle h-96 object-cover">
    </div>
</div>

{{-- Blog Content --}}
<div class="py-4 md:px-28 px-6 min-height">
    
    <div class="mb-5 mt-6" data-aos="fade-up" data-aos-delay="100">
        <h1 class="text-3xl font-bold capitalize text-primary-dark">
            {{ $blog->title }}
        </h1>
        <span class="text-sm text-body font-light opacity-70 inline-block mt-2">
            <i class="far fa-calendar-alt mr-1"></i> Dibuat {{ $blog->created_at->locale('id')->diffForHumans() }} <span class="mx-2">|</span>
            <i class="fas fa-history mr-1"></i> Diupdate {{ $blog->updated_at->locale('id')->diffForHumans() }}
        </span>
    </div>
    
    <div class="text-justify text-body leading-relaxed font-light" data-aos="fade-up" data-aos-delay="200">
        {!! $blog->text !!}
    </div>
</div>

{{-- Share Buttons (vanilla JS) --}}
<div class="py-4 md:px-28 px-6 pb-20 mt-8" data-aos="fade-up" data-aos-delay="300">
    <div class="border-t border-secondary-brown border-opacity-10 pt-6">
        <p class="text-sm font-medium text-primary-dark mb-4">Bagikan artikel ini:</p>
        <div class="flex gap-3">
            <button onclick="shareToWhatsApp()" class="bg-secondary-brown text-accent px-4 py-2 rounded-md hover-bg-accent hover:text-white transition-all shadow-sm">
                <i class="fab fa-whatsapp mr-1"></i> WhatsApp
            </button>
            <button onclick="shareToFacebook()" class="bg-secondary-brown text-accent px-4 py-2 rounded-md hover-bg-accent hover:text-white transition-all shadow-sm">
                <i class="fab fa-facebook-f mr-1"></i> Facebook
            </button>
            <button onclick="copyLink()" class="bg-primary-dark text-accent px-4 py-2 rounded-md hover-bg-accent hover:text-white transition-all shadow-sm border border-primary-dark" id="copyBtn">
                <i class="fas fa-link mr-1"></i> Salin Link
            </button>
        </div>
    </div>
</div>

<script>
    function shareToWhatsApp() {
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent(document.title);
        window.open('https://api.whatsapp.com/send?text=' + text + '%20' + url, '_blank');
    }

    function shareToFacebook() {
        const url = encodeURIComponent(window.location.href);
        window.open('https://www.facebook.com/sharer/sharer.php?u=' + url, '_blank');
    }

    function copyLink() {
        navigator.clipboard.writeText(window.location.href).then(function() {
            const btn = document.getElementById('copyBtn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check mr-1"></i> Tersalin!';
            btn.classList.remove('bg-primary-dark', 'text-accent');
            btn.classList.add('bg-accent', 'text-white', 'hover-glow-accent');
            setTimeout(function() {
                btn.innerHTML = originalText;
                btn.classList.remove('bg-accent', 'text-white', 'hover-glow-accent');
                btn.classList.add('bg-primary-dark', 'text-accent');
            }, 2000);
        });
    }
</script>

</x-guest-layout>
