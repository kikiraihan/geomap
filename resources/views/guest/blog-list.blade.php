{{--
    Daftar blog — revisi 2026-12: grid kartu bergambar mengikuti tata letak katili.dev/blog
    (gambar 16:9 di atas, meta tanggal + waktu baca, judul, ringkasan 3 baris, "Baca selengkapnya"),
    dengan gaya tema "lembar peta". Tampilan sebelumnya (Peta Indeks Lembar) disimpan di
    guest/blog-list-sheet.blade.php.
    URL, nama route, title & meta description dipertahankan dari versi lama.
--}}
@php
    $blogSection = $settings['landing_blog'] ?? [];
    $sheetNo = fn ($post) => 'L-'.str_pad((string) $post->id, 3, '0', STR_PAD_LEFT);
    $date = fn ($post) => $post->updated_at->locale('id')->translatedFormat('d M Y');
    // meta_description lama kadang berisi tag/entitas HTML (mis. &nbsp;) — jadikan teks polos.
    $excerpt = fn ($post, int $limit) => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $post->meta_description), ENT_QUOTES | ENT_HTML5, 'UTF-8'))), $limit);
    $first = $blog->first();
@endphp

<x-geomap-layout :settings="$settings" :products="$products" active="blog">
    <x-slot name="metatitle">Blog — GeoMap Jasa Pembuatan Peta ArcGIS</x-slot>
    <x-slot name="metadeskripsi">Baca artikel, portofolio, dan proses pekerjaan kami di blog GeoMap.web.id — Jasa Pembuatan Peta Profesional.</x-slot>
    @if ($first)
        <x-slot name="head">
            <link rel="preload" as="image" href="{{ $first->thumb_url }}">
        </x-slot>
    @endif

    {{-- ================= HEADER ================= --}}
    <header class="page-head blog-hero">
        <svg class="contour" data-contour data-seed="9" data-stroke="#C9BEA6" aria-hidden="true"></svg>
        <div class="wrap">
            <span class="mono kicker"><i class="tick"></i>GeoMap · Catatan Lapangan · {{ $blog->total() }} artikel</span>
            <h1 class="h-xl" style="margin-top:20px">Blog</h1>
            <p>{{ $blogSection['description'] ?? 'Sharing artikel, proses pekerjaan, dan portofolio pemetaan GeoMap.' }}</p>
            @if ($blog->count() > 1)
                <label class="reg-search blog-search">
                    <span class="mono">Cari</span>
                    <input type="search" data-reg-filter placeholder="judul artikel di halaman ini…" autocomplete="off" aria-label="Cari judul artikel di halaman ini">
                </label>
            @endif
        </div>
    </header>

    @if ($blog->count() === 0)
        <section class="sec"><div class="wrap"><div class="empty">Belum ada artikel yang diterbitkan.</div></div></section>
    @else
        <section class="sec blog-sec" aria-label="Daftar artikel">
            <div class="wrap">
                <ol class="post-grid" data-register>
                    @foreach ($blog as $post)
                        <li class="post-card" data-title="{{ \Illuminate\Support\Str::lower($post->title) }}">
                            <a class="post-card-img" href="{{ route('guest.blog.show', ['id' => $post->id]) }}" tabindex="-1" aria-hidden="true">
                                <img src="{{ $post->thumb_url }}" alt="" width="720" height="405"
                                     @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif decoding="async">
                                <span class="mono no">{{ $sheetNo($post) }}</span>
                            </a>
                            <div class="post-card-body">
                                <div class="post-card-meta mono">
                                    <time datetime="{{ $post->updated_at->toDateString() }}">{{ $date($post) }}</time>
                                    <span>± {{ $post->read_minutes }} menit baca</span>
                                </div>
                                <h2 class="post-card-title"><a href="{{ route('guest.blog.show', ['id' => $post->id]) }}">{{ $post->title }}</a></h2>
                                @if ($post->meta_description)
                                    <p class="post-card-excerpt">{{ $excerpt($post, 180) }}</p>
                                @endif
                                <a class="post-card-link" href="{{ route('guest.blog.show', ['id' => $post->id]) }}" aria-label="Baca selengkapnya: {{ $post->title }}">Baca selengkapnya <i aria-hidden="true">→</i></a>
                            </div>
                        </li>
                    @endforeach
                </ol>
                <p class="reg-empty mono" data-reg-empty hidden>Tidak ada judul yang cocok di halaman ini.</p>

                @if ($blog->hasPages())
                    <div class="pager-wrap">
                        {{ $blog->links('guest.partials.pagination') }}
                    </div>
                @endif
            </div>
        </section>
    @endif
</x-geomap-layout>
