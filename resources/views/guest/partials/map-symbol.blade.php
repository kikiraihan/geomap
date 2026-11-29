{{-- Simbol legenda kartografi untuk daftar "Jenis Peta" — dipilih berurutan menurut indeks ($i). --}}
@php
    $symbols = [
        '<rect x="2" y="3" width="30" height="16" fill="none" stroke="#17191B" stroke-dasharray="4 2 1 2"/>',
        '<path d="M2 16 Q10 4 18 12 T32 6" fill="none" stroke="#2F6B85" stroke-width="2.5"/>',
        '<rect x="2" y="3" width="30" height="16" fill="#E5601A"/>',
        '<circle cx="17" cy="11" r="5" fill="#E5601A" stroke="#17191B"/>',
        '<rect x="2" y="3" width="30" height="16" fill="#3E5A3C"/><rect x="2" y="3" width="15" height="8" fill="#6f8a5a"/>',
        '<path d="M2 18 Q17 -2 32 18 M7 18 Q17 6 27 18" fill="none" stroke="#B9460B"/>',
        '<path d="M2 18 L12 6 L18 12 L24 4 L32 18Z" fill="#cdbb95" stroke="#17191B"/>',
        '<path d="M2 18 L32 4 L32 18Z" fill="#d98a4e"/>',
        '<rect x="2" y="3" width="30" height="16" fill="#d6e4ea"/><path d="M4 19 L12 3 M12 19 L20 3 M20 19 L28 3" stroke="#2F6B85"/>',
        '<rect x="2" y="3" width="30" height="16" fill="#a5794f"/><circle cx="9" cy="9" r="1.5" fill="#F2EEE4"/><circle cx="22" cy="14" r="1.5" fill="#F2EEE4"/>',
        '<rect x="2" y="3" width="30" height="16" fill="#c4704f"/><path d="M2 12 L32 7" stroke="#17191B"/>',
        '<rect x="2" y="3" width="10" height="16" fill="#e7c15a"/><rect x="12" y="3" width="10" height="16" fill="#3E5A3C"/><rect x="22" y="3" width="10" height="16" fill="#d8735a"/>',
        '<rect x="2" y="3" width="30" height="16" fill="#6f8a5a"/><path d="M6 15 l3 -6 l3 6z M18 15 l3 -6 l3 6z" fill="#3E5A3C"/>',
        '<path d="M4 4 Q17 22 30 4" fill="#bcd3dd" stroke="#2F6B85" stroke-width="1.5"/>',
        '<rect x="2" y="3" width="8" height="16" fill="#f3d2bf"/><rect x="12" y="3" width="8" height="16" fill="#E5601A"/><rect x="22" y="3" width="10" height="16" fill="#8a2f06"/>',
        '<path d="M8 6 l3 6 h-6z M22 9 l3 6 h-6z" fill="#17191B"/><rect x="14" y="4" width="5" height="5" fill="#E5601A"/>',
        '<rect x="2" y="3" width="30" height="16" fill="none" stroke="#E5601A" stroke-width="2"/><rect x="8" y="7" width="12" height="8" fill="#E5601A" opacity=".35"/>',
        '<rect x="2" y="3" width="30" height="16" fill="#9aa48d"/><path d="M2 3 L32 19 M32 3 L2 19" stroke="#F2EEE4"/>',
        '<circle cx="17" cy="11" r="7" fill="none" stroke="#17191B" stroke-dasharray="2 2"/><circle cx="17" cy="11" r="2" fill="#17191B"/>',
    ];
@endphp
<svg class="sym" viewBox="0 0 34 22" aria-hidden="true">{!! $symbols[$i % count($symbols)] !!}</svg>
