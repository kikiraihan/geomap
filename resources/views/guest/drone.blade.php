{{--
    Halaman /pemetaan-drone — landing khusus layanan pemetaan drone (revisi 2026-12),
    struktur mengikuti katili.dev/co-researcher: hero → tentang → output → paket → proses
    → pemanfaatan → FAQ → CTA. Hero memakai animasi 3D three.js (public/js/geomap/drone-scene.js,
    sumber: resources/js/geomap/drone-scene.js → `npm run build:drone`).

    Semua teks diatur dari admin → Landing Page → "Halaman Drone". Field yang dikosongkan
    admin = disembunyikan; key yang belum pernah disimpan = pakai bawaan App\Support\DronePage.
    Paket diambil dari Layanan dengan tipe yang dipilih di admin (default: tipe ber-slug "drone").
--}}
@php
    $val = fn (string $key) => \App\Support\DronePage::value($page, $key);
    $list = fn (string $key) => \App\Support\DronePage::items($page, $key);
    $on = fn (string $key) => (bool) ($page['show_'.$key] ?? true);

    $title = $val('title') ?: 'Pemetaan Drone';
    $titleEm = $val('title_highlight');
    $lead = $val('description');
    $badges = $list('badges');
    $metaDesc = $val('meta_description') ?: $lead;

    $aboutTitle = $val('about_title');
    $aboutParagraphs = $list('about_paragraphs');
    $quote = $val('quote');
    $stats = $list('stats');
    $outputs = $list('outputs');
    $steps = $list('steps');
    $uses = $list('use_cases');
    $faqs = $list('faq');

    $ctaTitle = $val('cta_title') ?: 'Siap memetakan lokasi Anda dari udara?';
    $ctaText = $val('cta_text');
    $waUrl = \App\Support\SiteContact::whatsappUrl($val('whatsapp_message') ?: null);
    $ver = fn (string $path) => asset($path).'?v='.(@filemtime(public_path($path)) ?: '1');
    $sectionNo = 0;
    $nextNo = function () use (&$sectionNo) { return str_pad((string) ++$sectionNo, 2, '0', STR_PAD_LEFT); };
@endphp

