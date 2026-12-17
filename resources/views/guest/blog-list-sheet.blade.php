{{--
    LEGACY (sebelum revisi 2026-12) — disimpan sebagai referensi, tidak dipakai route mana pun.
    Versi aktif: guest/blog-list.blade.php (grid kartu bergambar ala katili.dev/blog).

    Daftar blog — tema "lembar peta" (revamp 2026-12), konsep "Peta Indeks Lembar":
    setiap artikel = satu lembar peta bernomor. Grid indeks di header terhubung ke
    register artikel di bawahnya (hover/klik), gambar muncul mengikuti kursor.
    URL, nama route, title & meta description dipertahankan dari versi lama.
--}}
@php
    $blogSection = $settings['landing_blog'] ?? [];
    $isFirstPage = $blog->onFirstPage();
    $featured = $isFirstPage ? $blog->first() : null;
    $rows = $isFirstPage ? $blog->slice(1) : $blog;
    $sheetNo = fn ($post) => 'L-'.str_pad((string) $post->id, 3, '0', STR_PAD_LEFT);
    $date = fn ($post) => $post->updated_at->locale('id')->translatedFormat('d M Y');
    // meta_description lama kadang berisi tag/entitas HTML (mis. &nbsp;) — jadikan teks polos.
    $excerpt = fn ($post, int $limit) => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $post->meta_description), ENT_QUOTES | ENT_HTML5, 'UTF-8'))), $limit);
@endphp

<x-geomap-layout :settings="$settings" :products="$products" active="blog">
    <x-slot name="metatitle">Blog — GeoMap Jasa Pembuatan Peta ArcGIS</x-slot>
    <x-slot name="metadeskripsi">Baca artikel, portofolio, dan proses pekerjaan kami di blog GeoMap.web.id — Jasa Pembuatan Peta Profesional.</x-slot>
    @if ($featured)
        <x-slot name="head">
            <link rel="preload" as="image" href="{{ $featured->thumb_url }}">
        </x-slot>
    @endif

    {{-- ================= HEADER + PETA INDEKS ================= --}}
    <header class="page-head blog-head">
        <svg class="contour" data-contour data-seed="9" data-stroke="#C9BEA6" aria-hidden="true"></svg>
        <div class="wrap blog-head-grid">
            <div>
                <span class="mono kicker"><i class="tick"></i>Catatan Lapangan · {{ $blog->total() }} artikel</span>
                <h1 class="h-xl" style="margin-top:24px">Blog</h1>
                <p>{{ $blogSection['description'] ?? 'Sharing artikel, proses pekerjaan, dan portofolio pemetaan GeoMap.' }}</p>
            </div>
            @if ($blog->count() > 0)
                <nav class="sheet-index" aria-label="Peta indeks artikel di halaman ini">
                    <div class="t mono"><span>Peta indeks lembar</span><span>Hal. {{ $blog->currentPage() }}/{{ $blog->lastPage() }}</span></div>
                    <ol class="cells">
                        @foreach ($blog as $post)
                            <li><a href="#lembar-{{ $post->id }}" data-sheet="{{ $post->id }}" title="{{ $post->title }}">{{ str_pad((string) (($blog->firstItem() ?? 1) + $loop->index), 2, '0', STR_PAD_LEFT) }}</a></li>
                        @endforeach
                    </ol>
                    <div class="b mono"><span>□ lembar</span><span>■ dipilih</span></div>
                </nav>
            @endif
        </div>
    </header>

    @if ($blog->count() === 0)
        <section class="sec"><div class="wrap"><div class="empty">Belum ada artikel yang diterbitkan.</div></div></section>
    @else

        {{-- ================= ARTIKEL TERBARU (halaman 1 saja) ================= --}}
        @if ($featured)
            <section class="sec feat-sec" aria-labelledby="h-terbaru">
                <div class="wrap">
                    <a class="feat" href="{{ route('guest.blog.show', ['id' => $featured->id]) }}" id="lembar-{{ $featured->id }}" data-row="{{ $featured->id }}">
                        <div class="feat-sheet">
                            <div class="ticks mono" aria-hidden="true"><span>{{ $sheetNo($featured) }}</span><span>Terbaru</span><span>{{ $date($featured) }}</span></div>
                            <div class="clip">
                                <img src="{{ $featured->thumb_url }}" alt="{{ $featured->title }}" width="720" height="450" fetchpriority="high" decoding="async">
                            </div>
                        </div>
                        <div class="feat-body">
                            <span class="mono kicker">Lembar {{ $sheetNo($featured) }} — artikel terbaru</span>
                            <h2 class="h-l" id="h-terbaru">{{ $featured->title }}</h2>
                            @if ($featured->meta_description)
                                <p>{{ $excerpt($featured, 200) }}</p>
                            @endif
                            <div class="feat-meta mono">
                                <span>Diperbarui {{ $date($featured) }}</span>
                                <span>± {{ $featured->read_minutes }} menit baca</span>
                            </div>
                            <span class="btn btn-or">Baca artikel →</span>
                        </div>
                    </a>
                </div>
            </section>
        @endif

        {{-- ================= REGISTER ARTIKEL ================= --}}
        @if ($rows->isNotEmpty())
            <section class="sec reg-sec" aria-labelledby="h-register">
                <div class="wrap">
                    <div class="reg-top">
                        <h2 class="mono kicker" id="h-register">Register lembar · {{ $rows->count() }} artikel di halaman ini</h2>
                        <label class="reg-search">
                            <span class="mono">Cari</span>
                            <input type="search" data-reg-filter placeholder="judul artikel…" autocomplete="off" aria-label="Cari judul artikel di halaman ini">
                        </label>
                    </div>
                    <div class="reg-head mono" aria-hidden="true">
                        <span>No. lembar</span><span>Judul</span><span>Diperbarui</span><span>Baca</span>
                    </div>
                    <ol class="register" data-register>
                        @foreach ($rows as $post)
                            <li id="lembar-{{ $post->id }}" data-row="{{ $post->id }}" data-title="{{ \Illuminate\Support\Str::lower($post->title) }}">
                                <a href="{{ route('guest.blog.show', ['id' => $post->id]) }}" data-preview="{{ $post->thumb_url }}">
                                    <span class="no mono">{{ $sheetNo($post) }}</span>
                                    <span class="thumb"><img src="{{ $post->thumb_url }}" alt="" width="160" height="100" loading="lazy" decoding="async"></span>
                                    <span class="ttl">
                                        <span class="h">{{ $post->title }}</span>
                                        @if ($post->meta_description)
                                            <span class="ex">{{ $excerpt($post, 140) }}</span>
                                        @endif
                                    </span>
                                    <span class="dt mono">{{ $date($post) }}</span>
                                    <span class="rd mono">{{ $post->read_minutes }} mnt <i aria-hidden="true">→</i></span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                    <p class="reg-empty mono" data-reg-empty hidden>Tidak ada judul yang cocok di halaman ini.</p>
                </div>
            </section>
        @endif

        @if ($blog->hasPages())
            <div class="wrap pager-wrap">
                {{ $blog->links('guest.partials.pagination') }}
            </div>
        @endif
    @endif

    {{-- Pratinjau gambar yang mengikuti kursor (desktop) --}}
    <div class="reg-preview" data-reg-preview aria-hidden="true"><img alt=""></div>
</x-geomap-layout>
