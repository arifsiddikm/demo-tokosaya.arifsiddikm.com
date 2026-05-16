@extends('layouts.app')
@section('title', 'Masuk ke Akun')
@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-16">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <span class="text-2xl font-bold text-gray-900">Toko<span class="text-primary-600">Saya</span></span>
            </a>
            <h1 class="text-2xl font-bold text-gray-900 mt-2">Selamat Datang Kembali!</h1>
            <p class="text-gray-500 mt-1.5 text-sm">Masuk ke akun Anda untuk melanjutkan</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <!-- Admin autofill button -->
            <div class="mb-5 p-3 bg-amber-50 border border-amber-200 rounded-xl">
                <p class="text-xs text-amber-700 font-medium mb-2">🔧 Testing Admin</p>
                <button type="button" onclick="autofillAdmin()"
                    class="w-full bg-amber-100 hover:bg-amber-200 text-amber-800 text-sm font-semibold py-2 px-4 rounded-lg transition-colors border border-amber-300">
                    Autofill Login Admin
                </button>
            </div>

            @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                    <input type="email" name="email" id="login_email" value="{{ old('email') }}" placeholder="email@contoh.com" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                    <input type="password" name="password" id="login_password" placeholder="••••••••" required>
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember">
                        <span class="text-sm text-gray-600">Ingat saya</span>
                    </label>
                </div>
                <button type="submit" class="btn-primary w-full justify-center py-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Masuk
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Belum punya akun? <a href="{{ route('register') }}" class="text-primary-600 font-semibold hover:underline">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
function autofillAdmin() {
    document.getElementById('login_email').value = 'admin@tokosaya.com';
    document.getElementById('login_password').value = 'password123';
    Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Form terisi!', showConfirmButton:false, timer:1500 });
}
</script>
@endpush
