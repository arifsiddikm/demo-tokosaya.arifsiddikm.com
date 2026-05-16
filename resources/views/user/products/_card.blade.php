<div class="card group overflow-hidden flex flex-col">
    <a href="{{ route('products.show', $product->slug) }}" class="block overflow-hidden aspect-[4/3] bg-gray-100 relative">
        @if($product->thumbnail)
        <img src="{{ $product->thumbnail }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
        @php
        // SVG icons per type — lucide-style, no emoji
        $typeIcons = [
            'ebook' => '<svg style="width:3rem;height:3rem;color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>',
            'source_code' => '<svg style="width:3rem;height:3rem;color:#7c3aed;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>',
            'game_account' => '<svg style="width:3rem;height:3rem;color:#dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>',
            'voucher' => '<svg style="width:3rem;height:3rem;color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>',
            'other' => '<svg style="width:3rem;height:3rem;color:#0ea5e9;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>',
        ];
        $typeBg = ['ebook'=>'#f0fdf4','source_code'=>'#f5f3ff','game_account'=>'#fff1f2','voucher'=>'#fffbeb','other'=>'#f0f9ff'];
        $icon = $typeIcons[$product->type] ?? $typeIcons['other'];
        $bg   = $typeBg[$product->type] ?? '#f8fafc';
        @endphp
        <div class="w-full h-full flex flex-col items-center justify-center gap-3" style="background:{{ $bg }};">
            {!! $icon !!}
            <span style="font-size:.7rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.08em;">
                {{ ['ebook'=>'Ebook','source_code'=>'Source Code','game_account'=>'Akun Game','voucher'=>'Voucher','other'=>'Digital'][$product->type] ?? 'Digital' }}
            </span>
        </div>
        @endif

        @if($product->is_featured)
        <span class="absolute top-2 left-2 flex items-center gap-1 text-xs font-bold px-2.5 py-1 rounded-lg" style="background:#fbbf24;color:#78350f;">
            <svg style="width:.75rem;height:.75rem;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            Unggulan
        </span>
        @endif
        @if($product->price_sale)
        @php $disc = round((($product->price - $product->price_sale) / $product->price) * 100); @endphp
        <span class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-lg">-{{ $disc }}%</span>
        @endif
    </a>

    <div class="p-4 flex flex-col flex-1">
        <div class="flex items-center gap-2 mb-2">
            <span class="text-xs bg-primary-50 text-primary-700 font-semibold px-2 py-0.5 rounded-lg">{{ $product->category->name ?? '-' }}</span>
            @if($product->rating_count > 0)
            <span class="flex items-center gap-0.5 text-xs text-gray-500">
                <svg class="w-3.5 h-3.5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                {{ number_format($product->rating_avg, 1) }}
            </span>
            @endif
        </div>
        <h3 class="font-semibold text-gray-800 text-sm leading-snug mb-2 flex-1">
            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-primary-600 transition-colors">{{ $product->name }}</a>
        </h3>
        <div class="flex items-center justify-between mt-3">
            <div>
                @if($product->price_sale)
                <span class="text-base font-bold text-primary-600">Rp {{ number_format($product->price_sale, 0, ',', '.') }}</span>
                <span class="text-xs text-gray-400 line-through ml-1">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @else
                <span class="text-base font-bold text-primary-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @endif
            </div>
            <button onclick="addToCart({{ $product->id }}, this)"
                class="bg-primary-600 hover:bg-primary-700 text-white p-2 rounded-xl transition-all hover:scale-105 shadow-sm"
                title="Tambah ke Keranjang">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </button>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
function addToCart(productId, btn) {
    const original = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>';
    fetch('/cart/add', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: JSON.stringify({ product_id: productId, quantity: 1 })
    })
    .then(r => r.json()).then(data => {
        if (data.success) {
            Swal.fire({ toast:true, position:'top-end', icon:'success', title:data.message, showConfirmButton:false, timer:2000 });
            const counter = document.getElementById('cart-count');
            if (counter && data.cart_count !== undefined) counter.textContent = data.cart_count;
        } else {
            Swal.fire({ toast:true, position:'top-end', icon:'error', title:data.message, showConfirmButton:false, timer:2000 });
        }
    }).catch(() => {
        Swal.fire({ toast:true, position:'top-end', icon:'error', title:'Gagal menambahkan ke keranjang', showConfirmButton:false, timer:2000 });
    }).finally(() => {
        btn.innerHTML = original;
        btn.disabled = false;
    });
}
</script>
@endpush
@endonce
