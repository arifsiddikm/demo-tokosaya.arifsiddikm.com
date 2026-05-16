<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; color: #1a202c; }
    .header { background: #16a34a; color: white; padding: 16px 20px; margin-bottom: 20px; }
    .header h1 { margin: 0; font-size: 18px; }
    .header p { margin: 4px 0 0; font-size: 11px; opacity: 0.8; }
    .stats { display: flex; gap: 12px; margin-bottom: 20px; }
    .stat { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 8px 12px; flex: 1; text-align: center; }
    .stat .val { font-size: 15px; font-weight: 700; color: #16a34a; }
    .stat .lbl { font-size: 9px; color: #6b7280; margin-top: 2px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f9fafb; padding: 7px 8px; text-align: left; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; border-bottom: 2px solid #e5e7eb; }
    td { padding: 7px 8px; border-bottom: 1px solid #f3f4f6; font-size: 10px; }
    tr:nth-child(even) td { background: #f9fafb; }
    .badge { padding: 2px 7px; border-radius: 20px; font-size: 8px; font-weight: 700; }
    .badge-green { background: #dcfce7; color: #166534; }
    .badge-yellow { background: #fef9c3; color: #854d0e; }
    .badge-red { background: #fee2e2; color: #991b1b; }
    .badge-blue { background: #dbeafe; color: #1e40af; }
    .footer { margin-top: 20px; text-align: center; font-size: 9px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 10px; }
</style>
</head>
<body>
<div class="header">
    <h1>🛍️ TokoSaya — Laporan Transaksi</h1>
    <p>Periode: {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }} | Dicetak: {{ now()->format('d M Y H:i') }}</p>
</div>

<div class="stats">
    <div class="stat"><div class="val">{{ $stats['total_orders'] }}</div><div class="lbl">Total Pesanan</div></div>
    <div class="stat"><div class="val">Rp {{ number_format($stats['total_revenue'],0,',','.') }}</div><div class="lbl">Total Pendapatan</div></div>
</div>

<table>
    <thead>
        <tr><th>No. Pesanan</th><th>Pembeli</th><th>Email</th><th>Total</th><th>Metode</th><th>Status</th><th>Tanggal</th></tr>
    </thead>
    <tbody>
    @foreach($orders as $order)
    <tr>
        <td><strong>{{ $order->order_number }}</strong></td>
        <td>{{ $order->buyer_name }}</td>
        <td>{{ $order->buyer_email }}</td>
        <td><strong>Rp {{ number_format($order->total,0,',','.') }}</strong></td>
        <td>{{ $order->payment_method==='bank_transfer'?'Transfer Bank':'Midtrans' }}</td>
        <td>
            @php $cls=match($order->status){'completed'=>'badge-green','paid'=>'badge-blue','waiting_payment'=>'badge-yellow','cancelled'=>'badge-red',default=>'badge-gray'}; @endphp
            <span class="badge {{ $cls }}">{{ $order->status_label }}</span>
        </td>
        <td>{{ $order->created_at->format('d/m/Y') }}</td>
    </tr>
    @endforeach
    </tbody>
</table>

<div class="footer">Laporan ini digenerate otomatis oleh sistem TokoSaya — © {{ date('Y') }}</div>
</body>
</html>
