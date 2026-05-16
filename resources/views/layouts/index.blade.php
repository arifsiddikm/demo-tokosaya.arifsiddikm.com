@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div style="margin-bottom:2rem;">
        <h1 style="font-size:1.75rem;font-weight:800;color:#111827;">💳 Checkout</h1>
        <p style="color:#6b7280;font-size:.875rem;margin-top:.25rem;">Lengkapi data pembelian Anda</p>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2" style="display:flex;flex-direction:column;gap:1.5rem;">

                {{-- Data Pembeli --}}
                <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:1.75rem;box-shadow:0 2px 8px rgba(0,0,0,.04);">
                    <h2 style="font-size:1.0625rem;font-weight:800;color:#111827;margin-bottom:1.25rem;display:flex;align-items:center;gap:.625rem;">
                        <span style="width:2rem;height:2rem;background:#f0fdf4;border-radius:.625rem;display:flex;align-items:center;justify-content:center;">👤</span>
                        Data Pembeli
                    </h2>
                    @if($user)
                    <div style="display:flex;align-items:center;gap:.625rem;padding:.75rem 1rem;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.875rem;margin-bottom:1.25rem;">
                        <svg style="width:1.125rem;height:1.125rem;color:#16a34a;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span style="font-size:.875rem;color:#166534;font-weight:600;">Login sebagai <strong>{{ $user->name }}</strong> — data otomatis terisi</span>
                    </div>
                    @endif
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Nama Lengkap <span style="color:#ef4444;">*</span></label>
                            <input type="text" name="buyer_name" value="{{ $user?->name ?? old('buyer_name') }}" placeholder="Nama lengkap Anda" required>
                        </div>
                        <div>
                            <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Email <span style="color:#ef4444;">*</span></label>
                            <input type="email" name="buyer_email" value="{{ $user?->email ?? old('buyer_email') }}" placeholder="email@contoh.com" required>
                            <p style="font-size:.75rem;color:#9ca3af;margin-top:.35rem;">📧 Produk digital dikirim ke email ini</p>
                        </div>
                        <div>
                            <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">No. HP</label>
                            <input type="tel" name="buyer_phone" value="{{ $user?->phone ?? old('buyer_phone') }}" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                </div>

                {{-- Metode Pembayaran --}}
                <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:1.75rem;box-shadow:0 2px 8px rgba(0,0,0,.04);" x-data="{ method: 'bank_transfer', bank: 'bca' }">
                    <h2 style="font-size:1.0625rem;font-weight:800;color:#111827;margin-bottom:1.25rem;display:flex;align-items:center;gap:.625rem;">
                        <span style="width:2rem;height:2rem;background:#f0fdf4;border-radius:.625rem;display:flex;align-items:center;justify-content:center;">💳</span>
                        Metode Pembayaran
                    </h2>

                    <input type="hidden" name="payment_method" x-bind:value="method">
                    <input type="hidden" name="bank_choice" x-bind:value="bank">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                        {{-- Bank Transfer --}}
                        <label style="cursor:pointer;" @click="method='bank_transfer'">
                            <div :style="method==='bank_transfer' ? 'border-color:#16a34a;background:#f0fdf4;box-shadow:0 0 0 3px rgba(22,163,74,.12);' : 'border-color:#e5e7eb;background:#fff;'"
                                style="border:2px solid;border-radius:1rem;padding:1rem;transition:all .2s;">
                                <div style="display:flex;align-items:center;gap:.75rem;">
                                    <div style="width:2.5rem;height:2.5rem;background:#eff6ff;border-radius:.75rem;display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">🏦</div>
                                    <div>
                                        <p style="font-weight:700;font-size:.9rem;color:#111827;">Transfer Bank</p>
                                        <p style="font-size:.75rem;color:#6b7280;">Konfirmasi manual admin</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                        {{-- Midtrans --}}
                        <label style="cursor:pointer;" @click="method='midtrans'">
                            <div :style="method==='midtrans' ? 'border-color:#16a34a;background:#f0fdf4;box-shadow:0 0 0 3px rgba(22,163,74,.12);' : 'border-color:#e5e7eb;background:#fff;'"
                                style="border:2px solid;border-radius:1rem;padding:1rem;transition:all .2s;">
                                <div style="display:flex;align-items:center;gap:.75rem;">
                                    <div style="width:2.5rem;height:2.5rem;background:#fdf4ff;border-radius:.75rem;display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">⚡</div>
                                    <div>
                                        <p style="font-weight:700;font-size:.9rem;color:#111827;">Midtrans</p>
                                        <p style="font-size:.75rem;color:#6b7280;">GoPay, OVO, DANA, CC, VA</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    {{-- Bank Transfer Options --}}
                    <div x-show="method==='bank_transfer'" x-transition>
                        <p style="font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.75rem;">Pilih Bank Tujuan:</p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
                            @php $banks = [
                                'bca'    => ['🏦 BCA','1234567890','TokoSaya Official'],
                                'bni'    => ['🏦 BNI','9876543210','TokoSaya Official'],
                                'mandiri'=> ['🏦 Mandiri','1122334455','TokoSaya Official'],
                            ]; @endphp
                            @foreach($banks as $code => $info)
                            <label style="cursor:pointer;" @click="bank='{{ $code }}'">
                                <div :style="bank==='{{ $code }}' ? 'border-color:#16a34a;background:#f0fdf4;' : 'border-color:#e5e7eb;'"
                                    style="border:2px solid;border-radius:.875rem;padding:.875rem;transition:all .2s;text-align:center;">
                                    <p style="font-weight:700;font-size:.875rem;color:#111827;">{{ $info[0] }}</p>
                                    <p style="font-size:.75rem;color:#6b7280;">{{ $info[1] }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>

                        {{-- Bank Detail --}}
                        <template x-for="[code, info] of Object.entries({ bca:['BCA','1234567890','TokoSaya Official'], bni:['BNI','9876543210','TokoSaya Official'], mandiri:['Mandiri','1122334455','TokoSaya Official'] })" :key="code">
                            <div x-show="bank===code"
                                style="background:#eff6ff;border:1.5px solid #bfdbfe;border-radius:.875rem;padding:1rem;">
                                <p style="font-size:.8rem;font-weight:700;color:#1e40af;margin-bottom:.625rem;">ℹ️ Detail Rekening <span x-text="info[0]"></span></p>
                                <div style="display:flex;flex-direction:column;gap:.3rem;font-size:.85rem;color:#1e40af;">
                                    <div style="display:flex;justify-content:space-between;"><span>No. Rekening</span><strong x-text="info[1]"></strong></div>
                                    <div style="display:flex;justify-content:space-between;"><span>Atas Nama</span><strong x-text="info[2]"></strong></div>
                                </div>
                                <p style="font-size:.75rem;color:#3b82f6;margin-top:.5rem;">Upload bukti transfer setelah pembayaran.</p>
                            </div>
                        </template>
                    </div>

                    <div x-show="method==='midtrans'" x-transition>
                        <div style="background:#faf5ff;border:1.5px solid #e9d5ff;border-radius:.875rem;padding:1rem;">
                            <p style="font-size:.875rem;color:#6d28d9;font-weight:600;">⚡ Pembayaran instan via Midtrans</p>
                            <p style="font-size:.8rem;color:#7c3aed;margin-top:.25rem;">GoPay, OVO, DANA, Kartu Kredit/Debit, Virtual Account, dan metode lainnya.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order Summary --}}
            <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:1.5rem;box-shadow:0 2px 8px rgba(0,0,0,.04);height:fit-content;position:sticky;top:5.5rem;">
                <h2 style="font-size:1.0625rem;font-weight:800;color:#111827;margin-bottom:1.25rem;">Ringkasan Pesanan</h2>
                <div style="display:flex;flex-direction:column;gap:.625rem;margin-bottom:1.25rem;">
                    @foreach($cartItems as $item)
                    <div style="display:flex;justify-content:space-between;font-size:.85rem;gap:.5rem;">
                        <span style="color:#6b7280;flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $item->product->name }} ×{{ $item->quantity }}</span>
                        <span style="font-weight:700;color:#111827;flex-shrink:0;">Rp {{ number_format(($item->product->price_sale ?? $item->product->price) * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
                <div style="border-top:1.5px dashed #e5e7eb;padding-top:1rem;margin-top:.25rem;">
                    <div style="display:flex;justify-content:space-between;font-size:.875rem;color:#6b7280;margin-bottom:.5rem;">
                        <span>Pengiriman</span><span style="color:#16a34a;font-weight:700;">Gratis</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-weight:800;font-size:1.125rem;color:#111827;padding-top:.5rem;border-top:1.5px solid #f1f5f9;margin-top:.25rem;">
                        <span>Total</span>
                        <span style="color:#16a34a;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="btn-primary" style="width:100%;justify-content:center;padding:.875rem 1rem;margin-top:1.25rem;font-size:.95rem;">
                    <svg style="width:1.125rem;height:1.125rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Buat Pesanan
                </button>

                <div id="processingBadge" style="display:none;margin-top:.875rem;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.75rem;padding:.75rem;text-align:center;">
                    <div style="display:flex;align-items:center;justify-content:center;gap:.5rem;font-size:.8rem;color:#16a34a;font-weight:600;">
                        <svg style="width:1rem;height:1rem;" class="spin-anim" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Memproses & mengirim email...
                    </div>
                </div>

                <p style="text-align:center;font-size:.75rem;color:#9ca3af;margin-top:.875rem;">🔒 Transaksi aman & terenkripsi</p>
            </div>
        </div>
    </form>
</div>
<style>.spin-anim{animation:spin 1s linear infinite;}@keyframes spin{to{transform:rotate(360deg);}}</style>
@endsection
@push('scripts')
<script>
document.getElementById('checkoutForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    const badge = document.getElementById('processingBadge');
    btn.disabled = true;
    btn.innerHTML = '<svg style="width:1.125rem;height:1.125rem;" class="spin-anim" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Memproses...';
    badge.style.display = 'block';
});
</script>
@endpush
