@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    @php $statCards = [
        ['label'=>'Total Pesanan','value'=>number_format($stats['total_orders']),'icon'=>'🛒','color'=>'blue','sub'=>$stats['pending_orders'].' menunggu'],
        ['label'=>'Total Pendapatan','value'=>'Rp '.number_format($stats['total_revenue'],0,',','.'),'icon'=>'💰','color'=>'green','sub'=>$stats['completed_orders'].' selesai'],
        ['label'=>'Produk Aktif','value'=>number_format($stats['total_products']),'icon'=>'📦','color'=>'purple','sub'=>'produk tersedia'],
        ['label'=>'Total Pembeli','value'=>number_format($stats['total_users']),'icon'=>'👥','color'=>'orange','sub'=>'pengguna terdaftar'],
    ]; @endphp
    @foreach($statCards as $s)
    <div class="stat-card">
        <div class="flex items-start justify-between mb-3">
            <div class="text-3xl">{{ $s['icon'] }}</div>
            @if($loop->first && $stats['pending_orders'] > 0)
            <span class="bg-red-100 text-red-700 text-xs font-bold px-2.5 py-1 rounded-full">{{ $stats['pending_orders'] }} pending</span>
            @endif
        </div>
        <p class="text-2xl font-extrabold text-gray-900">{{ $s['value'] }}</p>
        <p class="text-sm text-gray-500 mt-0.5">{{ $s['label'] }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $s['sub'] }}</p>
    </div>
    @endforeach
</div>

<!-- Alert Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <a href="{{ route('admin.orders.index', ['status'=>'waiting_payment']) }}" class="flex items-center gap-4 bg-orange-50 border border-orange-200 rounded-2xl p-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-2xl shrink-0">⏳</div>
        <div>
            <p class="text-2xl font-extrabold text-orange-700">{{ $stats['pending_orders'] }}</p>
            <p class="text-sm text-orange-600 font-medium">Pesanan Menunggu Konfirmasi</p>
        </div>
    </a>
    <a href="{{ route('admin.reviews.index', ['status'=>'pending']) }}" class="flex items-center gap-4 bg-yellow-50 border border-yellow-200 rounded-2xl p-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center text-2xl shrink-0">⭐</div>
        <div>
            <p class="text-2xl font-extrabold text-yellow-700">{{ $stats['pending_reviews'] }}</p>
            <p class="text-sm text-yellow-600 font-medium">Ulasan Menunggu Approval</p>
        </div>
    </a>
    <a href="{{ route('admin.testimonials.index', ['status'=>'pending']) }}" class="flex items-center gap-4 bg-blue-50 border border-blue-200 rounded-2xl p-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-2xl shrink-0">💬</div>
        <div>
            <p class="text-2xl font-extrabold text-blue-700">{{ $stats['pending_testimonials'] }}</p>
            <p class="text-sm text-blue-600 font-medium">Testimoni Menunggu Approval</p>
        </div>
    </a>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Revenue Chart -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-5">Pendapatan 6 Bulan Terakhir</h3>
        <canvas id="revenueChart" height="100"></canvas>
    </div>
    <!-- Order Status -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-5">Status Pesanan</h3>
        <canvas id="statusChart" height="200"></canvas>
    </div>
</div>

<!-- Tables -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
            <h3 class="font-bold text-gray-900">Pesanan Terbaru</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-primary-600 font-semibold hover:underline">Lihat Semua</a>
        </div>
        <div class="table-wrap rounded-none border-0">
            <table>
                <thead><tr><th>No. Pesanan</th><th>Pembeli</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order->id) }}" class="text-primary-600 font-semibold hover:underline text-xs">{{ $order->order_number }}</a></td>
                    <td>
                        <p class="font-medium">{{ $order->buyer_name }}</p>
                        <p class="text-xs text-gray-400">{{ $order->buyer_email }}</p>
                    </td>
                    <td class="font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td>
                        @php $badgeClass = match($order->status) { 'completed'=>'badge-green','paid'=>'badge-blue','waiting_payment'=>'badge-yellow','cancelled'=>'badge-red',default=>'badge-gray' }; @endphp
                        <span class="{{ $badgeClass }}">{{ $order->status_label }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-8 text-gray-400">Belum ada pesanan</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Products -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
            <h3 class="font-bold text-gray-900">Produk Terlaris</h3>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-primary-600 font-semibold hover:underline">Kelola Produk</a>
        </div>
        <div class="table-wrap rounded-none border-0">
            <table>
                <thead><tr><th>Produk</th><th>Terjual</th><th>Harga</th></tr></thead>
                <tbody>
                @forelse($topProducts as $product)
                <tr>
                    <td>
                        <p class="font-medium">{{ $product->name }}</p>
                        <p class="text-xs text-gray-400">{{ $product->category->name }}</p>
                    </td>
                    <td><span class="badge-green">{{ $product->sold_total ?? 0 }} terjual</span></td>
                    <td class="font-semibold text-primary-600">Rp {{ number_format($product->price_sale ?? $product->price, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center py-8 text-gray-400">Belum ada data</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Revenue Chart
const revenueData = @json($monthlyRevenue);
const monthNames = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const labels = revenueData.map(d => monthNames[d.month-1] + ' ' + d.year);
const values = revenueData.map(d => d.total);

new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: labels.length ? labels : ['Belum ada data'],
        datasets: [{ label: 'Pendapatan (Rp)', data: values.length ? values : [0],
            backgroundColor: 'rgba(22,163,74,0.15)', borderColor: '#16a34a', borderWidth: 2,
            borderRadius: 8, fill: true }]
    },
    options: { responsive:true, plugins:{ legend:{ display:false } },
        scales: { y:{ beginAtZero:true, grid:{ color:'#f3f4f6' }, ticks:{ callback: v => 'Rp '+v.toLocaleString('id-ID') } }, x:{ grid:{ display:false } } } }
});

// Status Chart
const statusData = @json($orderStatusData);
const statusLabels = Object.keys(statusData).map(k => k.replace(/_/g,' '));
const statusValues = Object.values(statusData).map(v => v.count);
const statusColors = ['#f59e0b','#3b82f6','#22c55e','#8b5cf6','#ef4444','#14b8a6','#f97316'];

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: { labels: statusLabels.length ? statusLabels : ['Belum ada'], datasets:[{ data: statusValues.length ? statusValues : [1], backgroundColor: statusColors, borderWidth:0 }] },
    options: { responsive:true, cutout:'65%', plugins:{ legend:{ position:'bottom', labels:{ padding:12, font:{size:11} } } } }
});
</script>
@endpush
