@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">👤 Profil Saya</h1>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
        @if($errors->any())
        <div class="mb-5 bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3">
            <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
        @endif

        <div class="flex items-center gap-5 mb-8 pb-6 border-b border-gray-100">
            <div class="w-16 h-16 bg-gradient-to-br from-primary-400 to-primary-600 rounded-2xl flex items-center justify-center text-white font-extrabold text-2xl">
                {{ substr($user->name,0,1) }}
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900">{{ $user->name }}</h2>
                <p class="text-gray-500 text-sm">{{ $user->email }}</p>
                <span class="badge-green mt-1 inline-block">Bergabung {{ $user->created_at->format('d M Y') }}</span>
            </div>
        </div>

        <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email <span class="text-gray-400 font-normal text-xs">(tidak bisa diubah)</span></label>
                <input type="email" value="{{ $user->email }}" disabled class="bg-gray-50 cursor-not-allowed">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">No. HP</label>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat</label>
                <textarea name="address" rows="2" placeholder="Alamat lengkap">{{ old('address', $user->address) }}</textarea>
            </div>
            <div class="border-t border-gray-100 pt-4">
                <p class="text-sm font-semibold text-gray-700 mb-3">Ganti Password <span class="text-gray-400 font-normal">(opsional)</span></p>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5">Password Baru</label>
                        <input type="password" name="password" placeholder="Min. 8 karakter">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection
