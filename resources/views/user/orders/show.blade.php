@extends('layouts.app')
@section('title', 'Detail Pesanan #'.$order->order_number)
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.75rem;flex-wrap:wrap;">
        <a href="{{ route('user.orders.index') }}" style="display:flex;align-items:center;justify-content:center;width:2.25rem;height:2.25rem;background:#fff;border:1.5px solid #e5e7eb;border-radius:.625rem;color:#6b7280;text-decoration:none;transition:all .2s;"
            onmouseover="this.style.borderColor='#16a34a';this.style.color='#16a34a'" onmouseout="this.style.borderColor='#e5e7eb';this.style.color='#6b7280'">
            <svg style="width:1.125rem;height:1.125rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 style="font-size:1.25rem;font-weight:800;color:#111827;">{{ $order->order_number }}</h1>
            @php $bc=match($order->status){'completed'=>'badge-green','paid'=>'badge-blue','waiting_payment'=>'badge-yellow','cancelled'=>'badge-red',default=>'badge-gray'}; @endphp
            <div style="margin-top:.25rem;display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;">
                <span class="{{ $bc }}">{{ $order->status_label }}</span>
                <span style="font-size:.78rem;color:#9ca3af;">{{ $order->created_at->format('d M Y H:i') }}</span>
            </div>
        </div>
    </div>

    @php $isCompleted = in_array($order->status, ['completed','paid']); @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2" style="display:flex;flex-direction:column;gap:1.25rem;">

            {{-- Items + Download --}}
            <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.04);">
                <div style="padding:1rem 1.25rem;border-bottom:1px solid #f8fafc;font-weight:800;color:#111827;font-size:.95rem;">
                    🛍️ Item Pesanan
                </div>
                <div>
                    @foreach($order->items as $item)
                    @php $productFiles = $item->product?->files ?? collect(); @endphp
                    <div style="padding:1rem 1.25rem;border-bottom:1px solid #f8fafc;">
                        <div style="display:flex;align-items:flex-start;gap:.875rem;">
                            {{-- Thumbnail --}}
                            <div style="width:3rem;height:3rem;background:#f8fafc;border-radius:.75rem;overflow:hidden;display:flex;align-items:center;justify-content:center;flex-shrink:0;border:1.5px solid #f1f5f9;">
                                @if($item->product?->thumbnail)
                                <img src="{{ Storage::url($item->product->thumbnail) }}" style="width:100%;height:100%;object-fit:cover;" alt="">
                                @else
                                <span style="font-size:1.375rem;">📦</span>
                                @endif
                            </div>
                            {{-- Info --}}
                            <div style="flex:1;min-width:0;">
                                <p style="font-size:.9rem;font-weight:700;color:#111827;">{{ $item->product_name }}</p>
                                <p style="font-size:.78rem;color:#9ca3af;margin-top:.2rem;">
                                    Rp {{ number_format($item->price,0,',','.') }} × {{ $item->quantity }}
                                    = <strong style="color:#374151;">Rp {{ number_format($item->subtotal,0,',','.') }}</strong>
                                </p>

                                {{-- Download buttons per file --}}
                                @if($isCompleted && $productFiles->count() > 0)
                                <div style="margin-top:.75rem;display:flex;flex-wrap:wrap;gap:.375rem;">
                                    @foreach($productFiles as $file)
                                    <a href="{{ Storage::url($file->file_path) }}"
                                        download="{{ $file->file_name }}"
                                        class="btn-primary btn-sm"
                                        style="background:#16a34a;"
                                        title="Unduh {{ $file->label ?? $file->file_name }}">
                                        <svg style="width:.8rem;height:.8rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        {{ $file->label ?? $file->file_name }}
                                    </a>
                                    @endforeach
                                </div>
                                @elseif($isCompleted && $productFiles->count() === 0)
                                <div style="margin-top:.625rem;display:inline-flex;align-items:center;gap:.375rem;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.5rem;padding:.3rem .75rem;font-size:.75rem;color:#166534;font-weight:600;">
                                    <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    File terkirim ke email Anda
                                </div>
                                @else
                                <div style="margin-top:.625rem;display:inline-flex;align-items:center;gap:.375rem;background:#fef9c3;border:1px solid #fde68a;border-radius:.5rem;padding:.3rem .75rem;font-size:.75rem;color:#92400e;font-weight:600;">
                                    ⏳ Menunggu konfirmasi pembayaran
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div style="padding:.875rem 1.25rem;background:#f8fafc;display:flex;justify-content:space-between;font-weight:800;color:#111827;">
                    <span>Total</span>
                    <span style="color:#16a34a;">{{ $order->formatted_total }}</span>
                </div>
            </div>

            {{-- Payment Info --}}
            @if($order->payment)
            <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:1.25rem;box-shadow:0 2px 8px rgba(0,0,0,.04);">
                <h3 style="font-weight:800;color:#111827;margin-bottom:1rem;font-size:.95rem;">💳 Informasi Pembayaran</h3>
                <div class="grid grid-cols-2 gap-3" style="font-size:.875rem;margin-bottom:1rem;">
                    <div style="background:#f8fafc;border-radius:.75rem;padding:.75rem;">
                        <p style="font-size:.7rem;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">Metode</p>
                        <p style="font-weight:700;color:#111827;">{{ $order->payment->method === 'bank_transfer' ? 'Transfer Bank' : 'Midtrans' }}</p>
                    </div>
                    <div style="background:#f8fafc;border-radius:.75rem;padding:.75rem;">
                        <p style="font-size:.7rem;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">Status</p>
                        @php $ps=match($order->payment->status){'confirmed'=>'badge-green','uploaded'=>'badge-yellow','failed'=>'badge-red',default=>'badge-gray'}; @endphp
                        <span class="{{ $ps }}">{{ match($order->payment->status){'confirmed'=>'Dikonfirmasi','uploaded'=>'Menunggu Konfirmasi','pending'=>'Belum Upload',default=>ucfirst($order->payment->status)} }}</span>
                    </div>
                    @if($order->payment->bank_name)
                    <div style="background:#f8fafc;border-radius:.75rem;padding:.75rem;">
                        <p style="font-size:.7rem;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">Bank</p>
                        <p style="font-weight:700;color:#111827;">{{ $order->payment->bank_name }}</p>
                    </div>
                    <div style="background:#f8fafc;border-radius:.75rem;padding:.75rem;">
                        <p style="font-size:.7rem;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;">No. Rekening</p>
                        <p style="font-weight:700;color:#111827;">{{ $order->payment->bank_account }}</p>
                    </div>
                    @endif
                </div>

                @if($order->payment->proof_image)
                <div style="margin-bottom:1rem;">
                    <p style="font-size:.78rem;font-weight:700;color:#374151;margin-bottom:.5rem;">📸 Bukti Transfer:</p>
                    <img src="{{ Storage::url($order->payment->proof_image) }}" style="max-width:16rem;border-radius:.875rem;border:1.5px solid #e5e7eb;" alt="Bukti Transfer">
                </div>
                @endif

                {{-- Upload Bukti --}}
                @if($order->payment->method === 'bank_transfer' && $order->payment->status === 'pending')
                <div style="border-top:1.5px dashed #e5e7eb;padding-top:1rem;margin-top:.5rem;">
                    <p style="font-size:.875rem;font-weight:700;color:#111827;margin-bottom:.75rem;">📤 Upload Bukti Transfer</p>
                    <input type="file" id="proofFile" accept="image/*" style="margin-bottom:.75rem;">
                    <button onclick="uploadProof({{ $order->id }})" id="uploadBtn" class="btn-primary" style="width:100%;justify-content:center;">
                        <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Upload Bukti Transfer
                    </button>
                    <div id="uploadLoading" style="display:none;margin-top:.75rem;display:none;align-items:center;gap:.5rem;font-size:.8rem;color:#16a34a;font-weight:600;">
                        <svg style="width:1rem;height:1rem;" class="spin-anim" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Mengupload & mengirim notifikasi email...
                    </div>
                </div>
                @elseif($order->payment->status === 'uploaded')
                <div style="background:#fef9c3;border:1px solid #fde68a;border-radius:.875rem;padding:.875rem;font-size:.875rem;color:#92400e;display:flex;align-items:center;gap:.5rem;">
                    ⏳ Bukti transfer diterima. Menunggu konfirmasi admin.
                </div>
                @endif
            </div>
            @endif

            {{-- Review --}}
            @if(in_array($order->status,['completed']) && !$order->review)
            <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:1.25rem;box-shadow:0 2px 8px rgba(0,0,0,.04);" x-data="{ rating:5 }">
                <h3 style="font-weight:800;color:#111827;margin-bottom:1rem;font-size:.95rem;">⭐ Berikan Ulasan</h3>
                <form action="{{ route('user.reviews.store', $order->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <input type="hidden" name="product_id" value="{{ $order->items->first()?->product_id }}">
                    <input type="hidden" name="rating" x-bind:value="rating">
                    <div style="display:flex;gap:.375rem;margin-bottom:1rem;">
                        @for($i=1;$i<=5;$i++)
                        <button type="button" @click="rating={{ $i }}"
                            :style="rating>={{ $i }} ? 'color:#f59e0b;' : 'color:#e5e7eb;'"
                            style="font-size:2rem;background:none;border:none;cursor:pointer;padding:0;transition:color .15s;">★</button>
                        @endfor
                    </div>
                    <textarea name="comment" rows="3" placeholder="Bagaimana pengalaman belanja Anda? (wajib diisi)" required style="margin-bottom:.875rem;"></textarea>
                    <button type="submit" class="btn-primary btn-sm">Kirim Ulasan</button>
                </form>
            </div>
            @endif
        </div>

        {{-- Right: Order Summary --}}
        <div style="display:flex;flex-direction:column;gap:1rem;">
            <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:1.25rem;box-shadow:0 2px 8px rgba(0,0,0,.04);">
                <h3 style="font-weight:800;color:#111827;margin-bottom:1rem;font-size:.875rem;">📋 Info Pesanan</h3>
                <div style="display:flex;flex-direction:column;gap:.625rem;font-size:.85rem;">
                    <div style="display:flex;justify-content:space-between;"><span style="color:#6b7280;">No. Pesanan</span><span style="font-weight:700;color:#16a34a;">{{ $order->order_number }}</span></div>
                    <div style="display:flex;justify-content:space-between;"><span style="color:#6b7280;">Tanggal</span><span style="font-weight:600;">{{ $order->created_at->format('d M Y') }}</span></div>
                    <div style="display:flex;justify-content:space-between;"><span style="color:#6b7280;">Status</span><span class="{{ $bc }}">{{ $order->status_label }}</span></div>
                    <div style="display:flex;justify-content:space-between;"><span style="color:#6b7280;">Metode</span><span style="font-weight:600;">{{ $order->payment_method === 'bank_transfer' ? 'Transfer Bank' : 'Midtrans' }}</span></div>
                    <div style="border-top:1.5px dashed #e5e7eb;padding-top:.625rem;display:flex;justify-content:space-between;"><span style="color:#6b7280;font-weight:700;">Total</span><span style="font-weight:900;color:#16a34a;font-size:1rem;">{{ $order->formatted_total }}</span></div>
                </div>
            </div>

            <a href="https://wa.me/{{ env('ADMIN_WHATSAPP','6282188889602') }}?text=Halo+Admin+TokoSaya,+saya+ingin+menanyakan+pesanan+%23{{ $order->order_number }}"
                target="_blank" class="btn-primary" style="width:100%;justify-content:center;background:#16a34a;">
                <svg style="width:1rem;height:1rem;" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Hubungi Admin
            </a>
        </div>
    </div>
