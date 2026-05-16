@extends('layouts.app')
@section('title', 'TokoSaya - Toko Produk Digital Terpercaya')
@section('meta_description', 'Beli ebook, source code, akun game, voucher dan produk digital lainnya dengan mudah dan aman di TokoSaya.')
@section('content')

{{-- HERO --}}
<section class="relative bg-gradient-to-br from-gray-950 via-slate-900 to-gray-900 overflow-hidden" style="min-height:90vh;display:flex;align-items:center;">
    <div style="position:absolute;inset:0;pointer-events:none;">
        <div style="position:absolute;top:5rem;left:5%;width:22rem;height:22rem;background:radial-gradient(circle,rgba(34,197,94,.18),transparent 70%);border-radius:50%;"></div>
        <div style="position:absolute;bottom:3rem;right:5%;width:28rem;height:28rem;background:radial-gradient(circle,rgba(52,211,153,.12),transparent 70%);border-radius:50%;"></div>
        <div style="position:absolute;inset:0;background-image:url(\"data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='1' cy='1' r='1' fill='%23ffffff' fill-opacity='0.04'/%3E%3C/svg%3E\");"></div>
    </div>
    <div style="position:relative;width:100%;max-width:80rem;margin:0 auto;padding:6rem 1.5rem;text-align:center;">
        <div style="display:inline-flex;align-items:center;gap:.5rem;background:rgba(22,163,74,.15);border:1px solid rgba(22,163,74,.3);color:#86efac;font-size:.8rem;font-weight:600;padding:.45rem 1rem;border-radius:999px;margin-bottom:2rem;letter-spacing:.04em;">
            <span style="width:.5rem;height:.5rem;background:#4ade80;border-radius:50%;animation:pulse 2s infinite;"></span>
            Toko Produk Digital #1 Terpercaya
        </div>
        <h1 style="font-size:clamp(2.5rem,7vw,5rem);font-weight:900;color:#fff;line-height:1.1;margin-bottom:1.5rem;letter-spacing:-.02em;">
            Produk Digital<br>
            <span style="background:linear-gradient(135deg,#4ade80,#22d3ee);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Terbaik & Terlengkap</span>
        </h1>
        <p style="color:#94a3b8;font-size:1.125rem;max-width:36rem;margin:0 auto 2.5rem;line-height:1.75;">
            Temukan ribuan produk digital berkualitas — ebook, source code, akun game, voucher dan masih banyak lagi. Produk langsung terkirim ke email Anda!
        </p>
        <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:1rem;">
            <a href="{{ route('products.index') }}" class="btn-primary" style="font-size:1rem;padding:.9rem 2rem;border-radius:1rem;box-shadow:0 8px 24px rgba(22,163,74,.4);">
                <svg style="width:1.25rem;height:1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                Belanja Sekarang
            </a>
            <a href="#products" style="display:inline-flex;align-items:center;gap:.5rem;background:rgba(255,255,255,.1);border:1.5px solid rgba(255,255,255,.2);color:#fff;font-weight:700;font-size:1rem;padding:.9rem 2rem;border-radius:1rem;text-decoration:none;transition:background .2s;backdrop-filter:blur(8px);">
                Lihat Produk
                <svg style="width:1.125rem;height:1.125rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </a>
        </div>
        <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:3rem;margin-top:4rem;padding-top:3rem;border-top:1px solid rgba(255,255,255,.08);">
            @foreach([['500+','Produk Digital'],['10K+','Pembeli Puas'],['99%','Pengiriman Sukses'],['24/7','Support Aktif']] as $s)
            <div style="text-align:center;">
                <div style="font-size:2rem;font-weight:900;color:#fff;">{{ $s[0] }}</div>
                <div style="color:#64748b;font-size:.85rem;margin-top:.25rem;">{{ $s[1] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CATEGORIES --}}
