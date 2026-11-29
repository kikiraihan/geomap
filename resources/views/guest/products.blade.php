{{--
    Halaman /produk — daftar produk/aplikasi GeoMap. Isi dari admin → Produk,
    judul & deskripsi halaman dari admin → Landing Page → Produk.
--}}
@php
    $productSection = $settings['landing_products'] ?? [];
    $pageTitle = $productSection['page_title'] ?? 'Produk GeoMap';
    $pageDescription = $productSection['page_description'] ?? 'Aplikasi dan alat bantu dari GeoMap untuk bekerja dengan peta dan data spasial.';
@endphp

<x-geomap-layout :settings="$settings" :products="$products" active="products">
    <x-slot name="metatitle">{{ $pageTitle }} — GeoMap.web.id</x-slot>
    <x-slot name="metadeskripsi">{{ $pageDescription }}</x-slot>

    <header class="page-head">
        <svg class="contour" data-contour data-seed="5" data-stroke="#C9BEA6" aria-hidden="true"></svg>
        <div class="wrap">
            <span class="mono kicker"><i class="tick"></i>Produk Digital · {{ $products->count() }} aplikasi</span>
            <h1 class="h-xl" style="margin-top:24px">{{ $pageTitle }}</h1>
            <p>{{ $pageDescription }}</p>
        </div>
    </header>

    <section class="sec">
        <div class="wrap">
            @if ($products->isEmpty())
                <div class="empty">Belum ada produk yang ditampilkan. Pantau terus — atau tanyakan lewat WhatsApp.</div>
            @else
                <div class="plist">
                    @foreach ($products as $i => $product)
                        @php
                            $href = $product->is_openable
                                ? $product->url
                                : \App\Support\SiteContact::whatsappUrl('Halo, saya tertarik dengan '.$product->name.'. Kabari saya kalau sudah rilis.');
                        @endphp
                        <article class="prow" id="{{ $product->slug }}">
                            <div class="idx">
                                <div class="mg" style="width:72px;height:72px;font-size:30px">
                                    @if ($product->logo_url)
                                        <img src="{{ $product->logo_url }}" alt="">
                                    @else
                                        {{ $product->monogram_text }}
                                    @endif
                                </div>
                                <span class="st {{ $product->status }}">{{ $product->status_label }}</span>
                                <span class="mono kicker">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($products->count(), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div>
                                @if ($product->category)<div class="mono kicker" style="margin-bottom:10px">{{ $product->category }}</div>@endif
                                <h2>{{ $product->name }}</h2>
                                @if ($product->tagline)<p class="tagline">{{ $product->tagline }}</p>@endif
                                @if ($product->description)<p class="desc">{{ $product->description }}</p>@endif
                            </div>
                            <div>
                                @if (! empty($product->features))
                                    <h3 class="mono">Fitur utama</h3>
                                    <ul>@foreach ($product->features as $f)<li>{{ $f }}</li>@endforeach</ul>
                                @endif
                                @if (! empty($product->audience))
                                    <h3 class="mono">Untuk siapa</h3>
                                    <ul>@foreach ($product->audience as $a)<li>{{ $a }}</li>@endforeach</ul>
                                @endif
                                @if ($product->pricing)<p class="price">{{ $product->pricing }}</p>@endif
                                <a class="btn {{ $product->is_openable ? 'btn-or' : 'btn-ink' }}" href="{{ $href }}" target="_blank" rel="noopener">
                                    {{ $product->cta_text ?: ($product->is_openable ? 'Buka aplikasi' : 'Kabari saya saat rilis') }} {{ $product->is_openable ? '↗' : '→' }}
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-geomap-layout>
