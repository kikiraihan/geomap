{{--
    Halaman /layanan — katalog layanan GeoMap, dikelompokkan per tipe layanan.
    Data: admin → Layanan & Tipe Layanan. Teks halaman: admin → Landing Page → Halaman Layanan.

    Revisi 2026-12: listing dibuat ringkas (gambar, nama, tagline, harga, estimasi). Penjelasan
    panjang, contoh pekerjaan, rincian harga dsb. ditulis di artikel layanan → /layanan/{slug}.
    Tampilan lama: guest/services-legacy.blade.php.
--}}
@php
    $page = $settings['landing_services_page'] ?? [];
    $title = $page['title'] ?? 'Layanan Pemetaan & Analisis Spasial';
    $description = $page['description'] ?? 'Daftar layanan GeoMap: pembuatan peta, pengolahan data spasial, dan foto udara drone — lengkap dengan estimasi pengerjaan dan file yang Anda terima.';
    $priceNote = $page['price_note'] ?? 'Harga final menyesuaikan luas wilayah, ketersediaan data, dan tingkat kesulitan. Konsultasi dulu — gratis.';
    $ctaText = $page['cta_text'] ?? 'Konsultasi gratis via WhatsApp';
    $serviceCount = $catalog->sum(fn ($g) => $g['services']->count());
    $letter = fn (int $i) => chr(65 + ($i % 26));
    $groupId = fn ($g) => $g['type']?->slug ?: 'lainnya';
@endphp

<x-geomap-layout :settings="$settings" :products="$products" active="services">
    <x-slot name="metatitle">{{ $title }} — GeoMap.web.id</x-slot>
    <x-slot name="metadeskripsi">{{ $description }}</x-slot>

    <header class="page-head svc-head">
        <svg class="contour" data-contour data-seed="13" data-stroke="#C9BEA6" aria-hidden="true"></svg>
        <div class="wrap svc-head-grid">
            <div>
                <span class="mono kicker"><i class="tick"></i>Katalog layanan · {{ $serviceCount }} layanan · {{ $catalog->count() }} tipe</span>
                <h1 class="h-xl" style="margin-top:24px">{{ $title }}</h1>
                <p>{{ $description }}</p>
            </div>
            @if ($catalog->isNotEmpty())
                <nav class="box svc-toc" aria-label="Tipe layanan">
                    <div class="t"><span>Daftar isi</span><span>{{ $catalog->count() }} tipe</span></div>
                    <ol>
                        @foreach ($catalog as $i => $g)
                            <li><a href="#{{ $groupId($g) }}"><span class="mono">{{ $letter($i) }}</span>{{ $g['type']?->name ?? 'Layanan lainnya' }}<span class="mono">{{ str_pad($g['services']->count(), 2, '0', STR_PAD_LEFT) }}</span></a></li>
                        @endforeach
                    </ol>
                </nav>
            @endif
        </div>
    </header>

    @if ($catalog->isEmpty())
        <section class="sec"><div class="wrap"><div class="empty">Katalog layanan sedang disiapkan. Untuk sementara, tanyakan langsung lewat WhatsApp.</div></div></section>
    @else
        {{-- Bilah tipe yang menempel saat scroll --}}
        @if ($catalog->count() > 1)
            <nav class="svc-chips" aria-label="Lompat ke tipe layanan" data-svc-chips>
                <div class="wrap">
                    @foreach ($catalog as $i => $g)
                        <a href="#{{ $groupId($g) }}" data-chip="{{ $groupId($g) }}"><span class="mono">{{ $letter($i) }}</span>{{ $g['type']?->name ?? 'Lainnya' }}</a>
                    @endforeach
                </div>
            </nav>
        @endif

        @foreach ($catalog as $i => $g)
            @php $type = $g['type']; @endphp
            <section class="sec svc-group" id="{{ $groupId($g) }}" data-svc-group="{{ $groupId($g) }}" aria-labelledby="h-{{ $groupId($g) }}">
                <div class="wrap svc-grid">
                    <div class="svc-side">
                        <span class="svc-letter" aria-hidden="true">{{ $letter($i) }}</span>
                        <span class="mono kicker">Tipe {{ $letter($i) }} · {{ $g['services']->count() }} layanan</span>
                        <h2 class="h-l" id="h-{{ $groupId($g) }}">
                            @if ($type?->icon)<i class="{{ $type->icon }}" aria-hidden="true"></i>@endif
                            {{ $type?->name ?? 'Layanan lainnya' }}
                        </h2>
                        @if ($type?->description)<p>{{ $type->description }}</p>@endif
                    </div>

                    <div class="svc-cards">
                        @foreach ($g['services'] as $k => $service)
                            <article class="svc-card {{ $service->is_featured ? 'featured' : '' }}" id="{{ $service->slug }}">
                                <a class="svc-card-img" href="{{ $service->url }}" tabindex="-1" aria-hidden="true">
                                    @if ($service->image_url)
                                        <img src="{{ $service->image_url }}" alt="" width="640" height="400" loading="lazy" decoding="async">
                                    @else
                                        <span class="svc-card-ph">
                                            <svg class="contour" data-contour data-seed="{{ 20 + $service->id }}" data-stroke="#C9BEA6"></svg>
                                            @if ($type?->icon)<i class="{{ $type->icon }}"></i>@endif
                                        </span>
                                    @endif
                                    <span class="mono no">{{ $letter($i) }}.{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    @if ($service->badge_label || $service->is_featured)
                                        <span class="st beta">{{ $service->badge_label ?: 'Unggulan' }}</span>
                                    @endif
                                </a>
                                <div class="svc-card-body">
                                    <h3><a href="{{ $service->url }}">{{ $service->name }}</a></h3>
                                    @if ($service->tagline || $service->description)
                                        <p class="tagline">{{ $service->excerpt(140) }}</p>
                                    @endif
                                    <dl class="svc-card-meta">
                                        <div>
                                            <dt class="mono">Harga</dt>
                                            <dd><b>{{ $service->price_text ?? 'Sesuai kebutuhan' }}</b>@if ($service->price_unit)<span>{{ $service->price_unit }}</span>@endif</dd>
                                        </div>
                                        @if ($service->duration)
                                            <div><dt class="mono">Estimasi</dt><dd><b>{{ $service->duration }}</b></dd></div>
                                        @endif
                                    </dl>
                                    <div class="svc-card-acts">
                                        <a class="svc-card-more" href="{{ $service->url }}">Lihat detail <i aria-hidden="true">→</i></a>
                                        <a class="btn {{ $service->is_featured ? 'btn-or' : 'btn-ink' }}" href="{{ $service->whatsapp_url }}" target="_blank" rel="noopener">Pesan</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endforeach

        <section class="sec" style="padding-top:0;border-bottom:0">
            <div class="wrap">
                <div class="cta-row">
                    <p>{{ $priceNote }}</p>
                    <a class="btn btn-or" href="{{ \App\Support\SiteContact::whatsappUrl() }}" target="_blank" rel="noopener">{{ $ctaText }} →</a>
                </div>
            </div>
        </section>
    @endif
</x-geomap-layout>