<x-geomap-layout :settings="$settings" :products="$products" active="drone">
    <x-slot name="metatitle">{{ $title }} — Jasa Foto Udara & Fotogrametri | GeoMap.web.id</x-slot>
    <x-slot name="metadeskripsi">{{ $metaDesc }}</x-slot>
    <x-slot name="metakeywords">jasa pemetaan drone, jasa foto udara, orthophoto, fotogrametri, DSM DTM, peta kontur drone, model 3D drone, hitung volume stockpile, peta desa drone</x-slot>
    @if (! empty($page['og_image']))
        <x-slot name="ogimage">{{ Storage::disk('public')->url($page['og_image']) }}</x-slot>
    @endif

    {{-- ================= HERO + ADEGAN 3D ================= --}}
    <header class="drone-hero">
        <div class="drone-stage" data-drone-scene aria-hidden="true">
            <svg class="contour drone-fallback" data-contour data-seed="21" data-stroke="#C9BEA6"></svg>
        </div>
        <div class="wrap drone-hero-grid">
            <div class="drone-copy">
                <span class="mono kicker"><i class="tick"></i>Layanan · Foto Udara · Fotogrametri</span>
                <h1 class="h-xl">{{ $title }}@if (filled($titleEm))<span class="o">{{ $titleEm }}</span>@endif</h1>
                @if (filled($lead))<p class="lead">{{ $lead }}</p>@endif
                <div class="acts">
                    <a class="btn btn-or" href="{{ $waUrl }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Diskusi kebutuhan</a>
                    <a class="btn btn-line" href="#{{ $droneServices->isNotEmpty() ? 'paket' : 'output' }}">{{ $droneServices->isNotEmpty() ? 'Lihat paket' : 'Lihat output' }}</a>
                </div>
                @if (! empty($badges))
                    <ul class="drone-badges">
                        @foreach ($badges as $b)<li class="mono">{{ $b }}</li>@endforeach
                    </ul>
                @endif
            </div>
            <div class="box drone-hud" aria-hidden="true">
                <div class="t"><span>Misi survei · live</span><span class="rec">● rec</span></div>
                <div class="r"><span>Ketinggian AGL</span><b><span data-hud="alt">120,0</span> m</b></div>
                <div class="r"><span>Foto diambil</span><b data-hud="photos">0</b></div>
                <div class="r"><span>Luas terpetakan</span><b><span data-hud="area">0,00</span> ha</b></div>
                <div class="r"><span>Overlap</span><b>80 / 70 %</b></div>
                <div class="scale"><div class="bar"><i></i><i></i><i></i><i></i></div><div class="nums"><span>0</span><span>25</span><span>50 m</span></div></div>
            </div>
        </div>
    </header>

    {{-- ================= TENTANG ================= --}}
    @if ($on('about') && (filled($aboutTitle) || ! empty($aboutParagraphs)))
        <section class="sec" id="tentang" aria-labelledby="h-tentang">
            <div class="wrap drone-about">
                <div>
                    <span class="mono kicker">§ {{ $nextNo() }} — Tentang layanan</span>
                    @if (filled($aboutTitle))<h2 class="h-l" id="h-tentang">{{ $aboutTitle }}</h2>@endif
                    @foreach ($aboutParagraphs as $p)<p class="drone-p">{{ is_array($p) ? ($p['text'] ?? '') : $p }}</p>@endforeach
                    @if (filled($quote))<blockquote class="drone-quote">“{{ $quote }}”</blockquote>@endif
                </div>
                @if (! empty($stats))
                    <div class="drone-stats">
                        <div class="t mono"><span>Spesifikasi umum</span><span>±</span></div>
                        @foreach ($stats as $s)
                            <div class="st-i"><b>{{ $s['value'] ?? '' }}</b><span>{{ $s['label'] ?? '' }}</span></div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- ================= OUTPUT ================= --}}
    @if ($on('outputs') && ! empty($outputs))
        <section class="sec" id="output" aria-labelledby="h-output">
            <div class="wrap">
                <div class="sec-head">
                    <span class="mono">§ {{ $nextNo() }} — Hasil yang diterima</span>
                    <h2 class="h-l" id="h-output">{{ $val('outputs_title') ?: 'Hasil yang diterima' }}</h2>
                    @if (filled($val('outputs_description')))<p>{{ $val('outputs_description') }}</p>@endif
                </div>
                <div class="drone-outputs">
                    @foreach ($outputs as $i => $o)
                        <article class="drone-out">
                            <span class="mono n">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            @if (filled($o['icon'] ?? null))<i class="{{ $o['icon'] }}" aria-hidden="true"></i>@endif
                            <h3>{{ $o['title'] ?? '' }}</h3>
                            @if (filled($o['description'] ?? null))<p>{{ $o['description'] }}</p>@endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= PAKET (dari admin → Layanan) ================= --}}
    @if ($on('packages') && $droneServices->isNotEmpty())
        <section class="sec drone-pkg" id="paket" aria-labelledby="h-paket">
            <div class="wrap">
                <div class="sec-head">
                    <span class="mono">§ {{ $nextNo() }} — Paket layanan</span>
                    <h2 class="h-l" id="h-paket">{{ $val('packages_title') ?: 'Paket pemetaan drone' }}</h2>
                    @if (filled($val('packages_description')))<p>{{ $val('packages_description') }}</p>@endif
                </div>
                <div class="svc-cards three">
                    @foreach ($droneServices as $service)
                        <article class="svc-card {{ $service->is_featured ? 'featured' : '' }}">
                            <a class="svc-card-img" href="{{ $service->url }}" tabindex="-1" aria-hidden="true">
                                @if ($service->image_url)
                                    <img src="{{ $service->image_url }}" alt="" width="640" height="400" loading="lazy" decoding="async">
                                @else
                                    <span class="svc-card-ph"><svg class="contour" data-contour data-seed="{{ 40 + $service->id }}" data-stroke="#C9BEA6"></svg><i class="fas fa-helicopter"></i></span>
                                @endif
                                @if ($service->badge_label || $service->is_featured)
                                    <span class="st beta">{{ $service->badge_label ?: 'Unggulan' }}</span>
                                @endif
                            </a>
                            <div class="svc-card-body">
                                <h3><a href="{{ $service->url }}">{{ $service->name }}</a></h3>
                                <p class="tagline">{{ $service->excerpt(130) }}</p>
                                <dl class="svc-card-meta">
                                    <div><dt class="mono">Harga</dt><dd><b>{{ $service->price_text ?? 'Sesuai kebutuhan' }}</b>@if ($service->price_unit)<span>{{ $service->price_unit }}</span>@endif</dd></div>
                                    @if ($service->duration)<div><dt class="mono">Estimasi</dt><dd><b>{{ $service->duration }}</b></dd></div>@endif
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
    @endif

    {{-- ================= PROSES ================= --}}
    @if ($on('steps') && ! empty($steps))
        <section class="sec layers drone-steps" id="proses" aria-labelledby="h-proses">
            <div class="wrap">
                <div class="sec-head">
                    <span class="mono">§ {{ $nextNo() }} — Cara kerja</span>
                    <h2 class="h-l" id="h-proses">{{ $val('steps_title') ?: 'Cara kerja' }}</h2>
                    @if (filled($val('steps_description')))<p>{{ $val('steps_description') }}</p>@endif
                </div>
                <ol class="drone-step-grid">
                    @foreach ($steps as $i => $s)
                        <li>
                            <span class="num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $s['title'] ?? '' }}</h3>
                            @if (filled($s['description'] ?? null))<p>{{ $s['description'] }}</p>@endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- ================= PEMANFAATAN ================= --}}
    @if ($on('use_cases') && ! empty($uses))
        <section class="sec" id="pemanfaatan" aria-labelledby="h-guna">
            <div class="wrap">
                <div class="sec-head">
                    <span class="mono">§ {{ $nextNo() }} — Pemanfaatan</span>
                    <h2 class="h-l" id="h-guna">{{ $val('use_cases_title') ?: 'Pemanfaatan' }}</h2>
                </div>
                <div class="legend-grid drone-uses">
                    @foreach ($uses as $i => $u)
                        <div class="lg">
                            <span class="n">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span><span class="nm">{{ $u['title'] ?? '' }}</span>@if (filled($u['description'] ?? null))<small>{{ $u['description'] }}</small>@endif</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= FAQ ================= --}}
    @if ($on('faq') && ! empty($faqs))
        <section class="sec" id="faq-drone" aria-labelledby="h-faq">
            <div class="wrap faq">
                <div>
                    <span class="mono kicker">§ {{ $nextNo() }} — FAQ</span>
                    <h2 class="h-l" id="h-faq">Pertanyaan umum</h2>
                </div>
                <div>
                    @foreach ($faqs as $f)
                        <details>
                            <summary>{{ $f['question'] ?? '' }}</summary>
                            <p>{{ $f['answer'] ?? '' }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= CTA ================= --}}
    <section class="sec drone-cta" aria-labelledby="h-cta-drone">
        <svg class="contour" data-contour data-seed="33" data-stroke="#3a3c3f" aria-hidden="true"></svg>
        <div class="wrap">
            <h2 class="h-l" id="h-cta-drone">{{ $ctaTitle }}</h2>
            @if (filled($ctaText))<p>{{ $ctaText }}</p>@endif
            <div class="acts">
                <a class="btn btn-or" href="{{ $waUrl }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Chat WhatsApp</a>
                @if (\App\Models\Service::hasPublic())
                    <a class="btn btn-line" href="{{ route('guest.services') }}">Semua layanan</a>
                @endif
            </div>
        </div>
    </section>

    <x-slot name="scripts">
        <script type="module" src="{{ $ver('js/geomap/drone-scene.js') }}"></script>
    </x-slot>
</x-geomap-layout>
