<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TokoSaya') - Toko Produk Digital</title>
    <meta name="description" content="@yield('meta_description', 'TokoSaya - Toko produk digital terpercaya. Jual ebook, source code, akun game, voucher dan produk digital lainnya.')">
    <meta name="keywords" content="@yield('meta_keywords', 'toko digital, ebook, source code, akun game, voucher, produk digital')">
    <meta property="og:title" content="@yield('title', 'TokoSaya')">
    <meta property="og:description" content="@yield('meta_description', 'TokoSaya - Toko produk digital terpercaya.')">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50:'#f0fdf4',100:'#dcfce7',200:'#bbf7d0',300:'#86efac',400:'#4ade80',500:'#22c55e',600:'#16a34a',700:'#15803d',800:'#166534',900:'#14532d' },
                    },
                    fontFamily: { sans: ['"Plus Jakarta Sans"','sans-serif'] }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* ── Buttons ── */
        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            background: #16a34a; color: #fff; font-weight: 600; font-size: 0.875rem;
            padding: 0.625rem 1.25rem; border-radius: 0.75rem;
            border: none; cursor: pointer; text-decoration: none;
            transition: background 0.2s, box-shadow 0.2s, transform 0.15s;
            box-shadow: 0 1px 3px rgba(22,163,74,.3);
        }
        .btn-primary:hover { background: #15803d; box-shadow: 0 4px 12px rgba(22,163,74,.35); transform: translateY(-1px); }
        .btn-primary:active { transform: translateY(0); }
        .btn-primary:disabled { background: #86efac; cursor: not-allowed; transform: none; }

        .btn-outline {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            background: transparent; color: #16a34a; font-weight: 600; font-size: 0.875rem;
            padding: 0.625rem 1.25rem; border-radius: 0.75rem;
            border: 2px solid #16a34a; cursor: pointer; text-decoration: none;
            transition: background 0.2s, color 0.2s, transform 0.15s;
        }
        .btn-outline:hover { background: #16a34a; color: #fff; transform: translateY(-1px); }

        .btn-danger {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            background: #dc2626; color: #fff; font-weight: 600; font-size: 0.875rem;
            padding: 0.625rem 1.25rem; border-radius: 0.75rem;
            border: none; cursor: pointer; text-decoration: none;
            transition: background 0.2s;
        }
        .btn-danger:hover { background: #b91c1c; }

        .btn-sm { padding: 0.375rem 0.875rem; font-size: 0.75rem; border-radius: 0.625rem; }

        /* ── Form inputs ── */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="tel"],
        input[type="search"],
        input[type="date"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 0.625rem 1rem;
            font-size: 0.875rem;
            color: #374151;
            background: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            appearance: auto;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="number"]:focus,
        input[type="tel"]:focus,
        input[type="search"]:focus,
        input[type="date"]:focus,
        select:focus,
        textarea:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22,163,74,.12);
        }
        input[type="file"] {
            padding: 0.5rem;
            cursor: pointer;
        }
        input:disabled, select:disabled, textarea:disabled {
            background: #f9fafb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        /* ── Checkbox & Radio ── */
        input[type="checkbox"],
        input[type="radio"] {
            width: 1.125rem;
            height: 1.125rem;
            border: 2px solid #d1d5db;
            border-radius: 0.3rem;
            background: #fff;
            cursor: pointer;
            accent-color: #16a34a;
            flex-shrink: 0;
            transition: border-color 0.2s;
        }
        input[type="radio"] { border-radius: 50%; }
        input[type="checkbox"]:checked,
        input[type="radio"]:checked { border-color: #16a34a; }

        /* ── Badges ── */
        .badge { display: inline-flex; align-items: center; padding: 0.2rem 0.65rem; border-radius: 999px; font-size: 0.7rem; font-weight: 700; }
        .badge-green  { background: #dcfce7; color: #166534; }
        .badge-yellow { background: #fef9c3; color: #854d0e; }
        .badge-red    { background: #fee2e2; color: #991b1b; }
        .badge-blue   { background: #dbeafe; color: #1e40af; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }
        .badge-gray   { background: #f3f4f6; color: #374151; }

        /* ── Card ── */
        .card {
            background: #fff;
            border-radius: 1rem;
            border: 1px solid #f1f5f9;
            box-shadow: 0 1px 4px rgba(0,0,0,.05);
            transition: box-shadow 0.2s;
        }
        .card:hover { box-shadow: 0 6px 20px rgba(0,0,0,.08); }

        /* ── Nav link ── */
        .nav-link { color: #4b5563; font-weight: 500; text-decoration: none; transition: color 0.2s; }
        .nav-link:hover, .nav-link.active { color: #16a34a; }

        /* ── Prose fix ── */
        .prose h2, .prose h3 { color: #111827; font-weight: 700; margin-top: 1.5em; margin-bottom: .5em; }
        .prose p { color: #4b5563; line-height: 1.75; margin-bottom: .75em; }
        .prose ul { list-style: disc; padding-left: 1.5em; color: #4b5563; }
        .prose li { margin-bottom: .3em; }

        /* ── Pagination ── */
        .pagination { display: flex; gap: 4px; }
        .pagination .page-item .page-link {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 2.25rem; height: 2.25rem; padding: 0 0.75rem;
            border-radius: 0.6rem; border: 1.5px solid #e5e7eb;
            font-size: 0.8rem; font-weight: 600; color: #374151;
            background: #fff; text-decoration: none; transition: all .2s;
        }
        .pagination .page-item.active .page-link { background: #16a34a; border-color: #16a34a; color: #fff; }
        .pagination .page-item .page-link:hover { border-color: #16a34a; color: #16a34a; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800">

<!-- Navbar -->
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <span class="text-xl font-bold text-gray-900">Toko<span class="text-primary-600">Saya</span></span>
            </a>

            <div class="hidden md:flex items-center gap-6">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">Produk</a>
            </div>

            <div class="hidden md:flex items-center gap-3">
                <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-500 hover:text-primary-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span id="cart-count" class="absolute -top-1 -right-1 bg-primary-600 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold leading-none">0</span>
                </a>
                @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open=!open" class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-primary-600 transition-colors">
                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center text-primary-700 font-bold text-sm">{{ substr(auth()->user()->name,0,1) }}</div>
                        <span class="hidden lg:block">{{ auth()->user()->name }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" @click.outside="open=false" x-transition class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-lg border border-gray-100 py-1.5 z-50">
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Panel Admin
                        </a>
                        @endif
                        <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                            Dashboard
                        </a>
                        <a href="{{ route('user.orders.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Pesanan Saya
                        </a>
                        <hr class="my-1 border-gray-100">
                        <button onclick="confirmLogout()" class="flex items-center gap-2.5 w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            Logout
                        </button>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-primary-600 transition-colors">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary btn-sm">Daftar</a>
                @endauth
            </div>

            <button @click="mobileOpen=!mobileOpen" class="md:hidden p-2 text-gray-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>
    <div x-show="mobileOpen" x-transition class="md:hidden bg-white border-t border-gray-100 px-4 py-3 space-y-1">
        <a href="{{ route('home') }}" class="block py-2.5 px-3 rounded-lg text-gray-700 font-medium hover:bg-gray-50">Beranda</a>
        <a href="{{ route('products.index') }}" class="block py-2.5 px-3 rounded-lg text-gray-700 font-medium hover:bg-gray-50">Produk</a>
        <a href="{{ route('cart.index') }}" class="block py-2.5 px-3 rounded-lg text-gray-700 font-medium hover:bg-gray-50">Keranjang</a>
        @auth
        <a href="{{ route('user.dashboard') }}" class="block py-2.5 px-3 rounded-lg text-gray-700 font-medium hover:bg-gray-50">Dashboard</a>
        <button onclick="confirmLogout()" class="block w-full text-left py-2.5 px-3 rounded-lg text-red-600 font-medium hover:bg-red-50">Logout</button>
        @else
        <a href="{{ route('login') }}" class="block py-2.5 px-3 rounded-lg text-gray-700 font-medium hover:bg-gray-50">Masuk</a>
        <a href="{{ route('register') }}" class="block py-2.5 px-3 rounded-lg text-primary-600 font-semibold hover:bg-primary-50">Daftar</a>
        @endauth
    </div>
</nav>

@if(session('success'))
<div class="fixed top-20 right-4 z-50 bg-green-600 text-white px-5 py-3 rounded-xl shadow-lg flex items-center gap-2 text-sm font-medium max-w-sm" x-data x-init="setTimeout(()=>$el.remove(),4000)">
    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="fixed top-20 right-4 z-50 bg-red-600 text-white px-5 py-3 rounded-xl shadow-lg flex items-center gap-2 text-sm font-medium max-w-sm" x-data x-init="setTimeout(()=>$el.remove(),4000)">
    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    {{ session('error') }}
</div>
@endif

@yield('content')

<!-- ── Footer ──────────────────────────────────────────────────────────── -->
<footer style="background:linear-gradient(180deg,#0f172a 0%,#020617 100%);color:#94a3b8;">
    {{-- Top bar --}}
    <div style="border-bottom:1px solid rgba(255,255,255,.06);padding:3rem 0 2.5rem;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

                {{-- Brand --}}
                <div class="lg:col-span-1">
                    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.25rem;">
                        <div style="width:2.5rem;height:2.5rem;background:linear-gradient(135deg,#22c55e,#16a34a);border-radius:.875rem;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(22,163,74,.4);">
                            <svg style="width:1.25rem;height:1.25rem;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </div>
                        <span style="font-size:1.25rem;font-weight:800;color:#fff;">Toko<span style="color:#4ade80;">Saya</span></span>
                    </div>
                    <p style="font-size:.875rem;line-height:1.75;color:#64748b;margin-bottom:1.25rem;max-width:18rem;">Platform toko produk digital terpercaya. Ebook, source code, akun game, voucher, dan masih banyak lagi dengan harga terjangkau.</p>
                    {{-- Social --}}
                    <div style="display:flex;gap:.625rem;">
                        <a href="https://wa.me/{{ env('ADMIN_WHATSAPP','6282188889602') }}" target="_blank"
                            style="width:2.25rem;height:2.25rem;background:#16a34a;border-radius:.75rem;display:flex;align-items:center;justify-content:center;text-decoration:none;transition:background .2s;"
                            onmouseover="this.style.background='#15803d'" onmouseout="this.style.background='#16a34a'"
                            title="WhatsApp">
                            <svg style="width:1.125rem;height:1.125rem;color:#fff;" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </a>
                        <a href="mailto:{{ env('ADMIN_EMAIL','admin@tokosaya.com') }}"
                            style="width:2.25rem;height:2.25rem;background:#1e3a5f;border-radius:.75rem;display:flex;align-items:center;justify-content:center;text-decoration:none;transition:background .2s;"
                            onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#1e3a5f'"
                            title="Email">
                            <svg style="width:1.125rem;height:1.125rem;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Navigasi --}}
                <div>
                    <h4 style="font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#e2e8f0;margin-bottom:1.25rem;">Navigasi</h4>
                    <ul style="display:flex;flex-direction:column;gap:.625rem;list-style:none;padding:0;margin:0;">
                        @foreach([['Beranda','home'],['Semua Produk','products.index'],['Keranjang','cart.index']] as $nav)
                        <li>
                            <a href="{{ route($nav[1]) }}" style="display:flex;align-items:center;gap:.5rem;color:#64748b;text-decoration:none;font-size:.875rem;transition:color .2s;"
                                onmouseover="this.style.color='#4ade80'" onmouseout="this.style.color='#64748b'">
                                <svg style="width:.75rem;height:.75rem;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                {{ $nav[0] }}
                            </a>
                        </li>
                        @endforeach
                        @auth
                        <li><a href="{{ route('user.orders.index') }}" style="display:flex;align-items:center;gap:.5rem;color:#64748b;text-decoration:none;font-size:.875rem;transition:color .2s;" onmouseover="this.style.color='#4ade80'" onmouseout="this.style.color='#64748b'"><svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>Pesanan Saya</a></li>
                        @endauth
                    </ul>
                </div>

                {{-- Akun --}}
                <div>
                    <h4 style="font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#e2e8f0;margin-bottom:1.25rem;">Akun</h4>
                    <ul style="display:flex;flex-direction:column;gap:.625rem;list-style:none;padding:0;margin:0;">
                        @foreach([['Login','login'],['Daftar','register']] as $nav)
                        <li>
                            <a href="{{ route($nav[1]) }}" style="display:flex;align-items:center;gap:.5rem;color:#64748b;text-decoration:none;font-size:.875rem;transition:color .2s;"
                                onmouseover="this.style.color='#4ade80'" onmouseout="this.style.color='#64748b'">
                                <svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                {{ $nav[0] }}
                            </a>
                        </li>
                        @endforeach
                        <li><a href="{{ route('user.dashboard') }}" style="display:flex;align-items:center;gap:.5rem;color:#64748b;text-decoration:none;font-size:.875rem;transition:color .2s;" onmouseover="this.style.color='#4ade80'" onmouseout="this.style.color='#64748b'"><svg style="width:.75rem;height:.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>Dashboard</a></li>
                    </ul>
                </div>

                {{-- Kontak --}}
                <div>
                    <h4 style="font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#e2e8f0;margin-bottom:1.25rem;">Hubungi Kami</h4>
                    <div style="display:flex;flex-direction:column;gap:1rem;">
                        <a href="https://wa.me/{{ env('ADMIN_WHATSAPP','6282188889602') }}?text=Halo+Admin+TokoSaya,+saya+butuh+bantuan" target="_blank"
                            style="display:flex;align-items:flex-start;gap:.75rem;text-decoration:none;group:true;">
                            <div style="width:2rem;height:2rem;background:rgba(22,163,74,.15);border-radius:.625rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg style="width:1rem;height:1rem;color:#4ade80;" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </div>
                            <div>
                                <p style="font-size:.75rem;font-weight:700;color:#e2e8f0;margin-bottom:.125rem;">WhatsApp</p>
                                <p style="font-size:.8rem;color:#64748b;">+{{ env('ADMIN_WHATSAPP','6282188889602') }}</p>
                                <p style="font-size:.72rem;color:#4ade80;margin-top:.125rem;">Chat sekarang →</p>
                            </div>
                        </a>
                        <a href="mailto:{{ env('ADMIN_EMAIL','admin@tokosaya.com') }}"
                            style="display:flex;align-items:flex-start;gap:.75rem;text-decoration:none;">
                            <div style="width:2rem;height:2rem;background:rgba(59,130,246,.12);border-radius:.625rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg style="width:1rem;height:1rem;color:#60a5fa;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p style="font-size:.75rem;font-weight:700;color:#e2e8f0;margin-bottom:.125rem;">Email</p>
                                <p style="font-size:.8rem;color:#64748b;">{{ env('ADMIN_EMAIL','admin@tokosaya.com') }}</p>
                            </div>
                        </a>
                        <div style="display:flex;align-items:flex-start;gap:.75rem;">
                            <div style="width:2rem;height:2rem;background:rgba(168,85,247,.12);border-radius:.625rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg style="width:1rem;height:1rem;color:#c084fc;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p style="font-size:.75rem;font-weight:700;color:#e2e8f0;margin-bottom:.125rem;">Jam Operasional</p>
                                <p style="font-size:.8rem;color:#64748b;">Senin – Minggu<br>08.00 – 22.00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" style="padding-top:1.25rem;padding-bottom:1.5rem;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;">
        <p style="font-size:.8rem;color:#334155;">© {{ date('Y') }} <span style="color:#4ade80;font-weight:700;">TokoSaya</span>. Semua hak dilindungi.</p>
        <div style="display:flex;align-items:center;gap:1.5rem;">
            <span style="font-size:.78rem;color:#334155;">Pembayaran aman via</span>
            <div style="display:flex;align-items:center;gap:.75rem;">
                <span style="font-size:.75rem;font-weight:700;background:rgba(255,255,255,.07);color:#94a3b8;padding:.25rem .625rem;border-radius:.4rem;border:1px solid rgba(255,255,255,.08);">Midtrans</span>
                <span style="font-size:.75rem;font-weight:700;background:rgba(255,255,255,.07);color:#94a3b8;padding:.25rem .625rem;border-radius:.4rem;border:1px solid rgba(255,255,255,.08);">BCA</span>
                <span style="font-size:.75rem;font-weight:700;background:rgba(255,255,255,.07);color:#94a3b8;padding:.25rem .625rem;border-radius:.4rem;border:1px solid rgba(255,255,255,.08);">BRI</span>
                <span style="font-size:.75rem;font-weight:700;background:rgba(255,255,255,.07);color:#94a3b8;padding:.25rem .625rem;border-radius:.4rem;border:1px solid rgba(255,255,255,.08);">Mandiri</span>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top — hapus WA float, scroll-to-top turun ke bottom:1.25rem -->
<button id="backToTop"
    onclick="window.scrollTo({top:0,behavior:'smooth'})"
    style="display:none;position:fixed;bottom:1.5rem;right:1.5rem;z-index:40;width:2.75rem;height:2.75rem;"
    class="bg-primary-600 hover:bg-primary-700 text-white rounded-full shadow-xl flex items-center justify-center transition-all hover:scale-110 hover:shadow-primary-600/30">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
</button>

<script>
window.addEventListener('scroll', () => {
    const btn = document.getElementById('backToTop');
    if (btn) btn.style.display = window.scrollY > 400 ? 'flex' : 'none';
});

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

function confirmLogout() {
    Swal.fire({
        title: 'Logout?',
        text: 'Apakah Anda yakin ingin keluar?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#9ca3af',
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal',
    }).then(r => { if (r.isConfirmed) document.getElementById('logout-form').submit(); });
}
</script>
@stack('scripts')
</body>
</html>
