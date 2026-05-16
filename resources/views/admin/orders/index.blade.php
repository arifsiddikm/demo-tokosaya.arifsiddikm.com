@extends('layouts.admin')
@section('title', 'Manajemen Pesanan')
@section('content')

{{-- Filter --}}
<div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:1.25rem;margin-bottom:1.5rem;box-shadow:0 1px 4px rgba(0,0,0,.04);">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap gap-3 items-end">
        <div style="flex:1;min-width:200px;">
            <label style="display:block;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#6b7280;margin-bottom:.375rem;">Cari Pesanan</label>
            <input type="search" name="search" placeholder="No. pesanan / nama / email..." value="{{ request('search') }}">
        </div>
        <div>
            <label style="display:block;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#6b7280;margin-bottom:.375rem;">Status</label>
            <select name="status">
                <option value="">Semua Status</option>
                @foreach(['pending'=>'Pending','waiting_payment'=>'Menunggu Konfirmasi','paid'=>'Dibayar','processing'=>'Diproses','completed'=>'Selesai','cancelled'=>'Dibatalkan'] as $v=>$l)
                <option value="{{ $v }}" {{ request('status')===$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="display:block;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#6b7280;margin-bottom:.375rem;">Metode</label>
            <select name="method">
                <option value="">Semua Metode</option>
                <option value="bank_transfer" {{ request('method')==='bank_transfer'?'selected':'' }}>Transfer Bank</option>
                <option value="midtrans" {{ request('method')==='midtrans'?'selected':'' }}>Midtrans</option>
            </select>
        </div>
        <button type="submit" class="btn-primary btn-sm">
            <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            Filter
        </button>
        @if(request()->hasAny(['search','status','method']))
        <a href="{{ route('admin.orders.index') }}" class="btn-outline btn-sm">Reset</a>
        @endif
    </form>
</div>

<div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.04);">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.5rem;border-bottom:1px solid #f8fafc;">
        <h3 style="font-weight:800;color:#111827;font-size:.95rem;">
            Daftar Pesanan
            <span style="font-weight:500;color:#9ca3af;font-size:.8rem;margin-left:.25rem;">({{ $orders->total() }})</span>
        </h3>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pembeli</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($orders as $order)
            <tr id="order-row-{{ $order->id }}">
                <td>
                    <a href="{{ route('admin.orders.show', $order->id) }}" style="color:#16a34a;font-weight:700;font-size:.8rem;text-decoration:none;"
                        onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                        {{ $order->order_number }}
                    </a>
                </td>
                <td>
                    <p style="font-weight:600;font-size:.875rem;color:#111827;">{{ $order->buyer_name }}</p>
                    <p style="font-size:.75rem;color:#9ca3af;">{{ $order->buyer_email }}</p>
                </td>
                <td style="font-weight:700;font-size:.875rem;">Rp {{ number_format($order->total,0,',','.') }}</td>
                <td>
                    <span class="{{ $order->payment_method==='bank_transfer'?'badge-blue':'badge-purple' }}">
                        {{ $order->payment_method==='bank_transfer'?'Transfer':'Midtrans' }}
                    </span>
                </td>
                <td>
                    @php $bc=match($order->status){'completed'=>'badge-green','paid'=>'badge-blue','waiting_payment'=>'badge-yellow','cancelled'=>'badge-red',default=>'badge-gray'}; @endphp
                    <span class="{{ $bc }}" id="status-badge-{{ $order->id }}">{{ $order->status_label }}</span>
                </td>
                <td style="font-size:.78rem;color:#6b7280;white-space:nowrap;">{{ $order->created_at->format('d M Y H:i') }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-outline btn-sm">Detail</a>
                        @if(in_array($order->status, ['pending','waiting_payment']))
                        <button onclick="quickConfirmPayment({{ $order->id }}, this)" id="confirm-btn-{{ $order->id }}"
                            class="btn-success btn-sm" title="Konfirmasi & Kirim Produk">
                            <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Konfirmasi & Kirim
                        </button>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;padding:3rem;color:#9ca3af;">Tidak ada pesanan</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:1rem 1.5rem;">{{ $orders->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
function quickConfirmPayment(orderId, btn) {
    Swal.fire({
        title: 'Konfirmasi Pembayaran?',
        html: '<p style="color:#6b7280;font-size:.875rem;">Pembayaran akan dikonfirmasi dan <strong>semua file produk langsung dikirim ke email pembeli</strong>.</p>',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#059669',
        cancelButtonColor: '#9ca3af',
        confirmButtonText: 'Ya, Konfirmasi & Kirim',
        cancelButtonText: 'Batal'
    }).then(result => {
        if (!result.isConfirmed) return;

        // Loading state on button
        const original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<svg style="width:.875rem;height:.875rem;" class="spin-anim" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Memproses...';

        // Show global loading (email takes time)
        Swal.fire({ title: 'Mengkonfirmasi...', html: '<p style="color:#6b7280;font-size:.875rem;">Mengkonfirmasi pembayaran & mengirim semua file produk ke email pembeli...</p>', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        const fd = new FormData();
        fd.append('_token', csrfToken);

        fetch('/admin/orders/' + orderId + '/confirm-payment', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message, timer: 2000, showConfirmButton: false });
                // Update badge in row
                const badge = document.getElementById('status-badge-' + orderId);
                if (badge) { badge.className = 'badge badge-blue'; badge.textContent = 'Dibayar'; }
                btn.remove();
            } else {
                Swal.fire('Error', data.message || 'Terjadi kesalahan.', 'error');
                btn.innerHTML = original;
                btn.disabled = false;
            }
        })
        .catch(() => {
            Swal.fire('Error', 'Gagal terhubung ke server.', 'error');
            btn.innerHTML = original;
            btn.disabled = false;
        });
    });
}

function quickCompleteOrder(orderId, btn) {
    Swal.fire({
        title: 'Selesaikan Pesanan?',
        html: '<p style="color:#6b7280;font-size:.875rem;">Produk digital akan dikirim ke email pembeli. Tindakan ini tidak bisa dibatalkan.</p>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#9ca3af',
        confirmButtonText: 'Ya, Kirim Produk',
        cancelButtonText: 'Batal'
    }).then(result => {
        if (!result.isConfirmed) return;

        const original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<svg style="width:.875rem;height:.875rem;" class="spin-anim" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Mengirim...';

        Swal.fire({ title: 'Mengirim Produk...', html: '<p style="color:#6b7280;font-size:.875rem;">Mengirim file digital ke email pembeli. Harap tunggu...</p>', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        fetch('/admin/orders/' + orderId + '/complete', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                Swal.fire({ icon: 'success', title: '🎉 Selesai!', text: data.message, timer: 2500, showConfirmButton: false });
                const badge = document.getElementById('status-badge-' + orderId);
                if (badge) { badge.className = 'badge badge-green'; badge.textContent = 'Selesai'; }
                btn.remove();
            } else {
                Swal.fire('Error', data.message, 'error');
                btn.innerHTML = original; btn.disabled = false;
            }
        })
        .catch(() => {
            Swal.fire('Error', 'Gagal terhubung ke server.', 'error');
            btn.innerHTML = original; btn.disabled = false;
        });
    });
}
</script>
<style>.spin-anim{animation:spin 1s linear infinite;}@keyframes spin{to{transform:rotate(360deg);}}</style>
@endpush
