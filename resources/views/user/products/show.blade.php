@extends('layouts.app')
@section('title', $product->name)
@section('meta_description', $product->short_description)
@section('content')

@php
    // Cek apakah produk sudah pernah dibeli oleh user
    $alreadyBought = false;
    $boughtOrder   = null;
    if (auth()->check()) {
        $boughtOrder = \App\Models\Order::where('user_id', auth()->id())
            ->whereIn('status', ['paid','completed','processing'])
            ->whereHas('items', fn($q) => $q->where('product_id', $product->id))
            ->latest()->first();
        $alreadyBought = (bool) $boughtOrder;
    }
    $icons = ['ebook'=>'📚','source_code'=>'💻','game_account'=>'🎮','voucher'=>'🎟️','other'=>'📦'];
    $typeLabel = ['ebook'=>'Ebook','source_code'=>'Source Code','game_account'=>'Akun Game','voucher'=>'Voucher','other'=>'Digital'];

    // Dummy reviews jika belum ada
    $reviews = $product->reviews;
    if ($reviews->count() === 0) {
        $dummyReviews = collect([
            (object)['reviewer_name'=>'Budi Santoso','rating'=>5,'comment'=>'Produk berkualitas tinggi, sesuai deskripsi! Pengiriman cepat dan file langsung terkirim ke email. Sangat puas!','created_at'=>now()->subDays(3)],
            (object)['reviewer_name'=>'Siti Rahayu','rating'=>5,'comment'=>'Isi kontennya sangat lengkap dan mudah dipahami. Worth banget harganya. Recommended!','created_at'=>now()->subDays(7)],
            (object)['reviewer_name'=>'Ahmad Fauzi','rating'=>4,'comment'=>'Bagus, file lengkap dan bisa langsung dipraktekkan. Pengiriman via email cepat sekali.','created_at'=>now()->subDays(12)],
        ]);
    } else {
        $dummyReviews = $reviews;
    }
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Breadcrumb --}}
    <nav style="display:flex;align-items:center;gap:.5rem;font-size:.85rem;color:#9ca3af;margin-bottom:1.75rem;">
        <a href="{{ route('home') }}" style="color:#6b7280;text-decoration:none;" onmouseover="this.style.color='#16a34a'" onmouseout="this.style.color='#6b7280'">Beranda</a>
        <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('products.index') }}" style="color:#6b7280;text-decoration:none;" onmouseover="this.style.color='#16a34a'" onmouseout="this.style.color='#6b7280'">Produk</a>
        <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span style="color:#374151;font-weight:600;max-width:16rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        {{-- Product Image --}}
        <div>
            <div style="background:#f8fafc;border-radius:1.5rem;overflow:hidden;aspect-ratio:1;display:flex;align-items:center;justify-content:center;border:1.5px solid #f1f5f9;">
                @if($product->thumbnail)
                <img src="{{ Storage::url($product->thumbnail) }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover;">
                @else
                <div style="text-align:center;">
                    <span style="font-size:6rem;">{{ $icons[$product->type] ?? '📦' }}</span>
                    <p style="color:#9ca3af;font-size:.875rem;margin-top:.75rem;">{{ $typeLabel[$product->type] ?? 'Produk Digital' }}</p>
                </div>
                @endif
            </div>

            {{-- Already Bought: Download Section --}}
            @if($alreadyBought && $product->files->count() > 0)
            <div style="margin-top:1.25rem;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:2px solid #86efac;border-radius:1rem;padding:1.25rem;">
                <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:1rem;">
                    <div style="width:2rem;height:2rem;background:#16a34a;border-radius:.5rem;display:flex;align-items:center;justify-content:center;">
                        <svg style="width:1.125rem;height:1.125rem;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p style="font-size:.9rem;font-weight:700;color:#166534;">Anda sudah memiliki produk ini!</p>
                </div>
                <div style="display:flex;flex-direction:column;gap:.5rem;">
                    @foreach($product->files as $file)
                    <a href="{{ Storage::url($file->file_path) }}" download="{{ $file->file_name }}"
                        class="btn-primary" style="width:100%;justify-content:center;background:#16a34a;font-size:.875rem;padding:.625rem 1rem;">
                        <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Unduh: {{ $file->label ?? $file->file_name }}
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Product Info --}}
        <div style="display:flex;flex-direction:column;gap:1.125rem;">
            <div style="display:flex;flex-wrap:wrap;gap:.5rem;">
                <span style="font-size:.75rem;font-weight:700;background:#f0fdf4;color:#166534;padding:.25rem .75rem;border-radius:999px;">{{ $product->category->name ?? '-' }}</span>
                <span style="font-size:.75rem;font-weight:700;background:#f3f4f6;color:#374151;padding:.25rem .75rem;border-radius:999px;">{{ $typeLabel[$product->type] ?? 'Digital' }}</span>
                @if($product->is_featured)
                <span class="badge-yellow">⭐ Unggulan</span>
                @endif
            </div>

            <h1 style="font-size:1.625rem;font-weight:800;color:#111827;line-height:1.3;">{{ $product->name }}</h1>

            @if($product->rating_count > 0)
            <div style="display:flex;align-items:center;gap:.625rem;">
                <div style="display:flex;gap:2px;">
                    @for($i=1;$i<=5;$i++)
                    <svg style="width:1.125rem;height:1.125rem;color:{{ $i<=$product->rating_avg ? '#f59e0b' : '#e5e7eb' }};" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <span style="font-size:.875rem;font-weight:700;color:#374151;">{{ number_format($product->rating_avg,1) }}</span>
                <span style="font-size:.875rem;color:#9ca3af;">({{ $product->rating_count }} ulasan)</span>
                <span style="font-size:.875rem;color:#9ca3af;">• {{ $product->sold_count }} terjual</span>
            </div>
            @else
            <p style="font-size:.875rem;color:#9ca3af;">{{ $product->sold_count }} terjual</p>
            @endif

            @if($product->short_description)
            <p style="color:#6b7280;font-size:.9rem;line-height:1.7;background:#f8fafc;border-radius:.75rem;padding:.875rem 1rem;border-left:3px solid #16a34a;">{{ $product->short_description }}</p>
            @endif

            {{-- Price --}}
            <div style="background:linear-gradient(135deg,#f0fdf4,#f8fafc);border-radius:1rem;padding:1.25rem;border:1.5px solid #dcfce7;">
                @if($product->price_sale)
                <div style="display:flex;align-items:baseline;gap:.75rem;flex-wrap:wrap;">
                    <span style="font-size:2rem;font-weight:900;color:#16a34a;">Rp {{ number_format($product->price_sale, 0, ',', '.') }}</span>
                    <span style="font-size:1.125rem;color:#9ca3af;text-decoration:line-through;">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @php $disc = round((($product->price - $product->price_sale) / $product->price) * 100); @endphp
                    <span style="background:#ef4444;color:#fff;font-size:.75rem;font-weight:800;padding:.2rem .6rem;border-radius:.4rem;">Hemat {{ $disc }}%</span>
                </div>
                @else
                <span style="font-size:2rem;font-weight:900;color:#16a34a;">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @endif
                <p style="font-size:.78rem;color:#6b7280;margin-top:.5rem;">💡 Produk digital dikirim ke email setelah pembayaran dikonfirmasi</p>
            </div>

            {{-- File count --}}
            <div style="display:flex;gap:1rem;font-size:.85rem;color:#6b7280;flex-wrap:wrap;">
                <span style="display:flex;align-items:center;gap:.375rem;">
                    <svg style="width:1rem;height:1rem;color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ $product->files->count() }} file digital
                </span>
                <span style="display:flex;align-items:center;gap:.375rem;">
                    <svg style="width:1rem;height:1rem;color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ $product->sold_count }} terjual
                </span>
            </div>

            {{-- Actions --}}
            @if($alreadyBought)
            <div style="background:#f0fdf4;border:2px solid #86efac;border-radius:1rem;padding:1rem;text-align:center;">
                <p style="color:#166534;font-weight:700;font-size:.9rem;">✅ Anda sudah memiliki produk ini. Cek file unduhan di atas.</p>
                <a href="{{ route('user.orders.show', $boughtOrder->id) }}" class="btn-outline" style="margin-top:.75rem;font-size:.8rem;padding:.5rem 1rem;">Lihat Pesanan</a>
            </div>
            @else
            <div style="display:flex;gap:.75rem;">
                <button onclick="addToCart({{ $product->id }}, this)" class="btn-outline" style="flex:1;justify-content:center;padding:.75rem 1rem;">
                    <svg style="width:1.125rem;height:1.125rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Keranjang
                </button>
                <a href="{{ route('checkout.index') }}" class="btn-primary" style="flex:1;justify-content:center;padding:.75rem 1rem;"
                    onclick="localStorage.setItem('direct_buy_{{ $product->id }}', '1')">
                    <svg style="width:1.125rem;height:1.125rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Beli Sekarang
                </a>
            </div>
            @endif
        </div>
    </div>

    {{-- Description & Reviews --}}
    <div class="mt-12 grid grid-cols-1 lg:grid-cols-3 gap-8" x-data="{ tab: 'desc' }">
        <div class="lg:col-span-2">
            <div style="display:flex;border-bottom:2px solid #f1f5f9;margin-bottom:1.5rem;gap:.25rem;">
                <button @click="tab='desc'" :style="tab==='desc' ? 'border-bottom:2px solid #16a34a;color:#16a34a;margin-bottom:-2px;' : 'color:#9ca3af;'"
                    style="padding:.75rem 1.25rem;font-size:.9rem;font-weight:700;background:none;border:none;cursor:pointer;transition:color .2s;">
                    📄 Deskripsi
                </button>
                <button @click="tab='reviews'" :style="tab==='reviews' ? 'border-bottom:2px solid #16a34a;color:#16a34a;margin-bottom:-2px;' : 'color:#9ca3af;'"
                    style="padding:.75rem 1.25rem;font-size:.9rem;font-weight:700;background:none;border:none;cursor:pointer;transition:color .2s;">
                    ⭐ Ulasan ({{ $dummyReviews->count() }})
                </button>
            </div>

            {{-- Description Tab --}}
            <div x-show="tab==='desc'">
                @if($product->description)
                <div class="prose" style="max-width:none;">{!! $product->description !!}</div>
                @else
                <div style="color:#6b7280;font-size:.9rem;line-height:1.8;">
                    <h3 style="font-size:1.125rem;font-weight:700;color:#111827;margin-bottom:.75rem;">Tentang Produk Ini</h3>
                    <p>{{ $product->short_description ?? 'Produk digital berkualitas tinggi dengan konten lengkap dan terstruktur.' }}</p>
                    <h3 style="font-size:1.125rem;font-weight:700;color:#111827;margin-top:1.5rem;margin-bottom:.75rem;">Yang Anda Dapatkan</h3>
                    <ul style="list-style:disc;padding-left:1.5rem;display:flex;flex-direction:column;gap:.4rem;">
                        <li>File digital dalam format berkualitas tinggi</li>
                        <li>Konten lengkap dan mudah dipahami</li>
                        <li>Update gratis untuk versi terbaru</li>
                        <li>Dukungan via email/WhatsApp</li>
                        <li>Pengiriman otomatis setelah pembayaran dikonfirmasi</li>
                    </ul>
                </div>
                @endif
            </div>

            {{-- Reviews Tab --}}
            <div x-show="tab==='reviews'">
                @if($dummyReviews->count() > 0)
                {{-- Rating Summary --}}
                <div style="background:#f8fafc;border-radius:1rem;padding:1.25rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:2rem;flex-wrap:wrap;">
                    <div style="text-align:center;">
                        <div style="font-size:3rem;font-weight:900;color:#111827;line-height:1;">{{ number_format($product->rating_avg ?: 5,1) }}</div>
                        <div style="display:flex;gap:2px;justify-content:center;margin:.25rem 0;">
                            @for($i=1;$i<=5;$i++)
                            <svg style="width:1rem;height:1rem;color:#f59e0b;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <div style="font-size:.78rem;color:#9ca3af;">{{ $dummyReviews->count() }} ulasan</div>
                    </div>
                    <div style="flex:1;min-width:10rem;">
                        @foreach([5,4,3,2,1] as $star)
                        @php $cnt = $dummyReviews->where('rating',$star)->count(); $pct = $dummyReviews->count() ? ($cnt/$dummyReviews->count()*100) : 0; @endphp
                        <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:.3rem;">
                            <span style="font-size:.75rem;color:#6b7280;width:1rem;text-align:right;">{{ $star }}</span>
                            <svg style="width:.875rem;height:.875rem;color:#f59e0b;flex-shrink:0;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <div style="flex:1;background:#e5e7eb;border-radius:999px;height:.4rem;overflow:hidden;">
                                <div style="height:100%;background:#f59e0b;border-radius:999px;width:{{ $pct }}%;transition:width .5s;"></div>
                            </div>
                            <span style="font-size:.75rem;color:#9ca3af;width:1.5rem;">{{ $cnt }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:1rem;">
                    @foreach($dummyReviews as $review)
                    <div style="background:#fff;border-radius:1rem;padding:1.25rem;border:1.5px solid #f1f5f9;box-shadow:0 1px 4px rgba(0,0,0,.04);">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.75rem;flex-wrap:wrap;gap:.5rem;">
                            <div style="display:flex;align-items:center;gap:.75rem;">
                                <div style="width:2.25rem;height:2.25rem;background:linear-gradient(135deg,#4ade80,#16a34a);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:.875rem;flex-shrink:0;">
                                    {{ substr($review->reviewer_name,0,1) }}
                                </div>
                                <div>
                                    <p style="font-size:.875rem;font-weight:700;color:#111827;">{{ $review->reviewer_name }}</p>
                                    <p style="font-size:.75rem;color:#9ca3af;">{{ is_object($review->created_at) ? $review->created_at->format('d M Y') : $review->created_at }}</p>
                                </div>
                            </div>
                            <div style="display:flex;gap:2px;">
                                @for($i=1;$i<=5;$i++)
                                <svg style="width:.875rem;height:.875rem;color:{{ $i<=$review->rating ? '#f59e0b' : '#e5e7eb' }};" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                        </div>
                        <p style="font-size:.875rem;color:#4b5563;line-height:1.7;">{{ $review->comment }}</p>
                    </div>
                    @endforeach
                </div>
                @else
                <div style="text-align:center;padding:3rem 1rem;color:#9ca3af;">
                    <span style="font-size:3rem;display:block;margin-bottom:.75rem;">💬</span>
                    <p>Belum ada ulasan untuk produk ini.</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Related Products --}}
        <div>
            <h3 style="font-size:1.0625rem;font-weight:800;color:#111827;margin-bottom:1rem;">Produk Terkait</h3>
            <div style="display:flex;flex-direction:column;gap:.75rem;">
                @forelse($related as $rel)
                <a href="{{ route('products.show', $rel->slug) }}" style="display:flex;gap:.875rem;padding:.875rem;background:#fff;border-radius:.875rem;border:1.5px solid #f1f5f9;text-decoration:none;transition:border-color .2s;"
                    onmouseover="this.style.borderColor='#86efac'" onmouseout="this.style.borderColor='#f1f5f9'">
                    <div style="width:3.25rem;height:3.25rem;background:#f8fafc;border-radius:.625rem;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                        @if($rel->thumbnail)
                        <img src="{{ Storage::url($rel->thumbnail) }}" alt="{{ $rel->name }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                        <span style="font-size:1.5rem;">{{ $icons[$rel->type] ?? '📦' }}</span>
                        @endif
                    </div>
                    <div style="flex:1;min-width:0;">
                        <p style="font-size:.8rem;font-weight:700;color:#111827;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;">{{ $rel->name }}</p>
                        <p style="font-size:.85rem;font-weight:800;color:#16a34a;margin-top:.25rem;">Rp {{ number_format($rel->price_sale ?? $rel->price, 0, ',', '.') }}</p>
                    </div>
                </a>
                @empty
                <p style="font-size:.85rem;color:#9ca3af;">Belum ada produk terkait.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
function addToCart(productId, btn) {
    @if($alreadyBought)
    Swal.fire({ icon:'info', title:'Sudah Dimiliki', text:'Anda sudah membeli produk ini. Unduh di halaman pesanan.', confirmButtonColor:'#16a34a' });
    return;
    @endif
    const original = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<svg style="width:1.125rem;height:1.125rem;" class="animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Memproses...';
    fetch('/cart/add', {
        method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrfToken,'Accept':'application/json'},
        body:JSON.stringify({ product_id: productId, quantity: 1 })
    }).then(r=>r.json()).then(data => {
        if (data.success) {
            Swal.fire({ toast:true, position:'top-end', icon:'success', title:data.message, showConfirmButton:false, timer:2000 });
            const c = document.getElementById('cart-count');
            if (c && data.cart_count !== undefined) c.textContent = data.cart_count;
        } else {
            Swal.fire({ toast:true, position:'top-end', icon:'error', title:data.message, showConfirmButton:false, timer:2000 });
        }
    }).finally(()=>{ btn.innerHTML=original; btn.disabled=false; });
}
</script>
<style>
.animate-spin { animation: spin 1s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
</style>
@endpush
