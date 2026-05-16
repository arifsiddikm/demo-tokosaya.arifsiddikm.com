@extends('layouts.admin')
@section('title', 'Detail Pesanan #'.$order->order_number)
@section('content')

<div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('admin.orders.index') }}" class="btn-outline btn-sm">
        <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali
    </a>
    <div>
        <h2 style="font-size:1.0625rem;font-weight:800;color:#111827;">{{ $order->order_number }}</h2>
        <div style="margin-top:.25rem;">
            @php $bc=match($order->status){'completed'=>'badge-green','paid'=>'badge-blue','waiting_payment'=>'badge-yellow','cancelled'=>'badge-red',default=>'badge-gray'}; @endphp
            <span class="{{ $bc }}" id="order-status-badge">{{ $order->status_label }}</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2" style="display:flex;flex-direction:column;gap:1.25rem;">

        {{-- Items --}}
        <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.04);">
            <div style="padding:1rem 1.5rem;border-bottom:1px solid #f8fafc;font-weight:800;color:#111827;font-size:.95rem;">Item Pesanan</div>
            <table>
                <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        <p style="font-weight:600;font-size:.875rem;color:#111827;">{{ $item->product_name }}</p>
                        @if($item->product)
                        <p style="font-size:.75rem;color:#9ca3af;">{{ $item->product->category->name ?? '' }}</p>
                        @endif
                    </td>
                    <td style="font-size:.875rem;">Rp {{ number_format($item->price,0,',','.') }}</td>
                    <td><span style="font-weight:700;font-size:.875rem;">{{ $item->quantity }}</span></td>
                    <td style="font-weight:700;color:#16a34a;font-size:.875rem;">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
                </tr>
                @endforeach
                <tr style="background:#f8fafc;">
                    <td colspan="3" style="text-align:right;font-weight:700;color:#374151;font-size:.875rem;padding-right:1rem;">Total Pembayaran</td>
                    <td style="font-weight:900;color:#16a34a;font-size:1rem;">{{ $order->formatted_total }}</td>
                </tr>
                </tbody>
            </table>
        </div>

        {{-- Payment --}}
        @if($order->payment)
        <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:1.5rem;box-shadow:0 1px 4px rgba(0,0,0,.04);">
            <h3 style="font-weight:800;color:#111827;margin-bottom:1.25rem;font-size:.95rem;">Informasi Pembayaran</h3>

            <div class="grid grid-cols-2 gap-4" style="margin-bottom:1.25rem;">
                <div style="background:#f8fafc;border-radius:.75rem;padding:.875rem;">
                    <p style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af;margin-bottom:.25rem;">Metode</p>
                    <p style="font-weight:700;font-size:.9rem;color:#111827;">{{ $order->payment->method==='bank_transfer'?'Transfer Bank':'Midtrans' }}</p>
                </div>
                <div style="background:#f8fafc;border-radius:.75rem;padding:.875rem;">
                    <p style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af;margin-bottom:.25rem;">Status Pembayaran</p>
                    @php $pc=match($order->payment->status){'confirmed'=>'badge-green','uploaded'=>'badge-yellow','failed'=>'badge-red',default=>'badge-gray'}; @endphp
                    <span class="{{ $pc }}">{{ match($order->payment->status){'confirmed'=>'Dikonfirmasi','uploaded'=>'Bukti Diupload','pending'=>'Menunggu',default=>ucfirst($order->payment->status)} }}</span>
                </div>
                @if($order->payment->bank_name)
                <div style="background:#f8fafc;border-radius:.75rem;padding:.875rem;">
                    <p style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af;margin-bottom:.25rem;">Bank</p>
                    <p style="font-weight:700;font-size:.9rem;color:#111827;">{{ $order->payment->bank_name }}</p>
                </div>
                <div style="background:#f8fafc;border-radius:.75rem;padding:.875rem;">
                    <p style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af;margin-bottom:.25rem;">No. Rekening</p>
                    <p style="font-weight:700;font-size:.9rem;color:#111827;">{{ $order->payment->bank_account }}</p>
                </div>
                @endif
            </div>

            @if($order->payment->proof_image)
            <div style="margin-bottom:1.25rem;">
                <p style="font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.625rem;">📸 Bukti Transfer:</p>
                <img src="{{ Storage::url($order->payment->proof_image) }}" style="max-width:18rem;border-radius:.875rem;border:1.5px solid #e5e7eb;" alt="Bukti Transfer">
            </div>
            @endif

            {{-- Confirm Payment Action --}}
            @if(in_array($order->status, ['pending','waiting_payment']))
            <div style="border-top:1.5px solid #f1f5f9;padding-top:1.25rem;" x-data="{ showUpload: false }">
                <h4 style="font-weight:800;color:#111827;margin-bottom:.5rem;font-size:.9rem;">✅ Konfirmasi Pembayaran</h4>
                <p style="font-size:.8rem;color:#6b7280;margin-bottom:1rem;">
                    Setelah dikonfirmasi, pesanan langsung diselesaikan dan <strong>semua file produk otomatis dikirim ke email pembeli</strong>: <strong style="color:#16a34a;">{{ $order->buyer_email }}</strong>
                </p>

                <label style="display:flex;align-items:center;gap:.625rem;cursor:pointer;margin-bottom:.875rem;">
                    <input type="checkbox" x-model="showUpload">
                    <span style="font-size:.875rem;font-weight:600;color:#374151;">Upload bukti dari admin (opsional)</span>
                </label>
                <div x-show="showUpload" x-transition style="margin-bottom:.875rem;">
                    <input type="file" id="adminProofFile" accept="image/*">
                </div>

                <div style="margin-bottom:1rem;">
                    <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Catatan Admin (opsional)</label>
                    <textarea id="adminNotes" rows="2" placeholder="Misal: Transfer valid, pembayaran diterima..."></textarea>
                </div>

                <button onclick="confirmPaymentDetail({{ $order->id }}, this)" id="confirm-pay-btn" class="btn-success">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    Konfirmasi & Kirim Produk ke Email
                </button>

                <div id="confirm-loading-badge" style="display:none;margin-top:.875rem;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.75rem;padding:.875rem;">
                    <div style="display:flex;align-items:center;gap:.5rem;font-size:.8rem;color:#166534;font-weight:600;">
                        <svg style="width:1rem;height:1rem;" class="spin-anim" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Mengkonfirmasi & mengirim semua file produk ke email pembeli... Harap tunggu.
                    </div>
                </div>
            </div>
            @endif

            {{-- Complete Order fallback (hanya untuk pesanan status 'paid' yang belum completed, misal dari Midtrans) --}}
            @if($order->status === 'paid')
            <div style="border-top:1.5px solid #f1f5f9;padding-top:1.25rem;">
                <h4 style="font-weight:800;color:#111827;margin-bottom:.5rem;font-size:.9rem;">🚀 Kirim Produk Manual</h4>
                <p style="font-size:.8rem;color:#6b7280;margin-bottom:1rem;">Pesanan sudah dibayar via Midtrans. Klik untuk mengirim ulang file produk ke email pembeli.</p>

                <button onclick="completeOrderDetail({{ $order->id }}, this)" id="complete-order-btn" class="btn-primary">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Kirim Ulang Produk ke Email
                </button>

                <div id="complete-loading-badge" style="display:none;margin-top:.875rem;background:#fefce8;border:1px solid #fde68a;border-radius:.75rem;padding:.875rem;">
                    <div style="display:flex;align-items:center;gap:.5rem;font-size:.8rem;color:#854d0e;font-weight:600;">
                        <svg style="width:1rem;height:1rem;" class="spin-anim" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Mengirim file produk ke email pembeli... Harap tunggu.
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif
    </div>

    {{-- Right Panel --}}
    <div style="display:flex;flex-direction:column;gap:1.25rem;">

        {{-- Buyer Info --}}
        <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:1.25rem;box-shadow:0 1px 4px rgba(0,0,0,.04);">
            <h3 style="font-weight:800;color:#111827;margin-bottom:1rem;font-size:.9rem;">👤 Info Pembeli</h3>
            <div style="display:flex;flex-direction:column;gap:.75rem;font-size:.875rem;">
                <div><p style="font-size:.7rem;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">Nama</p><p style="font-weight:600;color:#111827;">{{ $order->buyer_name }}</p></div>
                <div><p style="font-size:.7rem;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">Email</p><p style="font-weight:600;color:#111827;">{{ $order->buyer_email }}</p></div>
                @if($order->buyer_phone)<div><p style="font-size:.7rem;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">Telepon</p><p style="font-weight:600;color:#111827;">{{ $order->buyer_phone }}</p></div>@endif
                <div><p style="font-size:.7rem;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">Tanggal Pesanan</p><p style="font-weight:600;color:#111827;">{{ $order->created_at->format('d M Y H:i') }}</p></div>
                @if($order->paid_at)<div><p style="font-size:.7rem;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">Dibayar</p><p style="font-weight:600;color:#16a34a;">{{ $order->paid_at->format('d M Y H:i') }}</p></div>@endif
            </div>
        </div>

        {{-- Update Status --}}
        <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:1.25rem;box-shadow:0 1px 4px rgba(0,0,0,.04);">
            <h3 style="font-weight:800;color:#111827;margin-bottom:.875rem;font-size:.9rem;">🔄 Ubah Status Manual</h3>
            <select id="statusSelect" style="margin-bottom:.875rem;">
                @foreach(['pending'=>'Pending','waiting_payment'=>'Menunggu Konfirmasi','paid'=>'Dibayar','processing'=>'Diproses','completed'=>'Selesai','cancelled'=>'Dibatalkan','refund'=>'Refund'] as $v=>$l)
                <option value="{{ $v }}" {{ $order->status===$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
            <button onclick="updateOrderStatus({{ $order->id }})" class="btn-outline" style="width:100%;justify-content:center;font-size:.875rem;">
                Perbarui Status
            </button>
        </div>

        {{-- WhatsApp Quick --}}
        @if($order->buyer_phone)
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$order->buyer_phone) }}?text=Halo+{{ urlencode($order->buyer_name) }},+pesanan+%23{{ $order->order_number }}+sudah+diproses."
            target="_blank" class="btn-primary" style="width:100%;justify-content:center;background:#16a34a;">
            <svg style="width:1rem;height:1rem;" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Hubungi Pembeli
        </a>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmPaymentDetail(orderId, btn) {
    Swal.fire({
        title: 'Konfirmasi Pembayaran?',
        text: 'Pembayaran akan dikonfirmasi dan email notifikasi dikirim ke pembeli.',
        icon: 'question', showCancelButton: true,
        confirmButtonColor: '#059669', cancelButtonColor: '#9ca3af',
        confirmButtonText: 'Ya, Konfirmasi', cancelButtonText: 'Batal'
    }).then(result => {
        if (!result.isConfirmed) return;

        btn.disabled = true;
        btn.innerHTML = '<svg style="width:1rem;height:1rem;" class="spin-anim" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Memproses...';
        document.getElementById('confirm-loading-badge').style.display = 'block';

        const fd = new FormData();
        fd.append('_token', csrfToken);
        fd.append('admin_notes', document.getElementById('adminNotes')?.value || '');
        const proof = document.getElementById('adminProofFile');
        if (proof && proof.files[0]) fd.append('proof_image', proof.files[0]);

        fetch('/admin/orders/' + orderId + '/confirm-payment', { method: 'POST', body: fd })
        .then(r => r.json()).then(data => {
            document.getElementById('confirm-loading-badge').style.display = 'none';
            if (data.success) {
                Swal.fire({ icon: 'success', title: '✅ Berhasil!', text: data.message, timer: 2000, showConfirmButton: false });
                setTimeout(() => location.reload(), 2100);
            } else {
                Swal.fire('Error', data.message, 'error');
                btn.disabled = false;
                btn.innerHTML = '<svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Konfirmasi Pembayaran';
            }
        });
    });
}

