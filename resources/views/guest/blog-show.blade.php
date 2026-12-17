<x-guest-layout>

    <x-slot name="metatitle">{{ $blog->title }} — GeoMap Blog</x-slot>
    <x-slot name="metadeskripsi">{{ $plain }}</x-slot>
    @if($blog->meta_keyword)
        <x-slot name="metakeywords">{{ $blog->meta_keyword }}</x-slot>
    @endif
    <x-slot name="ogimage">{{ $blog->gambar_url }}</x-slot>
    @if($blog->advertisementCards->isNotEmpty())
        <x-slot name="waPhone">{{ $blog->advertisementCards->first()->whatsapp_number }}</x-slot>
        <x-slot name="waMessage">{{ $blog->advertisementCards->first()->whatsapp_message }}</x-slot>
    @endif

    <x-slot name="header">
        @include('layouts.guest-nav',['warna'=>'bg-primary-dark'])
    </x-slot>

    <x-slot name="footer">
        <div class="pb-6 pt-16 bg-primary-dark mt-16">
            @include('layouts.guest-footer')
        </div>
    </x-slot>

    <x-slot name="stylehalaman">
        <link rel="stylesheet" href="{{ asset('css/geomap/article.css') }}?v={{ @filemtime(public_path('css/geomap/article.css')) ?: '1' }}" />
        <style>
            /* Custom Typography Styling for Readability (Medium Style) */
            body {
                background-color: #FAFAFA; /* Clean white-ish reading environment */
            }
            .prose-geomap {
                color: #2F2A28; /* Body text color */
                font-family: 'Inter', system-ui, -apple-system, sans-serif;
                overflow-wrap: break-word;
                word-wrap: break-word;
                word-break: break-word;
            }
            .prose-geomap p {
                font-size: 1.125rem; /* 18px */
                line-height: 1.8;
                margin-bottom: 1.5rem; /* 24px */
            }
            .prose-geomap h2 {
                font-size: 1.75rem; /* 28px */
                font-weight: 700;
                color: #2B1E1A; /* Primary dark */
                margin-top: 2.5rem;
                margin-bottom: 1rem;
                line-height: 1.3;
            }
            .prose-geomap h3 {
                font-size: 1.375rem; /* 22px */
                font-weight: 600;
                color: #2B1E1A;
                margin-top: 2rem;
                margin-bottom: 0.75rem;
                line-height: 1.3;
            }
            .prose-geomap a {
                color: #E3A12B; /* Accent color */
                text-decoration: none;
                font-weight: 500;
                border-bottom: 1px solid transparent;
                transition: all 0.2s ease;
            }
            .prose-geomap a:hover {
                border-bottom-color: #E3A12B;
            }
            .prose-geomap ul, .prose-geomap ol {
                margin-bottom: 1.5rem;
                padding-left: 1.5rem;
                font-size: 1.125rem;
                line-height: 1.8;
            }
            .prose-geomap ul { list-style-type: disc; }
            .prose-geomap ol { list-style-type: decimal; }
            .prose-geomap li { margin-bottom: 0.5rem; }
            .prose-geomap blockquote {
                border-left: 4px solid #E3A12B;
                font-style: italic;
                color: #4A342E;
                margin-bottom: 1.5rem;
                background-color: #F8F5F2; /* Soft beige tint */
                padding: 1rem 1.5rem;
                border-radius: 0 0.5rem 0.5rem 0;
            }
            .prose-geomap img, .prose-geomap iframe, .prose-geomap video {
                max-width: 100%;
                height: auto;
                border-radius: 0.5rem;
                margin: 2rem auto;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            }
            .prose-geomap pre {
                max-width: 100%;
                overflow-x: auto;
                white-space: pre-wrap;
            }
            .prose-geomap table {
                width: 100%;
                max-width: 100%;
                overflow-x: auto;
                display: block;
            }
        </style>
    </x-slot>

    <x-slot name="scripthalaman">
    </x-slot>

    <div class="pt-24 pb-12 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                {{-- Main Content Area --}}
                <div class="lg:col-span-8">
                    <article class="max-w-[800px] mx-auto">
                        
                        {{-- Breadcrumb --}}
                        <nav class="flex text-sm text-gray-500 mt-8 mb-8 font-medium w-full" aria-label="Breadcrumb">
                          <ol class="flex items-center space-x-2 w-full min-w-0">
                            <li class="flex-shrink-0">
                              <a href="{{ route('home') }}" class="hover:text-accent transition-colors">Home</a>
                            </li>
                            <li class="flex-shrink-0 flex items-center">
                              <i class="fas fa-chevron-right text-[10px] mx-2 opacity-50"></i>
                              <a href="{{ route('guest.blog') }}" class="hover:text-accent transition-colors">Blog</a>
                            </li>
                            <li class="flex items-center min-w-0" aria-current="page">
                              <i class="fas fa-chevron-right text-[10px] mx-2 opacity-50 flex-shrink-0"></i>
                              <span class="text-gray-400 truncate block">{{ $blog->title }}</span>
                            </li>
                          </ol>
                        </nav>

                        {{-- Header (Title & Meta) --}}
                        <header class="mb-8">
                            <h1 class="text-3xl sm:text-4xl md:text-[40px] font-bold text-primary-dark leading-tight mb-6">
                                {{ $blog->title }}
                            </h1>
                            
                            <div class="flex flex-wrap items-center text-sm text-gray-500 gap-y-3 gap-x-6">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-accent text-white flex items-center justify-center font-bold mr-3 shadow-sm">
                                        GM
                                    </div>
                                    <div>
                                        <p class="font-semibold text-primary-dark">Admin GeoMap</p>
                                        <p class="text-[13px]">{{ $blog->created_at->locale('id')->isoFormat('D MMMM Y') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center text-gray-400 text-[13px] lg:border-l lg:border-gray-200 lg:pl-6">
                                    <i class="fas fa-history mr-2 opacity-70"></i> Diupdate {{ $blog->updated_at->locale('id')->diffForHumans() }}
                                </div>
                            </div>
                        </header>

                        {{-- Featured Image --}}
                        <figure class="mb-10 lg:mb-14">
                            <img src="{{ $blog->gambar_url }}" alt="{{ $blog->title }}" class="w-full h-auto rounded-xl shadow-md object-cover max-h-[500px]">
                        </figure>

                        {{-- Article Content --}}
                        {{-- gm-rich: gaya tata letak editor (grid kolom, gambar berposisi/berdampingan) — revisi 2026-12 --}}
                        <div class="prose-geomap gm-rich">
                            {!! \App\Filament\RichEditor\RichEditorPreset::render($blog->text) !!}
                        </div>

                        {{-- Share Buttons Minimal --}}
                        <div class="mt-16 pt-8 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <p class="text-sm font-semibold text-gray-500 tracking-wide uppercase">Bagikan Artikel</p>
                            <div class="flex gap-3">
                                <button onclick="shareToWhatsApp()" class="w-10 h-10 rounded-full bg-gray-50 hover:bg-green-50 text-gray-600 hover:text-green-600 flex items-center justify-center transition-colors border border-gray-200" title="Share ke WhatsApp">
                                    <i class="fab fa-whatsapp text-lg"></i>
                                </button>
                                <button onclick="shareToFacebook()" class="w-10 h-10 rounded-full bg-gray-50 hover:bg-blue-50 text-gray-600 hover:text-blue-600 flex items-center justify-center transition-colors border border-gray-200" title="Share ke Facebook">
                                    <i class="fab fa-facebook-f text-lg"></i>
                                </button>
                                <button onclick="copyLink()" id="copyBtn" class="w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-600 flex items-center justify-center transition-colors border border-gray-200 relative group" title="Salin Link">
                                    <i class="fas fa-link text-lg"></i>
                                    <span id="copyTooltip" class="absolute -top-10 left-1/2 transform -translate-x-1/2 scale-0 transition-transform bg-gray-800 text-white text-xs px-2 py-1 rounded whitespace-nowrap z-50">Disalin</span>
                                </button>
                            </div>
                        </div>
                    </article>
                </div>

                {{-- Sidebar Area (Desktop Only) --}}
                <div class="hidden lg:block lg:col-span-4">
                    <aside class="sticky top-28 space-y-10 pl-8 border-l border-gray-100 min-h-[500px]">
                        
                        {{-- CTA Widget(s) --}}
                        @if($blog->advertisementCards->isNotEmpty())
                            @foreach($blog->advertisementCards as $adCard)
                            <div style="background-color: {{ $adCard->card_bg_color }}" class="rounded-xl p-6 border border-secondary-brown border-opacity-10 shadow-sm relative overflow-hidden">
                                <div class="absolute -right-4 -top-4 opacity-[0.03]">
                                    <i class="{{ $adCard->icon }} text-8xl" style="color: {{ $adCard->icon_color }}"></i>
                                </div>
                                <h3 style="color: {{ $adCard->card_text_color }}" class="font-bold text-xl mb-2 relative z-10">{{ $adCard->title }}</h3>
                                <p class="text-sm text-body font-light mb-5 relative z-10 leading-relaxed">{{ $adCard->message }}</p>
                                <a href="https://api.whatsapp.com/send?phone={{ urlencode($adCard->whatsapp_number) }}&text={{ urlencode($adCard->whatsapp_message ?? '') }}" target="_blank" style="background-color: {{ $adCard->button_bg_color }}; color: {{ $adCard->button_text_color }}" class="block w-full text-center font-semibold py-2.5 rounded-lg hover-glow-accent transition-all relative z-10 shadow-sm">
                                    <i class="{{ $adCard->button_icon }} mr-2"></i> {{ $adCard->button_text }}
                                </a>
                            </div>
                            @endforeach
                        @else
                        {{-- Default static card --}}
                        <div class="bg-alt rounded-xl p-6 border border-secondary-brown border-opacity-10 shadow-sm relative overflow-hidden">
                            <div class="absolute -right-4 -top-4 opacity-[0.03] text-secondary-brown">
                                <i class="fas fa-map-marked-alt text-8xl"></i>
                            </div>
                            <h3 class="font-bold text-xl text-primary-dark mb-2 relative z-10">Butuh Jasa Peta?</h3>
                            <p class="text-sm text-body font-light mb-5 relative z-10 leading-relaxed">Tim ahli GIS kami siap membantu pembuatan peta dan analisis tata ruang Anda secara profesional.</p>
                            <a href="https://api.whatsapp.com/send?phone=+6285298972355&text=Halo,%20saya%20ingin%20membuat%20peta" target="_blank" class="block w-full text-center bg-accent text-white font-semibold py-2.5 rounded-lg hover-glow-accent transition-all relative z-10 shadow-sm">
                                <i class="fab fa-whatsapp mr-2"></i> Hubungi Kami
                            </a>
                        </div>
                        @endif

                        {{-- Recent Articles Widget --}}
                        @if(isset($recentBlogs) && $recentBlogs->isNotEmpty())
                        <div>
                            <h3 class="font-bold text-lg text-primary-dark mb-5 pb-3 border-b border-gray-100">Artikel Terbaru</h3>
                            <div class="space-y-5">
                                @foreach($recentBlogs as $post)
                                <a href="{{ route('guest.blog.show', ['id'=>$post->id]) }}" class="group flex gap-4 items-start">
                                    <img src="{{ $post->gambar_url }}" alt="{{ $post->title }}" class="w-20 h-20 rounded-lg object-cover shadow-sm group-hover:shadow-md transition-shadow">
                                    <div class="flex-1">
                                        <h4 class="text-sm font-semibold text-primary-dark group-hover:text-accent transition-colors line-clamp-2 leading-snug">{{ $post->title }}</h4>
                                        <p class="text-xs text-gray-500 mt-2"><i class="far fa-calendar-alt mr-1 opacity-70"></i> {{ $post->created_at->locale('id')->diffForHumans() }}</p>
                                    </div>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                    </aside>
                </div>
                
            </div>

            {{-- Mobile AdvertCard (visible only on mobile/tablet) --}}
            @if($blog->advertisementCards->isNotEmpty())
            <div class="lg:hidden mt-10 max-w-[800px] mx-auto px-4">
                <div class="space-y-4">
                    @foreach($blog->advertisementCards as $adCard)
                    <div style="background-color: {{ $adCard->card_bg_color }}" class="rounded-xl p-5 border border-secondary-brown border-opacity-10 shadow-sm relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 opacity-[0.03]">
                            <i class="{{ $adCard->icon }} text-8xl" style="color: {{ $adCard->icon_color }}"></i>
                        </div>
                        <h3 style="color: {{ $adCard->card_text_color }}" class="font-bold text-lg mb-2 relative z-10">{{ $adCard->title }}</h3>
                        <p class="text-sm text-body font-light mb-4 relative z-10 leading-relaxed">{{ $adCard->message }}</p>
                        <a href="https://api.whatsapp.com/send?phone={{ urlencode($adCard->whatsapp_number) }}&text={{ urlencode($adCard->whatsapp_message ?? '') }}"
                           target="_blank"
                           style="background-color: {{ $adCard->button_bg_color }}; color: {{ $adCard->button_text_color }}"
                           class="block w-full text-center font-semibold py-2.5 rounded-lg hover-glow-accent transition-all relative z-10 shadow-sm">
                            <i class="{{ $adCard->button_icon }} mr-2"></i> {{ $adCard->button_text }}
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Mobile Related Articles (visible only on mobile/tablet) --}}
            @if(isset($recentBlogs) && $recentBlogs->isNotEmpty())
            <div class="lg:hidden mt-20 pt-12 border-t border-gray-100">
                <article class="max-w-[800px] mx-auto">
                    <h3 class="text-2xl font-bold text-primary-dark mb-8">Artikel Terkait Sebelumnya</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($recentBlogs as $post)
                        <a href="{{ route('guest.blog.show', ['id'=>$post->id]) }}" class="group flex flex-col bg-white border border-gray-100 p-4 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                            <img src="{{ $post->gambar_url }}" alt="{{ $post->title }}" class="w-full h-44 rounded-lg object-cover mb-4">
                            <h4 class="text-base font-semibold text-primary-dark group-hover:text-accent transition-colors leading-snug">{{ $post->title }}</h4>
                            <p class="text-xs text-gray-500 mt-3"><i class="far fa-calendar-alt mr-1"></i> {{ $post->created_at->locale('id')->diffForHumans() }}</p>
                        </a>
                        @endforeach
                    </div>
                </article>
            </div>
            @endif

        </div>
    </div>

    <!-- Script for Share Buttons -->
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
                const tooltip = document.getElementById('copyTooltip');
                tooltip.classList.remove('scale-0');
                tooltip.classList.add('scale-100');
                setTimeout(function() {
                    tooltip.classList.remove('scale-100');
                    tooltip.classList.add('scale-0');
                }, 2000);
            });
        }
    </script>

</x-guest-layout>
