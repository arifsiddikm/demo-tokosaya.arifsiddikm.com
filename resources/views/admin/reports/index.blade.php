@extends('layouts.admin')
@section('title', 'Laporan')
@section('content')
<!-- Filter -->
<div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6 shadow-sm">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ $dateFrom }}">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ $dateTo }}">
        </div>
        <button type="submit" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
            Filter
        </button>
        <a href="{{ route('admin.reports.pdf', ['date_from'=>$dateFrom,'date_to'=>$dateTo]) }}" class="btn-danger">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Export PDF
        </a>
        <a href="{{ route('admin.reports.excel', ['date_from'=>$dateFrom,'date_to'=>$dateTo]) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-5 rounded-xl transition-all inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Export Excel
        </a>
    </form>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    @php $statItems = [
        ['Total Pesanan', $stats['total_orders'], '🛒', 'blue'],
        ['Total Pendapatan', 'Rp '.number_format($stats['total_revenue'],0,',','.'), '💰', 'green'],
        ['Sudah Dibayar', $stats['total_paid'], '✅', 'emerald'],
        ['Pending', $stats['total_pending'], '⏳', 'yellow'],
        ['Dibatalkan', $stats['total_cancelled'], '❌', 'red'],
    ]; @endphp
    @foreach($statItems as $s)
    <div class="stat-card text-center">
        <div class="text-2xl mb-1">{{ $s[0] }}</div>
        <div class="text-xl font-extrabold text-gray-900">{{ $s[1] }}</div>
        <div class="text-xs text-gray-500 mt-0.5">{{ $s[0] }}</div>
    </div>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-50">
        <h3 class="font-bold text-gray-900">Laporan Pesanan: {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }} — {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}</h3>
    </div>
    <div class="table-wrap rounded-none border-0">
        <table>
            <thead><tr><th>No. Pesanan</th><th>Pembeli</th><th>Email</th><th>Total</th><th>Metode</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
            @forelse($orders as $order)
            <tr>
                <td><a href="{{ route('admin.orders.show', $order->id) }}" class="text-primary-600 font-bold hover:underline text-xs">{{ $order->order_number }}</a></td>
                <td class="font-medium text-sm">{{ $order->buyer_name }}</td>
                <td class="text-xs text-gray-500">{{ $order->buyer_email }}</td>
                <td class="font-bold">Rp {{ number_format($order->total,0,',','.') }}</td>
                <td><span class="{{ $order->payment_method==='bank_transfer'?'badge-blue':'badge-purple' }}">{{ $order->payment_method==='bank_transfer'?'Transfer':'Midtrans' }}</span></td>
                <td>
                    @php $bc=match($order->status){'completed'=>'badge-green','paid'=>'badge-blue','waiting_payment'=>'badge-yellow','cancelled'=>'badge-red',default=>'badge-gray'}; @endphp
                    <span class="{{ $bc }}">{{ $order->status_label }}</span>
                </td>
                <td class="text-xs text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-10 text-gray-400">Tidak ada data untuk periode ini</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