<section style="padding:5rem 0;background:#fff;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div style="text-align:center;margin-bottom:3rem;">
            <h2 style="font-size:1.875rem;font-weight:800;color:#111827;">Kategori Produk</h2>
            <p style="color:#6b7280;margin-top:.5rem;">Temukan produk digital sesuai kebutuhan Anda</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-4">
            @php
            $catIcons = [
                'ebook'        => '<svg style="width:1.75rem;height:1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>',
                'source-code'  => '<svg style="width:1.75rem;height:1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>',
                'akun-game'    => '<svg style="width:1.75rem;height:1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>',
                'voucher'      => '<svg style="width:1.75rem;height:1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>',
                'template'     => '<svg style="width:1.75rem;height:1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>',
                'tools-plugin' => '<svg style="width:1.75rem;height:1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
                'kursus-online'=> '<svg style="width:1.75rem;height:1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>',
                'video'        => '<svg style="width:1.75rem;height:1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 10l4.553-2.069A1 1 0 0121 8.82v6.36a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>',
            ];
            $catColors = ['ebook'=>'#16a34a','source-code'=>'#7c3aed','akun-game'=>'#dc2626','voucher'=>'#d97706','template'=>'#0ea5e9','tools-plugin'=>'#64748b','kursus-online'=>'#059669','video'=>'#f59e0b'];
            @endphp
            @foreach($categories as $cat)
            @php
                $icon  = $catIcons[$cat->slug]  ?? $catIcons['video'];
                $color = $catColors[$cat->slug] ?? '#6b7280';
            @endphp
            <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
                style="display:flex;flex-direction:column;align-items:center;gap:.625rem;padding:1.25rem .75rem;background:#f8fafc;border-radius:1rem;text-decoration:none;transition:all .2s;border:1.5px solid transparent;color:{{ $color }};"
                onmouseover="this.style.background='#f0fdf4';this.style.borderColor='#bbf7d0';"
                onmouseout="this.style.background='#f8fafc';this.style.borderColor='transparent';">
                {!! $icon !!}
                <span style="font-size:.75rem;font-weight:700;color:#374151;text-align:center;">{{ $cat->name }}</span>
                <span style="font-size:.7rem;color:#9ca3af;">{{ $cat->products_count ?? 0 }} produk</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- FEATURED PRODUCTS --}}
