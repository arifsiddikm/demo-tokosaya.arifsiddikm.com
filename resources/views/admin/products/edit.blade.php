@extends('layouts.admin')
@section('title', isset($product) ? 'Edit Produk' : 'Tambah Produk')
@section('content')
<div class="mb-5">
    <a href="{{ route('admin.products.index') }}" class="btn-outline py-2 px-3 text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali
    </a>
</div>

<form action="{{ isset($product) ? route('admin.products.update', $product->id) : route('admin.products.store') }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($product)) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <!-- Basic Info -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                <h3 class="font-bold text-gray-900">Informasi Produk</h3>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" placeholder="Nama produk" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                        <select name="category_id" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tipe Produk <span class="text-red-500">*</span></label>
                        <select name="type" required>
                            @foreach(['ebook'=>'📚 Ebook','source_code'=>'💻 Source Code','game_account'=>'🎮 Akun Game','voucher'=>'🎟️ Voucher','other'=>'📦 Lainnya'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('type', $product->type ?? '') === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi Singkat</label>
                    <textarea name="short_description" rows="2" placeholder="Deskripsi singkat produk...">{{ old('short_description', $product->short_description ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi Lengkap</label>
                    <textarea name="description" id="productDescription" rows="8">{{ old('description', $product->description ?? '') }}</textarea>
                </div>
            </div>

            <!-- Files (edit only) -->
            @if(isset($product))
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-gray-900 mb-4">File Digital</h3>
                @if($product->files->count() > 0)
                <div class="space-y-3 mb-5">
                    @foreach($product->files as $file)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center text-sm">📄</div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $file->file_name }}</p>
                                <p class="text-xs text-gray-400">{{ $file->label }} — {{ number_format($file->file_size/1024, 1) }} KB</p>
                            </div>
                        </div>
                        <button type="button" onclick="deleteFile({{ $product->id }}, {{ $file->id }})" class="text-red-400 hover:text-red-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                    @endforeach
                </div>
                @endif
                <!-- Upload new file -->
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-5 space-y-3">
                    <p class="text-sm font-semibold text-gray-700">Upload File Digital Baru</p>
                    <input type="file" id="digitalFile" class="w-full">
                    <input type="text" id="fileLabel" placeholder="Label file (contoh: File Utama, Chapter 1)">
                    <button type="button" onclick="uploadDigitalFile({{ $product->id }})" class="btn-primary text-sm py-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Upload File
                    </button>
                </div>
            </div>
            @endif
        </div>

        <!-- Right: Price, Thumbnail, Settings -->
        <div class="space-y-5">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                <h3 class="font-bold text-gray-900">Harga & Stok</h3>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga Normal (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" placeholder="0" min="0" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga Sale (Rp) <span class="text-gray-400 font-normal">opsional</span></label>
                    <input type="number" name="price_sale" value="{{ old('price_sale', $product->price_sale ?? '') }}" placeholder="Kosongkan jika tidak ada diskon" min="0">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Stok <span class="text-gray-400 font-normal">(-1 = unlimited)</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock ?? -1) }}">
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                <h3 class="font-bold text-gray-900">Thumbnail</h3>
                @if(isset($product) && $product->thumbnail)
                <img src="{{ Storage::url($product->thumbnail) }}" class="w-full rounded-xl object-cover aspect-square mb-3">
                @endif
                <input type="file" name="thumbnail" accept="image/*">
                <p class="text-xs text-gray-400">Format: JPG, PNG, WEBP. Maks 2MB.</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-3">
                <h3 class="font-bold text-gray-900">Pengaturan</h3>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                    <span class="text-sm font-medium text-gray-700">Produk Aktif</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                    <span class="text-sm font-medium text-gray-700">Produk Unggulan</span>
                </label>
            </div>

            <button type="submit" class="btn-primary w-full justify-center py-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ isset($product) ? 'Perbarui Produk' : 'Simpan Produk' }}
            </button>
        </div>
    </div>
</form>
@endsection
@push('styles')
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.css">
@endpush
@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.umd.js"></script>
<script>
const { ClassicEditor, Essentials, Bold, Italic, Underline, Strikethrough, Link, List, Heading, Paragraph, BlockQuote, Table, Undo, Image, ImageUpload } = CKEDITOR;
ClassicEditor.create(document.querySelector('#productDescription'), {
    plugins: [ Essentials, Bold, Italic, Underline, Strikethrough, Link, List, Heading, Paragraph, BlockQuote, Table, Undo ],
    toolbar: ['heading','|','bold','italic','underline','strikethrough','|','link','bulletedList','numberedList','blockQuote','insertTable','|','undo','redo'],
}).catch(err => console.error(err));

function uploadDigitalFile(productId) {
    const file = document.getElementById('digitalFile').files[0];
    if (!file) { Swal.fire('Pilih File', 'Pilih file terlebih dahulu.', 'warning'); return; }
    const formData = new FormData();
    formData.append('file', file);
    formData.append('label', document.getElementById('fileLabel').value || file.name);
    formData.append('_token', csrfToken);
    showLoading('Mengupload file...');
    fetch('/admin/products/'+productId+'/files', { method:'POST', body: formData })
    .then(r=>r.json()).then(data => {
        if (data.success) { Swal.fire({ icon:'success', title:'Berhasil!', text:data.message }); setTimeout(()=>location.reload(),1500); }
        else Swal.fire('Error', data.message, 'error');
    });
}

function deleteFile(productId, fileId) {
    Swal.fire({ title:'Hapus File?', icon:'warning', showCancelButton:true, confirmButtonColor:'#dc2626', confirmButtonText:'Hapus' })
    .then(result => {
        if (!result.isConfirmed) return;
        fetch('/admin/products/'+productId+'/files/'+fileId, { method:'DELETE', headers:{'X-CSRF-TOKEN':csrfToken,'Accept':'application/json'} })
        .then(r=>r.json()).then(data => {
            if (data.success) { Swal.fire({ icon:'success', title:'Terhapus!', timer:1500, showConfirmButton:false }); setTimeout(()=>location.reload(),1500); }
        });
    });
}
</script>
@endpush
