{{-- Kartu produk untuk section "Produk" di landing page. $product = App\Models\Product --}}
@php
    $big = $product->is_featured;
    // Produk yang belum bisa dibuka (status "segera" / tanpa URL) diarahkan ke WhatsApp.
    $href = $product->is_openable
        ? $product->url
        : \App\Support\SiteContact::whatsappUrl('Halo, saya tertarik dengan '.$product->name.'. Kabari saya kalau sudah rilis.');
@endphp
<a class="card {{ $big ? 'big' : '' }}" href="{{ $href }}" target="_blank" rel="noopener">
    <div class="top">
        <div class="mg">
            @if ($product->logo_url)
                <img src="{{ $product->logo_url }}" alt="">
            @else
                {{ $product->monogram_text }}
            @endif
        </div>
        <span class="st {{ $product->status }}">{{ $product->status_label }}</span>
    </div>
    <div class="body {{ $big && ! empty($product->features) ? 'split' : '' }}">
        <div>
            @if ($product->category)<div class="cat mono">{{ $product->category }}</div>@endif
            <h3>{{ $product->name }}</h3>
            @if ($product->tagline)<p>{{ $product->tagline }}</p>@endif
            @if ($big && $product->description)<p>{{ $product->description }}</p>@endif
        </div>
        @if ($big && ! empty($product->features))
            <ul class="feat">
                @foreach ($product->features as $feature)
                    <li>{{ $feature }}</li>
                @endforeach
            </ul>
        @endif
    </div>
    <div class="go">
        <span>{{ $product->cta_text ?: ($product->is_openable ? 'Buka aplikasi' : 'Kabari saya saat rilis') }}</span>
        <span aria-hidden="true">{{ $product->is_openable ? '↗' : '→' }}</span>
    </div>
</a>