<section id="products" style="padding:5rem 0;background:#f8fafc;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:2.5rem;">
            <div>
                <span style="font-size:.7rem;font-weight:800;color:#16a34a;text-transform:uppercase;letter-spacing:.1em;">⭐ Pilihan Terbaik</span>
                <h2 style="font-size:1.75rem;font-weight:800;color:#111827;margin-top:.25rem;">Produk Unggulan</h2>
            </div>
            <a href="{{ route('products.index') }}" style="font-size:.875rem;font-weight:700;color:#16a34a;text-decoration:none;display:flex;align-items:center;gap:.25rem;">
                Lihat Semua <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
            @include('user.products._card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>

{{-- LATEST PRODUCTS --}}
<section style="padding:5rem 0;background:#fff;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:2.5rem;">
            <div>
                <span style="font-size:.7rem;font-weight:800;color:#16a34a;text-transform:uppercase;letter-spacing:.1em;">🆕 Terbaru</span>
                <h2 style="font-size:1.75rem;font-weight:800;color:#111827;margin-top:.25rem;">Produk Terbaru</h2>
            </div>
            <a href="{{ route('products.index') }}" style="font-size:.875rem;font-weight:700;color:#16a34a;text-decoration:none;display:flex;align-items:center;gap:.25rem;">
                Semua Produk <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($latestProducts->take(8) as $product)
            @include('user.products._card', ['product' => $product])
            @endforeach
        </div>
        <div style="text-align:center;margin-top:3rem;">
            <a href="{{ route('products.index') }}" class="btn-primary" style="font-size:.95rem;padding:.8rem 2rem;">
                <svg style="width:1.125rem;height:1.125rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                Lihat Semua Produk
            </a>
        </div>
    </div>
</section>

{{-- FEATURES --}}
<section style="padding:5rem 0;background:linear-gradient(135deg,#0f172a,#1e293b);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div style="text-align:center;margin-bottom:3.5rem;">
            <h2 style="font-size:clamp(1.75rem,4vw,2.5rem);font-weight:900;color:#fff;">Mengapa Pilih <span style="color:#4ade80;">TokoSaya?</span></h2>
            <p style="color:#94a3b8;margin-top:.75rem;max-width:34rem;margin-left:auto;margin-right:auto;">Pengalaman belanja produk digital yang mudah, aman, dan cepat</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
            $features = [
                [
                    'icon' => '<svg style="width:1.75rem;height:1.75rem;color:#4ade80;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>',
                    'color' => 'rgba(74,222,128,.15)',
                    'title' => 'Pengiriman Instan',
                    'desc'  => 'Setelah pembayaran dikonfirmasi, produk digital langsung dikirim ke email Anda secara otomatis tanpa menunggu lama.',
                ],
                [
                    'icon' => '<svg style="width:1.75rem;height:1.75rem;color:#60a5fa;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>',
                    'color' => 'rgba(96,165,250,.15)',
                    'title' => 'Transaksi Aman',
                    'desc'  => 'Sistem keamanan berlapis dengan enkripsi data untuk melindungi setiap transaksi Anda di TokoSaya.',
                ],
                [
                    'icon' => '<svg style="width:1.75rem;height:1.75rem;color:#f472b6;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>',
                    'color' => 'rgba(244,114,182,.15)',
                    'title' => 'Produk Berkualitas',
                    'desc'  => 'Semua produk telah melalui seleksi ketat. Hanya produk terbaik dan original yang tersedia di toko kami.',
                ],
                [
                    'icon' => '<svg style="width:1.75rem;height:1.75rem;color:#fb923c;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>',
                    'color' => 'rgba(251,146,60,.15)',
                    'title' => 'Beli Tanpa Login',
                    'desc'  => 'Tidak perlu daftar akun. Langsung checkout hanya dengan memasukkan nama dan email saja.',
                ],
                [
                    'icon' => '<svg style="width:1.75rem;height:1.75rem;color:#a78bfa;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>',
                    'color' => 'rgba(167,139,250,.15)',
                    'title' => 'Notifikasi Real-time',
                    'desc'  => 'Dapatkan notifikasi email di setiap tahap proses pesanan Anda secara otomatis dan cepat.',
                ],
                [
                    'icon' => '<svg style="width:1.75rem;height:1.75rem;color:#34d399;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
                    'color' => 'rgba(52,211,153,.15)',
                    'title' => 'Support 24/7',
                    'desc'  => 'Tim kami siap membantu kapan saja melalui WhatsApp. Respons cepat dan ramah.',
                ],
            ];
            @endphp
            @foreach($features as $f)
            <div style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08);border-radius:1.25rem;padding:1.75rem;transition:background .2s;"
                onmouseover="this.style.background='rgba(255,255,255,.1)'"
                onmouseout="this.style.background='rgba(255,255,255,.06)'">
                <div style="width:3rem;height:3rem;background:{{ $f['color'] }};border-radius:.875rem;display:flex;align-items:center;justify-content:center;margin-bottom:1.125rem;">
                    {!! $f['icon'] !!}
                </div>
                <h3 style="font-size:1.0625rem;font-weight:700;color:#fff;margin-bottom:.5rem;">{{ $f['title'] }}</h3>
                <p style="color:#94a3b8;font-size:.875rem;line-height:1.7;">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
@if(isset($testimonials) && $testimonials->count() > 0)
<section style="padding:5rem 0;background:#f8fafc;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div style="text-align:center;margin-bottom:3rem;">
            <span style="font-size:.7rem;font-weight:800;color:#16a34a;text-transform:uppercase;letter-spacing:.1em;">— Testimoni Pembeli —</span>
            <h2 style="font-size:1.875rem;font-weight:800;color:#111827;margin-top:.375rem;">Apa Kata Pembeli Kami?</h2>
            <p style="color:#6b7280;margin-top:.5rem;">Ribuan pembeli puas telah mempercayai TokoSaya</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
            <div style="background:#fff;border-radius:1.25rem;padding:1.5rem;border:1px solid #f1f5f9;box-shadow:0 2px 8px rgba(0,0,0,.05);display:flex;flex-direction:column;gap:.75rem;">
                <div style="display:flex;gap:2px;">
                    @for($i=1;$i<=5;$i++)
                    <svg style="width:1rem;height:1rem;color:{{ $i<=$t->rating ? '#f59e0b' : '#e5e7eb' }};" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p style="color:#4b5563;font-size:.875rem;line-height:1.7;flex:1;">"{{ $t->content }}"</p>
                <div style="display:flex;align-items:center;gap:.75rem;padding-top:.75rem;border-top:1px solid #f3f4f6;">
                    <div style="width:2.25rem;height:2.25rem;background:linear-gradient(135deg,#4ade80,#16a34a);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:.875rem;flex-shrink:0;">{{ substr($t->buyer_name,0,1) }}</div>
                    <div>
                        <p style="font-size:.875rem;font-weight:700;color:#111827;">{{ $t->buyer_name }}</p>
                        <p style="font-size:.75rem;color:#9ca3af;">{{ $t->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA — langsung menempel ke footer (no margin/padding bottom) --}}
