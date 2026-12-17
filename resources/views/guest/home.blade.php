{{--
    Landing page GeoMap — tema "lembar peta" (revamp 2026-11).
    Tampilan lama disimpan di guest/home-legacy.blade.php sebagai referensi.
    Semua teks diatur dari admin → Landing Page; setiap section (kecuali hero)
    bisa disembunyikan lewat tab "Tampilan Section".
--}}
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
    $sections = $settings['landing_sections'] ?? [];
    $toolsStrip = $settings['landing_tools_strip'] ?? [];
    $productSection = $settings['landing_products'] ?? [];
    $faq = $settings['landing_faq'] ?? [];
    $finalCta = $settings['landing_final_cta'] ?? [];
    $clientsSection = $settings['landing_clients'] ?? [];

    $show = fn (string $key) => (bool) ($sections['show_'.$key] ?? true);
    $text = fn ($item, string $field = 'name') => is_array($item) ? ($item[$field] ?? '') : (string) $item;
    $waUrl = \App\Support\SiteContact::whatsappUrl();
    $sectionNo = 0;
    $nextNo = function () use (&$sectionNo) { return str_pad((string) ++$sectionNo, 2, '0', STR_PAD_LEFT); };

    // ---- Hero ----
    $heroBg = ! empty($hero['background_image']) ? Storage::disk('public')->url($hero['background_image']) : asset('images/landing.jpg');
    $heroOpacity = max(5, min(60, (int) ($hero['background_opacity'] ?? 22))) / 100;
    $heroParallax = (bool) ($hero['parallax'] ?? true);
    // Field yang sengaja dikosongkan admin = disembunyikan; belum pernah disimpan = pakai default.
    $heroTagline = array_key_exists('tagline', $hero) ? $hero['tagline'] : 'untuk skripsi, proyek & izin usaha.';
    $heroSecondary = array_key_exists('secondary_cta_text', $hero) ? $hero['secondary_cta_text'] : 'Lihat jenis peta';
    $mapItems = array_values(array_filter($mapTypes['items'] ?? [], fn ($i) => filled(is_array($i) ? ($i['name'] ?? '') : $i)));
    // "Dan lain-lain" bukan jenis peta — tampil di catatan bawah legenda, tidak dihitung.
    $mapHasOthers = false;
    $mapItems = array_values(array_filter($mapItems, function ($i) use (&$mapHasOthers) {
        $isOthers = (bool) preg_match('/^\s*(dan\s+)?lain[\s-]*lain/i', is_array($i) ? ($i['name'] ?? '') : $i);
        $mapHasOthers = $mapHasOthers || $isOthers;

        return ! $isOthers;
    }));
    $heroFacts = $hero['facts'] ?? [
        ['value' => (count($mapItems) ?: 18).'+', 'label' => 'jenis peta'],
        ['value' => '∞', 'label' => 'revisi sampai sesuai'],
        ['value' => 'SHP', 'label' => 'siap untuk OSS'],
    ];

    // ---- Klien ("Dipercaya oleh", admin → Landing Page → Klien) ----
    $clientItems = collect($clientsSection['items'] ?? [])
        ->filter(fn ($c) => is_array($c) && filled($c['name'] ?? null))
        ->map(fn ($c) => [
            'name' => $c['name'],
            'url' => filled($c['url'] ?? null) ? $c['url'] : null,
            'logo' => filled($c['logo'] ?? null) ? Storage::disk('public')->url($c['logo']) : null,
            'initials' => collect(preg_split('/\s+/', trim(preg_replace('/^(PT|CV|UD)\.?\s+/i', '', $c['name']))))
                ->filter()->take(3)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode(''),
        ])->values();
    $clientsLabel = array_key_exists('label', $clientsSection) ? $clientsSection['label'] : 'Klien & Mitra';
    $clientsHeading = array_key_exists('heading', $clientsSection) ? $clientsSection['heading'] : 'Dipercaya oleh';
    $clientsDescription = array_key_exists('description', $clientsSection) ? $clientsSection['description'] : 'Instansi, perusahaan, dan kampus yang sudah memakai peta dari GeoMap.';
    $clientsGrayscale = (bool) ($clientsSection['grayscale'] ?? true);

    // ---- Lainnya ----
    $stripItems = $toolsStrip['items'] ?? ['ArcGIS', 'QGIS', 'Drone Fotogrametri', 'Citra Satelit', 'SHP · KML · GeoJSON'];
    $mapImage = ! empty($mapTypes['image']) ? Storage::disk('public')->url($mapTypes['image']) : asset('images/map.webp');
    $dataItems = array_values(array_filter($dataProcessing['items'] ?? [], fn ($i) => filled(is_array($i) ? ($i['name'] ?? '') : $i)));
    $dataHasOthers = (bool) collect($dataItems)->contains(fn ($i) => preg_match('/^\s*(dan\s+)?lain[\s-]*lain/i', is_array($i) ? ($i['name'] ?? '') : $i));
    $dataItems = array_values(array_filter($dataItems, fn ($i) => ! preg_match('/^\s*(dan\s+)?lain[\s-]*lain/i', is_array($i) ? ($i['name'] ?? '') : $i)));
    $aboutImage = ! empty($about['image']) ? Storage::disk('public')->url($about['image']) : asset('images/DroneRSBayangkara.jpg');
    // Galeri kerja lapangan (admin → Tentang Kami → Galeri). Kosong = Gambar Tentang + foto bawaan.
    $gallery = collect($about['gallery'] ?? [])
        ->filter(fn ($g) => filled($g['image'] ?? null))
        ->map(fn ($g) => [
            'src' => Storage::disk('public')->url($g['image']),
            'caption' => $g['caption'] ?? '',
            'place' => $g['place'] ?? '',
        ])->values();
    if ($gallery->isEmpty()) {
        $gallery = collect([
            ['src' => $aboutImage, 'caption' => 'Operasi drone untuk foto udara kawasan', 'place' => 'Dokumentasi lapangan'],
            ['src' => asset('images/landing_min2.jpg'), 'caption' => 'Survei dan pengukuran bersama tim di lapangan', 'place' => 'Dokumentasi lapangan'],
            ['src' => asset('images/tim/all.jpg'), 'caption' => 'Tim GeoMap', 'place' => 'Makassar'],
        ]);
    }
    $chapters = array_values(array_filter([
        ['label' => $about['chapter_1_label'] ?? 'Latar', 'html' => $about['paragraph_1'] ?? ''],
        ['label' => $about['chapter_2_label'] ?? 'Yang kami kerjakan', 'html' => $about['paragraph_2'] ?? ''],
        ['label' => $about['expert_title'] ?? 'Tenaga Ahli dan Terampil', 'html' => $about['expert_description'] ?? ''],
    ], fn ($c) => filled(strip_tags((string) $c['html']))));
    $featureItems = $features['items'] ?? [];
    $steps = array_values(array_filter($orderProcess['steps'] ?? [], fn ($s) => filled(is_array($s) ? ($s['description'] ?? $s['title'] ?? '') : $s)));
    $members = $team['members'] ?? [];
    $defaultTeamImages = [
        0 => asset('images/tim/fikri1.jpg'),
        1 => asset('images/tim/alga1.jpg'),
        2 => asset('images/tim/rifky1.jpg'),
    ];
    $faqItems = $faq['items'] ?? [
        ['question' => 'Berapa lama pengerjaan satu peta?', 'answer' => 'Tergantung jenis peta dan ketersediaan data. Estimasi waktu diberikan saat konsultasi, sebelum pengerjaan dimulai.'],
        ['question' => 'Apakah bisa untuk peta skripsi / tesis?', 'answer' => 'Bisa — mulai dari peta lokasi penelitian, titik sampel, sampai peta hasil analisis.'],
        ['question' => 'Format file apa yang saya terima?', 'answer' => 'JPEG/PDF siap cetak, SHP, atau format lain sesuai kebutuhan.'],
        ['question' => 'Bagaimana kalau peta belum sesuai?', 'answer' => 'Ajukan revisi sampai peta sesuai dengan yang Anda butuhkan.'],
    ];
