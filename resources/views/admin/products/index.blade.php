@extends('layouts.admin')
@section('title', 'Manajemen Produk')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('admin.products.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Produk
    </a>
</div>

<!-- Filter -->
<div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6 shadow-sm">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[180px]">
            <input type="search" name="search" placeholder="Cari produk..." value="{{ request('search') }}">
        </div>
        <div>
            <select name="category">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <select name="status">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status')==='active'?'selected':'' }}>Aktif</option>
                <option value="inactive" {{ request('status')==='inactive'?'selected':'' }}>Nonaktif</option>
            </select>
        </div>
        <button type="submit" class="btn-primary">Filter</button>
        @if(request()->hasAny(['search','category','status']))<a href="{{ route('admin.products.index') }}" class="btn-outline">Reset</a>@endif
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="table-wrap rounded-none border-0">
        <table>
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Terjual</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($products as $product)
            <tr>
                <td>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg overflow-hidden shrink-0 flex items-center justify-center">
                            @if($product->thumbnail)
                            <img src="{{ Storage::url($product->thumbnail) }}" class="w-full h-full object-cover">
                            @else
                            <span class="text-lg">📦</span>
                            @endif
                        </div>
                        <div>
                            <p class="font-semibold text-sm">{{ Str::limit($product->name, 40) }}</p>
                            <p class="text-xs text-gray-400">{{ $product->files->count() }} file digital</p>
                        </div>
                    </div>
                </td>
                <td class="text-sm">{{ $product->category->name }}</td>
                <td class="text-sm font-semibold text-primary-600">
                    Rp {{ number_format($product->price_sale ?? $product->price, 0, ',', '.') }}
                    @if($product->price_sale)<br><span class="text-xs text-gray-400 line-through">Rp {{ number_format($product->price,0,',','.') }}</span>@endif
                </td>
                <td><span class="badge-green">{{ $product->sold_count }}</span></td>
                <td><span class="{{ $product->is_active?'badge-green':'badge-gray' }}">{{ $product->is_active?'Aktif':'Nonaktif' }}</span></td>
                <td>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-outline py-1.5 px-3 text-xs">Edit</a>
                        <button onclick="confirmDelete('{{ route('admin.products.destroy', $product->id) }}', '{{ $product->name }}')" class="btn-danger py-1.5 px-3 text-xs">Hapus</button>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-10 text-gray-400">Belum ada produk</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4">{{ $products->links() }}</div>
</div>
@endsection
