<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Admin TokoSaya</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: { 50:'#f0fdf4',100:'#dcfce7',200:'#bbf7d0',300:'#86efac',400:'#4ade80',500:'#22c55e',600:'#16a34a',700:'#15803d',800:'#166534',900:'#14532d' } },
                    fontFamily: { sans: ['"Plus Jakarta Sans"','sans-serif'] }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }

        /* ── Sidebar ── */
        .sidebar-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.625rem 1rem; border-radius: 0.75rem;
            font-size: 0.875rem; font-weight: 500;
            color: #cbd5e1;          /* slate-300 — bright enough */
            text-decoration: none;
            transition: all 0.18s;
        }
        .sidebar-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar-link.active { background: #16a34a; color: #fff; box-shadow: 0 4px 12px rgba(22,163,74,.35); }
        .sidebar-link svg { opacity: .85; }
        .sidebar-link.active svg, .sidebar-link:hover svg { opacity: 1; }
        .sidebar-section { font-size: 0.65rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #64748b; padding: 0 1rem; margin-top: 1.25rem; margin-bottom: 0.375rem; display: block; }

        /* ── Buttons ── */
        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            background: #16a34a; color: #fff; font-weight: 600; font-size: 0.875rem;
            padding: 0.6rem 1.25rem; border-radius: 0.75rem;
            border: none; cursor: pointer; text-decoration: none;
            transition: background .2s, box-shadow .2s, transform .15s;
            box-shadow: 0 1px 3px rgba(22,163,74,.3);
        }
        .btn-primary:hover { background: #15803d; box-shadow: 0 4px 12px rgba(22,163,74,.35); transform: translateY(-1px); }
        .btn-primary:disabled { background: #86efac; cursor: not-allowed; transform: none; }

        .btn-danger {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            background: #dc2626; color: #fff; font-weight: 600; font-size: 0.875rem;
            padding: 0.6rem 1.25rem; border-radius: 0.75rem;
            border: none; cursor: pointer; text-decoration: none;
            transition: background .2s;
        }
        .btn-danger:hover { background: #b91c1c; }

        .btn-outline {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            background: transparent; color: #374151; font-weight: 600; font-size: 0.875rem;
            padding: 0.6rem 1.25rem; border-radius: 0.75rem;
            border: 1.5px solid #e5e7eb; cursor: pointer; text-decoration: none;
            transition: border-color .2s, background .2s;
        }
        .btn-outline:hover { border-color: #16a34a; color: #16a34a; background: #f0fdf4; }

        .btn-success {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            background: #059669; color: #fff; font-weight: 600; font-size: 0.875rem;
            padding: 0.6rem 1.25rem; border-radius: 0.75rem;
            border: none; cursor: pointer; text-decoration: none;
            transition: background .2s;
        }
        .btn-success:hover { background: #047857; }

        .btn-sm { padding: 0.375rem 0.75rem !important; font-size: 0.75rem !important; border-radius: 0.5rem !important; }

        /* ── Form Inputs ── */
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
            padding: 0.6rem 1rem;
            font-size: 0.875rem;
            color: #1e293b;
            background: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22,163,74,.12);
        }
        input[type="file"] { padding: 0.5rem; cursor: pointer; }
        input:disabled, select:disabled, textarea:disabled { background: #f8fafc; color: #94a3b8; cursor: not-allowed; }

        /* ── Checkbox & Radio ── */
        input[type="checkbox"], input[type="radio"] {
            width: 1.1rem; height: 1.1rem;
            border: 2px solid #cbd5e1; border-radius: 0.3rem;
            background: #fff; cursor: pointer; accent-color: #16a34a;
            flex-shrink: 0;
        }
        input[type="radio"] { border-radius: 50%; }

        /* ── Badges ── */
        .badge { display: inline-flex; align-items: center; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.7rem; font-weight: 700; }
        .badge-green  { background: #dcfce7; color: #166534; }
        .badge-yellow { background: #fef9c3; color: #854d0e; }
        .badge-red    { background: #fee2e2; color: #991b1b; }
        .badge-blue   { background: #dbeafe; color: #1e40af; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }
        .badge-gray   { background: #f3f4f6; color: #374151; }

        /* ── Table ── */
        .table-wrap { overflow-x: auto; border-radius: 1rem; }
        table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
        thead { background: #f8fafc; }
        th { padding: 0.75rem 1rem; text-align: left; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #64748b; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
        td { padding: 0.875rem 1rem; color: #374151; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tbody tr:hover td { background: #f8fafc; }
        tbody tr:last-child td { border-bottom: none; }

        /* ── Stat card ── */
        .stat-card { background: #fff; border-radius: 1rem; padding: 1.25rem; border: 1px solid #f1f5f9; box-shadow: 0 1px 4px rgba(0,0,0,.04); }

        /* ── Pagination ── */
        .pagination { display: flex; gap: 4px; flex-wrap: wrap; }
        .pagination .page-item .page-link { display: inline-flex; align-items: center; justify-content: center; min-width: 2.1rem; height: 2.1rem; padding: 0 0.6rem; border-radius: .5rem; border: 1.5px solid #e5e7eb; font-size: .8rem; font-weight: 600; color: #374151; background: #fff; text-decoration: none; transition: all .2s; }
        .pagination .page-item.active .page-link { background: #16a34a; border-color: #16a34a; color: #fff; }
        .pagination .page-item .page-link:hover { border-color: #16a34a; color: #16a34a; }
    </style>
    @stack('styles')
</head>
<body x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
<div class="flex h-screen overflow-hidden">

    <!-- ── Sidebar ── -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed lg:static lg:translate-x-0 inset-y-0 left-0 z-50 w-64 bg-slate-900 flex flex-col transition-transform duration-300 shrink-0">

        <div class="flex items-center gap-3 px-5 py-5 border-b border-slate-700/60">
            <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow-md">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <div>
                <span class="text-white font-bold text-lg leading-none">TokoSaya</span>
                <p class="text-slate-400 text-xs mt-0.5">Admin Panel</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-3 space-y-0.5">
            <span class="sidebar-section">Utama</span>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg class="w-4.5 h-4.5 w-[1.125rem] h-[1.125rem]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            <span class="sidebar-section">Toko</span>
            <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <svg class="w-[1.125rem] h-[1.125rem]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Produk
            </a>
            <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <svg class="w-[1.125rem] h-[1.125rem]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Pesanan
                @php $pendingOrders = \App\Models\Order::whereIn('status',['waiting_payment'])->count(); @endphp
                @if($pendingOrders > 0)
                <span class="ml-auto bg-amber-500 text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center leading-none shrink-0">{{ $pendingOrders }}</span>
                @endif
            </a>

            <span class="sidebar-section">Pengguna</span>
            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <svg class="w-[1.125rem] h-[1.125rem]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Pengguna
            </a>

            <span class="sidebar-section">Konten</span>
            <a href="{{ route('admin.reviews.index') }}" class="sidebar-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <svg class="w-[1.125rem] h-[1.125rem]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                Ulasan
                @php $pendingReviews = \App\Models\Review::where('status','pending')->count(); @endphp
                @if($pendingReviews > 0)
                <span class="ml-auto bg-yellow-500 text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center leading-none shrink-0">{{ $pendingReviews }}</span>
                @endif
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                <svg class="w-[1.125rem] h-[1.125rem]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                Testimoni
                @php $pendingTesti = \App\Models\Testimonial::where('status','pending')->count(); @endphp
                @if($pendingTesti > 0)
                <span class="ml-auto bg-blue-500 text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center leading-none shrink-0">{{ $pendingTesti }}</span>
                @endif
            </a>
            <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <svg class="w-[1.125rem] h-[1.125rem]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Laporan
            </a>

            <span class="sidebar-section">Pengaturan</span>
            <a href="{{ route('admin.bank_accounts.index') }}" class="sidebar-link {{ request()->routeIs('admin.bank_accounts.*') ? 'active' : '' }}">
                <svg class="w-[1.125rem] h-[1.125rem]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Rekening Bank
            </a>
        </nav>

        <div class="border-t border-slate-700/60 px-4 py-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-primary-600 rounded-xl flex items-center justify-center text-white font-bold text-sm">{{ substr(auth()->user()->name,0,1) }}</div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                    <p class="text-slate-400 text-xs">Admin</p>
                </div>
                <button onclick="confirmLogout()" class="text-slate-400 hover:text-red-400 transition-colors p-1" title="Logout">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </div>
        </div>
    </aside>

    <div x-show="sidebarOpen && window.innerWidth < 1024" @click="sidebarOpen=false" class="fixed inset-0 z-40 bg-black/50 lg:hidden"></div>

    <!-- ── Main ── -->
    <div class="flex-1 flex flex-col overflow-hidden min-w-0">
        <header class="bg-white border-b border-gray-100 h-16 flex items-center justify-between px-6 sticky top-0 z-30 shadow-sm shrink-0">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen=!sidebarOpen" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-lg font-bold text-gray-800">@yield('title', 'Dashboard')</h1>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="text-sm text-gray-400 hover:text-primary-600 transition-colors flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat Toko
            </a>
        </header>

        <main class="flex-1 overflow-y-auto p-6">
            @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-2 text-sm" x-data x-init="setTimeout(()=>$el.remove(),4000)">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-2 text-sm" x-data x-init="setTimeout(()=>$el.remove(),4000)">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                {{ session('error') }}
            </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

function confirmLogout() {
    Swal.fire({ title:'Logout?', text:'Keluar dari panel admin?', icon:'question', showCancelButton:true, confirmButtonColor:'#16a34a', cancelButtonColor:'#9ca3af', confirmButtonText:'Ya, Logout', cancelButtonText:'Batal' })
    .then(r => { if (r.isConfirmed) document.getElementById('logout-form').submit(); });
}

function confirmDelete(url, name = 'item ini') {
    Swal.fire({ title:'Hapus?', text:`Hapus "${name}"? Tindakan tidak bisa dibatalkan.`, icon:'warning', showCancelButton:true, confirmButtonColor:'#dc2626', cancelButtonColor:'#9ca3af', confirmButtonText:'Ya, Hapus', cancelButtonText:'Batal' })
    .then(r => {
        if (!r.isConfirmed) return;
        fetch(url, { method:'DELETE', headers:{'X-CSRF-TOKEN':csrfToken,'Accept':'application/json'} })
        .then(res=>res.json()).then(data => {
            if (data.success) { Swal.fire({ title:'Terhapus!', text:data.message, icon:'success', timer:1500, showConfirmButton:false }); setTimeout(()=>location.reload(),1600); }
            else Swal.fire('Error', data.message||'Terjadi kesalahan.','error');
        });
    });
}

function showLoading(msg = 'Memproses...') {
    Swal.fire({ title: msg, allowOutsideClick: false, didOpen: () => Swal.showLoading() });
}
</script>
@stack('scripts')
</body>
</html>
