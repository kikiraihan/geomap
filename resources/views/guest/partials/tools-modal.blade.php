{{-- Modal "Tools segera hadir" — dibuka oleh tombol [data-open-tools]. Isi dari admin → Landing Page → Tools. --}}
@php
    $toolItems = $tools['items'] ?? ['Konversi koordinat DMS ⇄ desimal', 'Konversi KML ⇄ SHP ⇄ GeoJSON', 'Kalkulator skala peta'];
    $toolCtaMessage = $tools['cta_message'] ?? 'Halo, kabari saya kalau Tools GeoMap sudah rilis';
@endphp
<div class="modal" id="gm-tools-modal" role="dialog" aria-modal="true" aria-labelledby="gm-tools-title">
    <div class="box2">
        <svg class="contour" data-contour data-seed="11" data-stroke="#C9BEA6" aria-hidden="true"></svg>
        <button type="button" class="x" aria-label="Tutup">×</button>
        <div class="in">
            <span class="stamp">{{ $tools['stamp'] ?? 'SEDANG DISURVEI' }}</span>
            <h2 id="gm-tools-title">{{ $tools['title'] ?? 'Tools GeoMap segera hadir' }}</h2>
            <p>{{ $tools['description'] ?? 'Kami sedang menyiapkan alat bantu GIS gratis yang bisa dipakai langsung di browser.' }}</p>
            @if (! empty($toolItems))
                <ul>
                    @foreach ($toolItems as $item)
                        <li>{{ is_array($item) ? ($item['name'] ?? '') : $item }}<span class="mono">segera</span></li>
                    @endforeach
                </ul>
            @endif
            <a class="btn btn-ink" href="{{ \App\Support\SiteContact::whatsappUrl($toolCtaMessage) }}" target="_blank" rel="noopener">{{ $tools['cta_text'] ?? 'Kabari saya lewat WhatsApp' }} →</a>
        </div>
    </div>
</div>
