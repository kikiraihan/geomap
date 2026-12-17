{{--
    Detail satu layanan — /layanan/{slug} (revisi 2026-12).
    Dibuat seperti artikel blog: sampul + tulisan panjang (penjelasan detail, contoh
    pekerjaan, rincian harga) dari admin → Layanan → "Artikel Layanan". Kotak di samping
    merangkum harga, estimasi, spesifikasi & file yang diterima + tombol pesan.
    Kalau artikel belum diisi, isi halaman memakai deskripsi + cakupan layanan.
--}}
@php
    $type = $service->type;
    $priceText = $service->price_text ?? 'Sesuai kebutuhan';
    $metaDesc = $service->excerpt(160);
    $hasArticle = $service->has_content;
@endphp

<x-geomap-layout :settings="$settings" :products="$products" active="services">
    <x-slot name="metatitle">{{ $service->name }} — Layanan GeoMap.web.id</x-slot>
    <x-slot name="metadeskripsi">{{ $metaDesc }}</x-slot>
    @if ($service->image_url)
        <x-slot name="ogimage">{{ $service->image_url }}</x-slot>
    @endif
    <x-slot name="head">
        {{-- Tata letak konten editor (grid, gambar berposisi/berdampingan) --}}
        <link rel="stylesheet" href="{{ asset('css/geomap/article.css') }}?v={{ @filemtime(public_path('css/geomap/article.css')) ?: '1' }}" />
        @if ($service->image_url)
            <link rel="preload" as="image" href="{{ $service->image_url }}">
        @endif
    </x-slot>

    <header class="page-head art-head">
        <svg class="contour" data-contour data-seed="17" data-stroke="#C9BEA6" aria-hidden="true"></svg>
        <div class="wrap">
            <nav class="crumbs mono" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a><span aria-hidden="true">/</span>
                <a href="{{ route('guest.services') }}">Layanan</a><span aria-hidden="true">/</span>
                @if ($type)
                    <a href="{{ route('guest.services') }}#{{ $type->slug }}">{{ $type->name }}</a><span aria-hidden="true">/</span>
                @endif
                <span aria-current="page">{{ $service->name }}</span>
            </nav>
            <span class="mono kicker"><i class="tick"></i>{{ $type?->name ?? 'Layanan' }}@if ($service->badge_label || $service->is_featured) · {{ $service->badge_label ?: 'Unggulan' }}@endif</span>
            <h1 class="h-xl art-title">{{ $service->name }}</h1>
            @if ($service->tagline)<p class="art-lead">{{ $service->tagline }}</p>@endif
            <div class="art-meta mono">
                <span>Harga: {{ $priceText }}</span>
                @if ($service->duration)<span>Estimasi: {{ $service->duration }}</span>@endif
                @if ($hasArticle)<span>± {{ $service->read_minutes }} menit baca</span>@endif
            </div>
        </div>
    </header>

    <section class="sec art-sec">
        <div class="wrap art-grid">
            <article class="art-main">
                @if ($service->image_url)
                    <figure class="art-cover">
                        <img src="{{ $service->image_url }}" alt="{{ $service->name }}" width="1200" height="675" fetchpriority="high" decoding="async">
                    </figure>
                @endif

                <div class="article-body gm-rich">
                    @if ($hasArticle)
                        {!! \App\Filament\RichEditor\RichEditorPreset::render($service->content) !!}
                    @else
                        @if ($service->description)
                            <p>{!! nl2br(e($service->description)) !!}</p>
                        @endif
                        @if (! empty($service->features))
                            <h2>Yang Anda dapatkan</h2>
                            <ul>
                                @foreach ($service->features as $f)<li>{{ $f }}</li>@endforeach
                            </ul>
                        @endif
                        @if (blank($service->description) && empty($service->features))
                            <p>Detail layanan ini sedang kami tulis. Ceritakan kebutuhan Anda lewat WhatsApp — konsultasi gratis.</p>
                        @endif
                    @endif
                </div>

                <div class="art-share">
                    <span class="mono">Bagikan</span>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($service->name.' — '.url()->current()) }}" target="_blank" rel="noopener" aria-label="Bagikan ke WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" aria-label="Bagikan ke Facebook"><i class="fab fa-facebook-f"></i></a>
                    <button type="button" data-copy-link aria-label="Salin link"><i class="fas fa-link"></i><span data-copied hidden>Disalin</span></button>
                </div>
            </article>

            <aside class="art-side">
                <dl class="spec art-spec">
                    <div class="t mono"><span>Ringkasan layanan</span><span>{{ $type?->name ? \Illuminate\Support\Str::limit($type->name, 22) : '' }}</span></div>
                    <div>
                        <dt class="mono">Harga</dt>
                        <dd><b>{{ $priceText }}</b>@if ($service->price_unit)<span>{{ $service->price_unit }}</span>@endif</dd>
                    </div>
                    @if ($service->duration)
                        <div><dt class="mono">Estimasi</dt><dd>{{ $service->duration }}</dd></div>
                    @endif
                    @foreach ($service->specs ?? [] as $spec)
                        @if (filled($spec['label'] ?? null) && filled($spec['value'] ?? null))
                            <div><dt class="mono">{{ $spec['label'] }}</dt><dd>{{ $spec['value'] }}</dd></div>
                        @endif
                    @endforeach
                    @if (! empty($service->deliverables))
                        <div>
                            <dt class="mono">File diterima</dt>
                            <dd class="chips">@foreach ($service->deliverables as $d)<span class="mono">{{ $d }}</span>@endforeach</dd>
                        </div>
                    @endif
                    <a class="btn btn-or" href="{{ $service->whatsapp_url }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Pesan layanan ini</a>
                    <a class="btn btn-line" href="{{ route('guest.services') }}">← Semua layanan</a>
                </dl>
                @php $priceNote = $settings['landing_services_page']['price_note'] ?? 'Harga final menyesuaikan luas wilayah, ketersediaan data, dan tingkat kesulitan. Konsultasi dulu — gratis.'; @endphp
                @if (filled($priceNote))<p class="art-note">{{ $priceNote }}</p>@endif
            </aside>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="sec art-related" aria-labelledby="h-terkait">
            <div class="wrap">
                <h2 class="mono kicker" id="h-terkait">Layanan lain{{ $type ? ' · '.$type->name : '' }}</h2>
                <div class="svc-cards three">
                    @foreach ($related as $item)
                        <article class="svc-card">
                            <a class="svc-card-img" href="{{ $item->url }}" tabindex="-1" aria-hidden="true">
                                @if ($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="" width="640" height="400" loading="lazy" decoding="async">
                                @else
                                    <span class="svc-card-ph"><svg class="contour" data-contour data-seed="{{ 20 + $item->id }}" data-stroke="#C9BEA6"></svg>@if ($type?->icon)<i class="{{ $type->icon }}"></i>@endif</span>
                                @endif
                            </a>
                            <div class="svc-card-body">
                                <h3><a href="{{ $item->url }}">{{ $item->name }}</a></h3>
                                <p class="tagline">{{ $item->excerpt(120) }}</p>
                                <dl class="svc-card-meta">
                                    <div><dt class="mono">Harga</dt><dd><b>{{ $item->price_text ?? 'Sesuai kebutuhan' }}</b></dd></div>
                                    @if ($item->duration)<div><dt class="mono">Estimasi</dt><dd><b>{{ $item->duration }}</b></dd></div>@endif
                                </dl>
                                <div class="svc-card-acts"><a class="svc-card-more" href="{{ $item->url }}">Lihat detail <i aria-hidden="true">→</i></a></div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-geomap-layout>
