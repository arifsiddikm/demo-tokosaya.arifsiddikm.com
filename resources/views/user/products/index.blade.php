@extends('layouts.app')
@section('title', 'Semua Produk')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 style="font-size:1.75rem;font-weight:800;color:#111827;">Semua Produk</h1>
        <p style="color:#6b7280;margin-top:.25rem;font-size:.9rem;">{{ $products->total() }} produk ditemukan</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Sidebar Filter --}}
        <aside class="lg:w-64 shrink-0">
            <form id="filterForm" method="GET" action="{{ route('products.index') }}"
                style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;box-shadow:0 2px 8px rgba(0,0,0,.04);padding:1.5rem;position:sticky;top:5.5rem;">

                <div style="font-size:.8rem;font-weight:800;text-transform:uppercase;letter-spacing:.08em;color:#16a34a;margin-bottom:1.25rem;display:flex;align-items:center;gap:.375rem;">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                    Filter Produk
                </div>

                {{-- Search --}}
                <div style="margin-bottom:1.25rem;">
                    <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">🔍 Cari Produk</label>
                    <div style="position:relative;">
                        <input type="text" name="search" placeholder="Nama produk..." value="{{ request('search') }}"
                            style="padding-left:2.5rem;">
                        <svg style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);width:1rem;height:1rem;color:#9ca3af;pointer-events:none;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>

                {{-- Category --}}
                <div style="margin-bottom:1.25rem;">
                    <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.625rem;">📂 Kategori</label>
                    <div style="display:flex;flex-direction:column;gap:.5rem;">
                        <label style="display:flex;align-items:center;gap:.625rem;cursor:pointer;padding:.4rem .5rem;border-radius:.5rem;transition:background .15s;"
                            onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                            <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} onchange="this.form.submit()">
                            <span style="font-size:.85rem;color:#374151;font-weight:{{ !request('category') ? '700' : '500' }};">Semua Kategori</span>
                        </label>
                        @foreach($categories as $cat)
                        <label style="display:flex;align-items:center;gap:.625rem;cursor:pointer;padding:.4rem .5rem;border-radius:.5rem;transition:background .15s;"
                            onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                            <input type="radio" name="category" value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'checked' : '' }} onchange="this.form.submit()">
                            <span style="font-size:.85rem;color:#374151;">{{ $cat->icon }} {{ $cat->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Type --}}
                <div style="margin-bottom:1.25rem;">
                    <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">🏷️ Tipe Produk</label>
                    <select name="type" onchange="this.form.submit()">
                        <option value="">Semua Tipe</option>
                        @foreach(['ebook'=>'📚 Ebook','source_code'=>'💻 Source Code','game_account'=>'🎮 Akun Game','voucher'=>'🎟️ Voucher','other'=>'📦 Lainnya'] as $val => $label)
                        <option value="{{ $val }}" {{ request('type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Sort --}}
                <div style="margin-bottom:1.5rem;">
                    <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">↕️ Urutkan</label>
                    <select name="sort" onchange="this.form.submit()">
                        <option value="latest" {{ request('sort','latest')==='latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="popular" {{ request('sort')==='popular' ? 'selected' : '' }}>Terpopuler</option>
                        <option value="price_asc" {{ request('sort')==='price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ request('sort')==='price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="rating" {{ request('sort')==='rating' ? 'selected' : '' }}>Rating Terbaik</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary" style="width:100%;justify-content:center;padding:.7rem 1rem;">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                    Terapkan Filter
                </button>
                @if(request()->hasAny(['search','category','type','sort']))
                <a href="{{ route('products.index') }}" style="display:block;text-align:center;font-size:.8rem;color:#9ca3af;text-decoration:none;margin-top:.75rem;transition:color .2s;"
                    onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#9ca3af'">
                    ✕ Reset Filter
                </a>
                @endif
            </form>
        </aside>

        {{-- Products Grid --}}
        <div class="flex-1 min-w-0">
            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($products as $product)
                @include('user.products._card', ['product' => $product])
                @endforeach
            </div>
            <div style="margin-top:2rem;">{{ $products->links() }}</div>
            @else
            <div style="text-align:center;padding:5rem 1rem;">
                <div style="font-size:4rem;margin-bottom:1rem;">🔍</div>
                <h3 style="font-size:1.125rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Produk tidak ditemukan</h3>
                <p style="color:#9ca3af;font-size:.875rem;margin-bottom:1.5rem;">Coba ubah filter atau kata kunci pencarian</p>
                <a href="{{ route('products.index') }}" class="btn-outline">Reset Pencarian</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