<section style="padding:5rem 0 5rem;background:linear-gradient(135deg,#052e16 0%,#14532d 40%,#166534 60%,#15803d 100%);position:relative;overflow:hidden;">
    {{-- decorative circles --}}
    <div style="position:absolute;top:-4rem;right:-4rem;width:18rem;height:18rem;background:rgba(255,255,255,.04);border-radius:50%;pointer-events:none;"></div>
    <div style="position:absolute;bottom:-5rem;left:-3rem;width:22rem;height:22rem;background:rgba(255,255,255,.03);border-radius:50%;pointer-events:none;"></div>
    <div style="position:absolute;inset:0;background-image:url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0L60 30L30 60L0 30Z' fill='%23ffffff' fill-opacity='0.02'/%3E%3C/svg%3E\");pointer-events:none;"></div>

    <div style="position:relative;max-width:52rem;margin:0 auto;padding:0 1.5rem;text-align:center;">
        <div style="display:inline-flex;align-items:center;gap:.5rem;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#bbf7d0;font-size:.8rem;font-weight:700;padding:.45rem 1rem;border-radius:999px;margin-bottom:1.5rem;letter-spacing:.05em;">
            <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            MULAI BELANJA SEKARANG
        </div>
        <h2 style="font-size:clamp(1.875rem,5vw,3rem);font-weight:900;color:#fff;margin-bottom:1.25rem;line-height:1.15;">
            Dapatkan Produk Digital<br>
            <span style="color:#86efac;">Favoritmu Sekarang!</span>
        </h2>
        <p style="color:rgba(255,255,255,.7);font-size:1.0625rem;margin-bottom:2.5rem;max-width:28rem;margin-left:auto;margin-right:auto;line-height:1.7;">
            Proses cepat, pengiriman instan via email, harga terjangkau. Bergabung dengan ribuan pembeli yang sudah puas!
        </p>
        <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:1rem;">
            <a href="{{ route('products.index') }}" style="display:inline-flex;align-items:center;gap:.625rem;background:#fff;color:#15803d;font-weight:800;font-size:1rem;padding:.9rem 2rem;border-radius:1rem;text-decoration:none;transition:all .2s;box-shadow:0 8px 24px rgba(0,0,0,.2);"
                onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 12px 32px rgba(0,0,0,.25)';"
                onmouseout="this.style.transform='';this.style.boxShadow='0 8px 24px rgba(0,0,0,.2)';">
                <svg style="width:1.25rem;height:1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                Lihat Semua Produk
            </a>
            <a href="https://wa.me/{{ env('ADMIN_WHATSAPP','6282188889602') }}" target="_blank"
                style="display:inline-flex;align-items:center;gap:.625rem;background:rgba(255,255,255,.12);border:2px solid rgba(255,255,255,.3);color:#fff;font-weight:700;font-size:1rem;padding:.9rem 2rem;border-radius:1rem;text-decoration:none;transition:background .2s;"
                onmouseover="this.style.background='rgba(255,255,255,.2)'"
                onmouseout="this.style.background='rgba(255,255,255,.12)'">
                <svg style="width:1.125rem;height:1.125rem;" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Hubungi Admin
            </a>
        </div>
    </div>
</section>
<style>@keyframes pulse{0%,100%{opacity:1}50%{opacity:.5}}</style>
@endsection
