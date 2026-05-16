@extends('layouts.admin')
@section('title', 'Manajemen Pengguna')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('admin.users.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah User
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6 shadow-sm">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[180px]">
            <input type="search" name="search" placeholder="Cari nama atau email..." value="{{ request('search') }}">
        </div>
        <div>
            <select name="role" onchange="this.form.submit()">
                <option value="">Semua Role</option>
                <option value="user" {{ request('role')==='user'?'selected':'' }}>User</option>
                <option value="admin" {{ request('role')==='admin'?'selected':'' }}>Admin</option>
            </select>
        </div>
        <button type="submit" class="btn-primary">Filter</button>
        @if(request()->hasAny(['search','role']))<a href="{{ route('admin.users.index') }}" class="btn-outline">Reset</a>@endif
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="table-wrap rounded-none border-0">
        <table>
            <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Role</th><th>Status</th><th>Bergabung</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-primary-100 text-primary-700 rounded-full flex items-center justify-center font-bold text-sm shrink-0">{{ substr($user->name,0,1) }}</div>
                        <p class="font-semibold text-sm">{{ $user->name }}</p>
                    </div>
                </td>
                <td class="text-sm text-gray-600">{{ $user->email }}</td>
                <td class="text-sm text-gray-500">{{ $user->phone ?? '-' }}</td>
                <td><span class="{{ $user->role==='admin'?'badge-blue':'badge-gray' }}">{{ ucfirst($user->role) }}</span></td>
                <td><span class="{{ $user->is_active?'badge-green':'badge-red' }}">{{ $user->is_active?'Aktif':'Nonaktif' }}</span></td>
                <td class="text-xs text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-outline py-1.5 px-3 text-xs">Edit</a>
                        @if($user->id !== auth()->id())
                        <button onclick="confirmDelete('{{ route('admin.users.destroy', $user->id) }}', '{{ $user->name }}')" class="btn-danger py-1.5 px-3 text-xs">Hapus</button>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-10 text-gray-400">Tidak ada pengguna</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4">{{ $users->links() }}</div>
</div>
@endsection
