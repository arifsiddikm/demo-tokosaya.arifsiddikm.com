@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">👋 Halo, {{ $user->name }}!</h1>

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="card p-5 text-center">
            <p class="text-3xl font-extrabold text-primary-600">{{ $totalOrders }}</p>
            <p class="text-sm text-gray-500 mt-1">Total Pesanan</p>
        </div>
        <div class="card p-5 text-center">
            <p class="text-3xl font-extrabold text-green-600">{{ $completedOrders }}</p>
            <p class="text-sm text-gray-500 mt-1">Selesai</p>
        </div>
        <div class="card p-5 text-center">
            <p class="text-3xl font-extrabold text-yellow-600">{{ $pendingOrders }}</p>
            <p class="text-sm text-gray-500 mt-1">Menunggu</p>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
            <h2 class="font-bold text-gray-900">Pesanan Terbaru</h2>
            <a href="{{ route('user.orders.index') }}" class="text-sm text-primary-600 font-semibold hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No. Pesanan</th><th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Total</th><th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th><th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th><th class="px-5 py-3"></th></tr></thead>
                <tbody>
                @forelse($recentOrders as $order)
                <tr class="border-t border-gray-50 hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4 font-bold text-primary-600 text-xs">{{ $order->order_number }}</td>
                    <td class="px-5 py-4 font-semibold">{{ $order->formatted_total }}</td>
                    <td class="px-5 py-4">
                        @php $bc=match($order->status){'completed'=>'badge-green','paid'=>'badge-blue','waiting_payment'=>'badge-yellow','cancelled'=>'badge-red',default=>'badge-gray'}; @endphp
                        <span class="{{ $bc }}">{{ $order->status_label }}</span>
                    </td>
                    <td class="px-5 py-4 text-xs text-gray-500">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4"><a href="{{ route('user.orders.show', $order->id) }}" class="text-xs text-primary-600 hover:underline">Detail</a></td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">Belum ada pesanan</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