</div>
<style>.spin-anim{animation:spin 1s linear infinite;}@keyframes spin{to{transform:rotate(360deg);}}</style>
@endsection
@push('scripts')
<script>
function uploadProof(orderId) {
    const file = document.getElementById('proofFile')?.files[0];
    if (!file) { Swal.fire('Oops!','Pilih file bukti transfer terlebih dahulu.','warning'); return; }
    const btn = document.getElementById('uploadBtn');
    const loading = document.getElementById('uploadLoading');
    btn.disabled = true;
    btn.innerHTML = '<svg style="width:1rem;height:1rem;" class="spin-anim" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Mengupload...';
    loading.style.display = 'flex';
    const fd = new FormData();
    fd.append('proof', file);
    fd.append('_token', csrfToken);
    fetch('/checkout/upload-proof/' + orderId, { method:'POST', body:fd })
    .then(r => r.json()).then(data => {
        if (data.success) {
            Swal.fire({ icon:'success', title:'✅ Berhasil!', text:data.message, confirmButtonColor:'#16a34a' });
            setTimeout(() => location.reload(), 1800);
        } else {
            Swal.fire('Error', data.message, 'error');
            btn.disabled = false;
            btn.innerHTML = 'Upload Bukti Transfer';
            loading.style.display = 'none';
        }
    });
}
</script>
@endpush