function completeOrderDetail(orderId, btn) {
    Swal.fire({
        title: 'Selesaikan Pesanan?',
        html: '<p style="color:#6b7280;font-size:.875rem;">File digital akan dikirim ke email pembeli. Tindakan ini tidak bisa dibatalkan.</p>',
        icon: 'warning', showCancelButton: true,
        confirmButtonColor: '#16a34a', cancelButtonColor: '#9ca3af',
        confirmButtonText: 'Ya, Selesaikan & Kirim', cancelButtonText: 'Batal'
    }).then(result => {
        if (!result.isConfirmed) return;

        btn.disabled = true;
        btn.innerHTML = '<svg style="width:1rem;height:1rem;" class="spin-anim" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Mengirim...';
        document.getElementById('complete-loading-badge').style.display = 'block';

        fetch('/admin/orders/' + orderId + '/complete', {
            method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        })
        .then(r => r.json()).then(data => {
            document.getElementById('complete-loading-badge').style.display = 'none';
            if (data.success) {
                Swal.fire({ icon: 'success', title: '🎉 Selesai!', text: data.message });
                setTimeout(() => location.reload(), 2000);
            } else {
                Swal.fire('Error', data.message, 'error');
                btn.disabled = false;
                btn.innerHTML = '<svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> Selesaikan & Kirim Produk ke Email';
            }
        });
    });
}

function updateOrderStatus(orderId) {
    const status = document.getElementById('statusSelect').value;
    Swal.fire({ title:'Ubah Status?', text:'Status pesanan akan diperbarui.', icon:'question', showCancelButton:true, confirmButtonColor:'#16a34a', confirmButtonText:'Ya, Ubah' })
    .then(result => {
        if (!result.isConfirmed) return;
        fetch('/admin/orders/' + orderId + '/status', {
            method:'PUT', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrfToken,'Accept':'application/json'},
            body:JSON.stringify({ status })
        }).then(r=>r.json()).then(data => {
            if (data.success) { Swal.fire({ toast:true, position:'top-end', icon:'success', title:data.message, showConfirmButton:false, timer:1500 }); setTimeout(()=>location.reload(),1600); }
            else Swal.fire('Error', data.message,'error');
        });
    });
}
</script>
<style>.spin-anim{animation:spin 1s linear infinite;}@keyframes spin{to{transform:rotate(360deg);}}</style>
@endpush