@endphp

<x-geomap-layout :settings="$settings" :products="$products" active="home">
    <x-slot name="metatitle">{{ $seo['title'] ?? 'Jasa Pembuatan Peta ArcGIS (Profesional, Cepat dan Terjangkau)' }}</x-slot>
    <x-slot name="metadeskripsi">{{ $seo['description'] ?? 'Kami melayani Jasa Pembuatan Peta untuk berbagai macam kebutuhan peta anda seperti Project, Penelitian, Skripsi dll. Hubungi WhatsApp : 0852-9897-2355' }}</x-slot>
    <x-slot name="metakeywords">{{ is_array($seo['keywords'] ?? null) ? implode(', ', $seo['keywords']) : ($seo['keywords'] ?? 'Jasa pembuatan peta, jasa pembuatan peta arcgis, jasa pemetaan') }}</x-slot>
    <x-slot name="head">
        <link rel="preload" as="image" href="{{ $heroBg }}">
    </x-slot>

    {{-- ================= HERO (satu lembar peta) ================= --}}
    <header class="hero" @if($heroParallax) data-parallax-hero @endif>
        <div class="hero-bg" style="--bg:url('{{ $heroBg }}');--op:{{ $heroOpacity }}" role="img" aria-label="Tim GeoMap melakukan survei lapangan"></div>
        <svg class="contour" data-contour data-seed="7" data-stroke="#B9AE97" aria-hidden="true"></svg>
        <div class="hero-frame" aria-hidden="true">
            <div class="tx"><span>119°24'</span><span>119°26'</span><span>119°28'</span><span>119°30'</span></div>
            <div class="ty"><span>5°08'</span><span>5°10'</span><span>5°12'</span></div>
        </div>
        <div class="wrap">
            <div>
                <div class="eyebrow mono">
                    <span><i class="tick"></i>{{ $hero['eyebrow'] ?? 'Jasa Pemetaan & GIS' }}</span>
                    <span>ArcGIS · QGIS · Drone</span>
                </div>
                {{-- h1 tetap heading hero dari admin ("Jasa Pembuatan Peta") demi SEO --}}
                <h1 class="h-xl">{{ $hero['heading'] ?? 'Jasa Pembuatan Peta' }}@if(filled($heroTagline)) <span class="o">{{ $heroTagline }}</span>@endif</h1>
                <p class="lead">{!! $hero['subheading'] ?? 'Selamat datang di <b>GeoMap</b>, mulai buat peta Anda sekarang juga.' !!}</p>
                <div class="acts">
                    <a class="btn btn-or" href="{{ $waUrl }}" target="_blank" rel="noopener">{{ $hero['cta_text'] ?? 'Hubungi Kami' }} →</a>
                    @if (filled($heroSecondary) && $show('map_types'))
                        <a class="btn btn-line" href="#layanan">{{ $heroSecondary }}</a>
                    @endif
                </div>
                @if (! empty($heroFacts))
                    <div class="facts">
                        @foreach ($heroFacts as $fact)
                            <div><b>{{ $fact['value'] ?? '' }}</b><span>{{ $fact['label'] ?? '' }}</span></div>
                        @endforeach
                    </div>
                @endif
            </div>
            <aside class="hero-meta" aria-hidden="true">
                <div class="box north">
                    <svg width="20" height="38" viewBox="0 0 20 38"><path d="M10 2 L18 30 L10 24 L2 30Z" fill="#17191B"/><text x="10" y="37" text-anchor="middle" font-size="8" font-family="IBM Plex Mono">U</text></svg>
                    <span class="mono" style="font-size:10px">Lembar 01<br>GeoMap.web.id</span>
                </div>
                <div class="box legend">
                    <div class="t"><span>Legenda</span></div>
                    <div class="r"><i class="sw" style="background:#E5601A"></i>Lokasi survei</div>
                    <div class="r"><i class="sw" style="background:#3E5A3C"></i>Tutupan vegetasi</div>
                    <div class="r"><i class="sw" style="background:#2F6B85"></i>Sungai / DAS</div>
                    <div class="r"><i class="sw" style="background:transparent;border-style:dashed"></i>Batas wilayah</div>
                </div>
                <div class="box scale">
                    <span class="mono" style="font-size:9px">Skala 1 : 25.000</span>
                    <div class="bar"><i></i><i></i><i></i><i></i></div>
                    <div class="nums"><span>0</span><span>500</span><span>1000 m</span></div>
                </div>
            </aside>
        </div>
    </header>

    {{-- ================= STRIP PERANGKAT KERJA ================= --}}
    @if ($show('tools_strip') && ! empty($stripItems))
        <div class="strip">
            <div class="wrap">
                <span class="mono">{{ $toolsStrip['label'] ?? 'Perangkat kerja kami' }}</span>
                <ul>
                    @foreach ($stripItems as $i => $item)
                        <li><span>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>{{ $text($item) }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- ================= KLIEN (Dipercaya oleh) ================= --}}
    @if ($show('clients') && $clientItems->isNotEmpty())
        <section class="sec clients" id="klien" aria-labelledby="h-klien">
            <div class="wrap">
                <div class="sec-head">
                    <span class="mono">§ {{ $nextNo() }}@if(filled($clientsLabel)) — {{ $clientsLabel }}@endif</span>
                    <h2 class="h-l" id="h-klien">{{ filled($clientsHeading) ? $clientsHeading : 'Dipercaya oleh' }}</h2>
                    @if (filled($clientsDescription))<p>{{ $clientsDescription }}</p>@endif
                </div>
                {{-- Revisi 2026-12: logo kecil + berjalan seperti ticker berita (hotline).
                     Daftar dirender dua kali supaya loop CSS mulus; salinan kedua aria-hidden. --}}
                <div class="client-ticker{{ $clientsGrayscale ? ' is-mono' : '' }}" style="--dur: {{ max(24, $clientItems->count() * (int) ceil(8 / max(1, $clientItems->count())) * 4) }}s">
                    <span class="client-ticker-label mono" aria-hidden="true"><i></i>{{ filled($clientsLabel) ? $clientsLabel : 'Klien' }}</span>
                    <div class="client-ticker-viewport">
                        <div class="client-track">
                            {{-- Klien sedikit → daftar diulang supaya satu baris selalu lebih lebar dari layar. --}}
                            @php $tickerReps = max(1, (int) ceil(8 / max(1, $clientItems->count()))); @endphp
                            @foreach ([false, true] as $isCopy)
                                <ul class="client-row" @if($isCopy) aria-hidden="true" @endif>
                                    @foreach (range(1, $tickerReps) as $rep)
                                    @foreach ($clientItems as $i => $client)
                                        @php $dup = $isCopy || $rep > 1; @endphp
                                        <li @if($dup && ! $isCopy) aria-hidden="true" @endif>
                                            @if ($client['url'])<a class="client" href="{{ $client['url'] }}" target="_blank" rel="noopener nofollow" @if($dup) tabindex="-1" @endif>@else<div class="client">@endif
                                                <span class="lg-box">
                                                    @if ($client['logo'])
                                                        <img src="{{ $client['logo'] }}" alt="{{ $dup ? '' : 'Logo '.$client['name'] }}" loading="lazy">
                                                    @else
                                                        <span class="ini" aria-hidden="true">{{ $client['initials'] }}</span>
                                                    @endif
                                                </span>
                                                <span class="nm">{{ $client['name'] }}</span>
                                            @if ($client['url'])</a>@else</div>@endif
                                        </li>
                                    @endforeach
                                    @endforeach
                                </ul>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= JENIS PETA (legenda) ================= --}}
    @if ($show('map_types') && ! empty($mapItems))
        <section class="sec" id="layanan" aria-labelledby="h-layanan">
            <div class="wrap">
                <div class="sec-head">
                    <span class="mono">§ {{ $nextNo() }} — Legenda Layanan</span>
                    <h2 class="h-l" id="h-layanan">{{ $mapTypes['heading'] ?? 'Jenis Peta' }}</h2>
                    <p>{{ $mapTypes['intro_text'] ?? 'Kami melayani pembuatan berbagai Jenis Peta :' }}</p>
                </div>
                <div class="types">
                    <div class="types-map"><div class="clip"><img src="{{ $mapImage }}" alt="Contoh peta tematik" loading="lazy"></div></div>
                    <div>
                        <div class="legend-grid">
                            @foreach ($mapItems as $i => $item)
                                <div class="lg">
                                    <span class="n">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    @include('guest.partials.map-symbol', ['i' => $i])
                                    <span class="nm">{{ $text($item) }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="legend-foot mono">
                            <span>Total {{ count($mapItems) }} jenis peta{{ $mapHasOthers ? ' · & lain-lain sesuai pesanan' : '' }}</span>
                            @if (\App\Models\Service::hasPublic())
                                <a href="{{ route('guest.services') }}">Lihat katalog layanan & harga →</a>
                            @else
                                <a href="{{ \App\Support\SiteContact::whatsappUrl('Halo, saya ingin bertanya tentang jenis peta lain') }}" target="_blank" rel="noopener">Tanya jenis peta lain →</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= PENGOLAHAN DATA (layer) ================= --}}
    @if ($show('data_processing') && ! empty($dataItems))
        <section class="sec layers" id="olah-data" aria-labelledby="h-olah">
            <div class="wrap">
                <div class="sec-head">
                    <span class="mono">§ {{ $nextNo() }} — Analisis Spasial</span>
                    <h2 class="h-l" id="h-olah">{{ $dataProcessing['heading'] ?? 'Pengolahan Data Spasial' }}</h2>
                    <p>{{ $dataProcessing['intro_text'] ?? 'Kami juga melayani berbagai Pengolahan data spasial diantaranya:' }}</p>
                </div>
                <div class="layer-wrap">
                    <div class="stack" aria-hidden="true">
                        <div class="pl" style="top:6%;background:rgba(47,107,133,.55)"></div><span class="lbl mono" style="top:calc(6% + 34px)">Hidrologi</span>
                        <div class="pl" style="top:24%;background:rgba(62,90,60,.65)"></div><span class="lbl mono" style="top:calc(24% + 34px)">Tutupan lahan</span>
                        <div class="pl" style="top:42%;background:rgba(229,96,26,.8)"></div><span class="lbl mono" style="top:calc(42% + 34px)">Rawan bencana</span>
                        <div class="pl" style="top:60%;background:repeating-linear-gradient(45deg,#F2EEE4 0 1px,transparent 1px 12px)"></div><span class="lbl mono" style="top:calc(60% + 34px)">Batas wilayah</span>
                    </div>
                    <ol class="op">
                        @foreach ($dataItems as $i => $item)
                            <li><span class="mono">{{ chr(65 + ($i % 26)) }}</span>{{ $text($item) }}</li>
                        @endforeach
                        @if ($dataHasOthers)
                            <li><span class="mono">+</span><span style="color:#a7a49b">Dan lain-lain, sesuai kebutuhan</span></li>
                        @endif
                    </ol>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= TENTANG (cerita + galeri lapangan) ================= --}}
    @if ($show('about'))
        <section class="sec story" id="tentang" aria-labelledby="h-tentang">
            <div class="wrap">
                <div class="sec-head story-head">
                    <span class="mono">§ {{ $nextNo() }} — Tentang GeoMap</span>
                    <h2 class="h-l" id="h-tentang">{{ $about['heading'] ?? 'Bekerja bersama kami dengan senang hati' }}</h2>
                </div>

                <div class="story-grid">
                    {{-- Galeri foto kerja tim: carousel sederhana, klik = preview besar --}}
                    <div class="gallery" data-gallery>
                        <div class="g-frame">
                            <div class="g-ticks mono" aria-hidden="true"><span>Dokumentasi lapangan</span><span><b data-g-cur>01</b> / {{ str_pad($gallery->count(), 2, '0', STR_PAD_LEFT) }}</span></div>
                            <div class="g-track" data-g-track tabindex="0" aria-label="Galeri foto kerja tim di lapangan" aria-roledescription="carousel">
                                @foreach ($gallery as $i => $g)
                                    <figure class="g-slide" aria-roledescription="slide" aria-label="{{ $i + 1 }} dari {{ $gallery->count() }}">
                                        <button type="button" class="g-open" data-g-open="{{ $i }}" aria-label="Perbesar foto: {{ $g['caption'] ?: 'foto '.($i + 1) }}">
                                            <img src="{{ $g['src'] }}" alt="{{ $g['caption'] }}" loading="{{ $i === 0 ? 'eager' : 'lazy' }}" decoding="async">
                                            <span class="g-zoom mono" aria-hidden="true">⤢ Perbesar</span>
                                        </button>
                                    </figure>
                                @endforeach
                            </div>
                        </div>
                        <div class="g-bar">
                            <p class="g-cap" data-g-cap aria-live="polite">
                                <span class="t">{{ $gallery[0]['caption'] }}</span>
                                <span class="mono">{{ $gallery[0]['place'] }}</span>
                            </p>
                            @if ($gallery->count() > 1)
                                <div class="g-nav">
                                    <button type="button" data-g-prev aria-label="Foto sebelumnya">←</button>
                                    <button type="button" data-g-next aria-label="Foto berikutnya">→</button>
                                </div>
                            @endif
                        </div>
                        @if ($gallery->count() > 1)
                            <div class="g-thumbs" role="tablist" aria-label="Pilih foto">
                                @foreach ($gallery as $i => $g)
                                    <button type="button" role="tab" data-g-go="{{ $i }}" aria-label="Foto {{ $i + 1 }}" @if($i === 0) aria-selected="true" @endif>
                                        <img src="{{ $g['src'] }}" alt="" loading="lazy" decoding="async">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                        <script type="application/json" data-g-items>{!! json_encode($gallery->values(), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
                    </div>

                    {{-- Cerita: paragraf admin dipecah jadi bab bernomor --}}
                    <ol class="chapters">
                        @foreach ($chapters as $i => $ch)
                            <li class="ch">
                                <span class="pin mono">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <div>
                                    <h3 class="mono">{{ $ch['label'] }}</h3>
                                    <div class="prose">{!! $ch['html'] !!}</div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                @if (! empty($featureItems))
                    <div class="pts story-pts">
                        @foreach ($featureItems as $feature)
                            <div>
                                <i class="{{ $feature['icon'] ?? 'fas fa-check' }}" aria-hidden="true"></i>
                                <b>{{ $feature['title'] ?? '' }}</b>
                                <span>{{ $feature['description'] ?? '' }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Preview foto (lightbox) --}}
        <dialog class="lb" data-lightbox aria-label="Preview foto">
            <button type="button" class="lb-x" data-lb-close aria-label="Tutup">×</button>
            <figure>
                <img data-lb-img alt="">
                <figcaption><span data-lb-cap></span><span class="mono" data-lb-count></span></figcaption>
            </figure>
            <button type="button" class="lb-prev" data-lb-prev aria-label="Foto sebelumnya">←</button>
            <button type="button" class="lb-next" data-lb-next aria-label="Foto berikutnya">→</button>
        </dialog>
    @endif

    {{-- ================= PRODUK (dinamis, admin → Produk) ================= --}}
    @if ($show('products') && $products->isNotEmpty())
        <section class="sec" id="produk" aria-labelledby="h-produk">
            <div class="wrap">
                <div class="sec-head">
                    <span class="mono">§ {{ $nextNo() }} — Produk Digital</span>
                    <h2 class="h-l" id="h-produk">{{ $productSection['heading'] ?? 'Aplikasi dari GeoMap' }}</h2>
                    <a class="btn btn-line" href="{{ route('guest.products') }}">{{ $productSection['cta_text'] ?? 'Semua produk' }} →</a>
                </div>
                @if (! empty($productSection['description']))
                    <p style="max-width:620px;color:var(--ink-2);margin:-36px 0 40px">{{ $productSection['description'] }}</p>
                @endif
                <div class="prod-grid">
                    @foreach ($products->take(6) as $product)
                        @include('guest.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= PROSES PEMESANAN ================= --}}
    @if ($show('order_process') && ! empty($steps))
        <section class="sec" id="pemesanan" aria-labelledby="h-pesan">
            <div class="wrap">
                <div class="sec-head">
                    <span class="mono">§ {{ $nextNo() }} — Rute Pemesanan</span>
                    <h2 class="h-l" id="h-pesan">{{ $orderProcess['heading'] ?? 'Proses Pemesanan' }}</h2>
                    <p>{{ count($steps) }} titik dari chat pertama sampai file peta di tangan Anda.</p>
                </div>
                <ol class="route">
                    @foreach ($steps as $i => $step)
                        @php
                            $stepTitle = is_array($step) ? ($step['title'] ?? '') : '';
                            $stepDesc = is_array($step) ? ($step['description'] ?? '') : $step;
                        @endphp
                        <li class="stop">
                            <div class="pin">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</div>
                            @if (filled($stepTitle))<h3>{{ $stepTitle }}</h3>@endif
                            <p>{{ $stepDesc }}</p>
                        </li>
                    @endforeach
                </ol>
                <div class="cta-row">
                    <p>{{ $orderProcess['intro_text'] ?? 'Untuk proses negosiasi dan pemesanan, jangan sungkan untuk sekedar bertanya melalui WhatsApp.' }}</p>
                    <a class="btn btn-or" href="{{ $waUrl }}" target="_blank" rel="noopener">{{ $orderProcess['cta_text'] ?? 'Hubungi Kami' }} →</a>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= TIM ================= --}}
    @if ($show('team') && ! empty($members))
        <section class="sec" id="tim" aria-labelledby="h-tim">
            <div class="wrap">
                <div class="sec-head">
                    <span class="mono">§ {{ $nextNo() }} — Tim</span>
                    <h2 class="h-l" id="h-tim">{{ $team['heading'] ?? 'Tim kami' }}</h2>
                    <p>{{ $team['description'] ?? 'Tim GeoMap.web.id terdiri dari tenaga ahli pada bidangnya:' }}</p>
                </div>
                <div class="team">
                    @foreach ($members as $key => $member)
                        @php
                            $memberImage = ! empty($member['image']) ? Storage::disk('public')->url($member['image']) : ($defaultTeamImages[$key] ?? asset('images/tim/fikri1.jpg'));
                        @endphp
                        <div class="mem">
                            <div class="ph"><img src="{{ $memberImage }}" alt="{{ $member['name'] ?? '' }}" loading="lazy"></div>
                            <div class="row"><b>{{ $member['name'] ?? '' }}</b><span class="mono">{{ $member['role'] ?? '' }}</span></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= BLOG ================= --}}
    @if ($show('blog') && $latestBlogs->isNotEmpty())
        <section class="sec" id="blog" aria-labelledby="h-blog">
            <div class="wrap">
                <div class="sec-head">
                    <span class="mono">§ {{ $nextNo() }} — Catatan Lapangan</span>
                    <h2 class="h-l" id="h-blog">{{ $blogSection['heading'] ?? 'Artikel Terbaru' }}</h2>
                    <a class="btn btn-line" href="{{ route('guest.blog') }}">Semua artikel →</a>
                </div>
                @if (! empty($blogSection['description']))
                    <p style="max-width:620px;color:var(--ink-2);margin:-36px 0 40px">{{ $blogSection['description'] }}</p>
                @endif
                <div class="blog">
                    @php $first = $latestBlogs->first(); @endphp
                    <a class="post-big" href="{{ route('guest.blog.show', ['id' => $first->id]) }}">
                        <div class="ph"><img src="{{ $first->thumb_url }}" alt="{{ $first->title }}" loading="lazy"></div>
                        <span class="meta mono">{{ $first->updated_at->locale('id')->diffForHumans() }}</span>
                        <h3>{{ $first->title }}</h3>
                    </a>
                    <div class="post-list">
                        @foreach ($latestBlogs->skip(1) as $post)
                            <a href="{{ route('guest.blog.show', ['id' => $post->id]) }}">
                                <div class="ph"><img src="{{ $post->thumb_url }}" alt="{{ $post->title }}" loading="lazy"></div>
                                <div>
                                    <span class="meta mono">{{ $post->updated_at->locale('id')->diffForHumans() }}</span>
                                    <h3>{{ $post->title }}</h3>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= FAQ ================= --}}
    @if ($show('faq') && ! empty($faqItems))
        <section class="sec" id="faq" aria-labelledby="h-faq">
            <div class="wrap faq">
                <div>
                    <span class="mono kicker">§ {{ $nextNo() }} — Tanya Jawab</span>
                    <h2 class="h-l" id="h-faq" style="margin-top:18px">{{ $faq['heading'] ?? 'Sebelum memesan' }}</h2>
                </div>
                <div>
                    @foreach ($faqItems as $i => $item)
                        <details @if($i === 0) open @endif>
                            <summary>{{ $item['question'] ?? '' }}</summary>
                            <p>{{ $item['answer'] ?? '' }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= CTA AKHIR ================= --}}
    @if ($show('final_cta'))
        <section class="sec final" aria-labelledby="h-cta">
            <svg class="contour" data-contour data-seed="3" data-stroke="#ffffff" aria-hidden="true"></svg>
            <div class="wrap">
                <h2 class="h-xl" id="h-cta">{{ $finalCta['heading'] ?? 'Punya wilayah yang perlu dipetakan?' }}</h2>
                <a class="btn btn-ink" href="{{ $waUrl }}" target="_blank" rel="noopener">{{ $finalCta['cta_text'] ?? 'Mulai konsultasi gratis' }} →</a>
            </div>
        </section>
    @endif
</x-geomap-layout>
