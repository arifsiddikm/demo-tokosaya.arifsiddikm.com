@extends('layouts.app')
@section('title', 'Pembayaran — '.$order->order_number)

@php
    $clientKey = config('midtrans.client_key', env('MIDTRANS_CLIENT_KEY', ''));
    $snapJsUrl = config('midtrans.snap_js_url', env('MIDTRANS_SNAP_JS_URL', 'https://app.sandbox.midtrans.com/snap/snap.js'));
    $isPaid    = in_array($order->status, ['paid', 'completed']);
    $isMidtrans = $order->payment_method === 'midtrans';
@endphp

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    @if($isPaid)
    {{-- ── Selesai ── --}}
    <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:2rem;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.05);">
        <div style="width:5rem;height:5rem;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
            <svg style="width:2.5rem;height:2.5rem;color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 style="font-size:1.5rem;font-weight:800;color:#111827;margin-bottom:.375rem;">Pembayaran Berhasil!</h1>
        <p style="color:#9ca3af;font-size:.875rem;margin-bottom:1.5rem;">
            Pesanan <strong style="color:#16a34a;">{{ $order->order_number }}</strong>
        </p>
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.875rem;padding:.875rem;margin-bottom:1.25rem;font-size:.875rem;color:#166534;">
            📧 Produk digital sudah dikirim ke <strong>{{ $order->buyer_email }}</strong>
        </div>
        <div style="display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap;">
            @auth
            <a href="{{ route('user.orders.show', $order->id) }}" class="btn-primary" style="justify-content:center;">Lihat Detail Pesanan</a>
            @endauth
            <a href="{{ route('products.index') }}" class="btn-outline" style="justify-content:center;">Lanjut Belanja</a>
        </div>
    </div>

    @elseif($isMidtrans)
    {{-- ── Midtrans Payment Page ── --}}
    <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:2rem;box-shadow:0 2px 8px rgba(0,0,0,.05);">
        <div style="text-align:center;margin-bottom:1.5rem;">
            <div style="font-size:2.5rem;margin-bottom:.5rem;">💳</div>
            <h1 style="font-size:1.375rem;font-weight:800;color:#111827;">Selesaikan Pembayaran</h1>
            <p style="color:#9ca3af;font-size:.875rem;margin-top:.25rem;">
                Order <strong style="color:#16a34a;">{{ $order->order_number }}</strong>
            </p>
        </div>

        {{-- Order summary --}}
        <div style="background:#f8fafc;border-radius:.875rem;padding:1.125rem;margin-bottom:1.5rem;">
            @foreach($order->items as $item)
            <div style="display:flex;justify-content:space-between;font-size:.875rem;margin-bottom:.375rem;">
                <span style="color:#6b7280;flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;padding-right:.5rem;">
                    {{ $item->product_name }}
                </span>
                <span style="font-weight:700;color:#111827;flex-shrink:0;">
                    Rp {{ number_format($item->price,0,',','.') }}
                </span>
            </div>
            @endforeach
            <div style="border-top:1.5px dashed #e5e7eb;padding-top:.75rem;margin-top:.5rem;display:flex;justify-content:space-between;font-weight:800;font-size:1rem;">
                <span>Total</span>
                <span style="color:#16a34a;">{{ $order->formatted_total }}</span>
            </div>
        </div>

        {{-- Status alert --}}
        <div id="midtrans-status" style="display:none;margin-bottom:1rem;padding:.875rem;border-radius:.875rem;font-size:.875rem;font-weight:600;"></div>

        {{-- Pay button --}}
        <button id="pay-btn" onclick="openMidtrans()"
            class="btn-primary" style="width:100%;justify-content:center;padding:1rem 1.5rem;font-size:1.0625rem;">
            <span id="pay-btn-text">⚡ Bayar Sekarang — {{ $order->formatted_total }}</span>
            <svg id="pay-spinner" style="display:none;width:1.25rem;height:1.25rem;animation:spin 1s linear infinite;"
                fill="none" viewBox="0 0 24 24">
                <circle style="opacity:.25;" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path style="opacity:.75;" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
        </button>

        <p style="text-align:center;font-size:.75rem;color:#9ca3af;margin-top:.875rem;">
            🔒 GoPay · QRIS · Virtual Account · Kartu Kredit · dan lainnya
        </p>
    </div>

    @else
    {{-- ── Bank Transfer ── --}}
    <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;padding:2rem;box-shadow:0 2px 8px rgba(0,0,0,.05);"
        x-data="transferPage()">
        <div style="text-align:center;margin-bottom:1.5rem;">
            <div style="font-size:2.5rem;margin-bottom:.5rem;">🏦</div>
            <h1 style="font-size:1.375rem;font-weight:800;color:#111827;">Transfer Bank Manual</h1>
            <p style="color:#9ca3af;font-size:.875rem;margin-top:.25rem;">
                Pesanan <strong style="color:#16a34a;">{{ $order->order_number }}</strong>
            </p>
        </div>

        @if($order->payment?->bank_name)
        <div style="background:#f8fafc;border-radius:.875rem;padding:1.125rem;margin-bottom:1.25rem;">
            <p style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#9ca3af;margin-bottom:.5rem;">Rekening Tujuan</p>
            <p style="font-size:1.25rem;font-weight:800;color:#111827;margin-bottom:.25rem;">{{ $order->payment->bank_name }}</p>
            <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:.25rem;">
                <span style="font-family:monospace;font-size:1.125rem;font-weight:800;color:#16a34a;">{{ $order->payment->bank_account }}</span>
                <button onclick="copyText('{{ $order->payment->bank_account }}')"
                    style="font-size:.7rem;background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;padding:.2rem .5rem;border-radius:.4rem;cursor:pointer;font-weight:700;border:none;">
                    Salin
                </button>
            </div>
            <p style="font-size:.875rem;color:#6b7280;">a.n. {{ $order->payment->bank_account_name }}</p>
        </div>
        <div style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:.875rem;padding:1rem;margin-bottom:1.25rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:.875rem;font-weight:600;color:#166534;">Total Transfer:</span>
                <span style="font-size:1.25rem;font-weight:900;color:#166534;">{{ $order->formatted_total }}</span>
            </div>
            <p style="font-size:.75rem;color:#16a34a;margin-top:.25rem;">⚠️ Transfer tepat sesuai nominal</p>
        </div>
        @endif

        @if(!$order->payment?->proof_image)
        <div style="margin-bottom:1.25rem;">
            <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">
                Upload Bukti Transfer <span style="color:#ef4444;">*</span>
            </label>
            <div style="border:2px dashed #d1fae5;border-radius:.875rem;padding:1.5rem;text-align:center;cursor:pointer;"
                onclick="document.getElementById('proof-input').click()">
                <input type="file" id="proof-input" accept="image/*,.pdf" style="display:none;" @change="previewFile($event)">
                <template x-if="!preview">
                    <div>
                        <div style="font-size:2rem;margin-bottom:.5rem;">📎</div>
                        <p style="font-size:.875rem;color:#6b7280;">Klik untuk upload bukti transfer</p>
                        <p style="font-size:.75rem;color:#9ca3af;margin-top:.25rem;">JPG, PNG, PDF · maks 5MB</p>
                    </div>
                </template>
                <template x-if="preview">
                    <div>
                        <img :src="preview" style="max-height:8rem;margin:0 auto .5rem;border-radius:.5rem;display:block;" alt="">
                        <p style="font-size:.75rem;color:#16a34a;font-weight:600;" x-text="fileName"></p>
                    </div>
                </template>
            </div>
            <button @click="uploadProof()" :disabled="!file || uploading"
                :style="(!file || uploading) ? 'opacity:.5;cursor:not-allowed;' : ''"
                class="btn-primary" style="width:100%;justify-content:center;margin-top:.75rem;">
                <span x-text="uploading ? 'Mengupload...' : '✓ Kirim Bukti Transfer'"></span>
            </button>
        </div>
        @else
        <div style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:.875rem;padding:1rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:.625rem;">
            <svg style="width:1.25rem;height:1.25rem;color:#16a34a;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
            <div>
                <p style="font-size:.875rem;font-weight:700;color:#166534;">Bukti transfer sudah diupload!</p>
                <p style="font-size:.75rem;color:#16a34a;">Admin akan memverifikasi dalam 1-3 jam kerja.</p>
            </div>
        </div>
        @endif

        <a href="https://wa.me/{{ config('midtrans.admin_whatsapp', env('ADMIN_WHATSAPP','')) }}?text={{ urlencode('Halo Admin, saya ingin konfirmasi pembayaran order '.$order->order_number) }}"
            target="_blank"
            style="display:flex;align-items:center;justify-content:center;gap:.5rem;background:#16a34a;color:#fff;font-weight:700;padding:.875rem 1.25rem;border-radius:.875rem;text-decoration:none;">
            <svg style="width:1.125rem;height:1.125rem;" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            Konfirmasi via WhatsApp Admin
        </a>
    </div>
    @endif
</div>
<style>@keyframes spin{to{transform:rotate(360deg);}}</style>
@endsection

@push('scripts')
@if($isMidtrans && !$isPaid)
<script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
<script>
// Snap token: reuse jika sudah ada, baru fetch jika belum
let snapToken = '{{ $order->payment?->payment_code ?? '' }}';
const orderId = {{ $order->id }};
const csrfMeta = document.querySelector('meta[name="csrf-token"]');

async function openMidtrans() {
    const btn     = document.getElementById('pay-btn');
    const spinner = document.getElementById('pay-spinner');
    const text    = document.getElementById('pay-btn-text');

    btn.disabled        = true;
    spinner.style.display = 'inline-block';
    text.textContent    = 'Memuat...';

    // Ambil snap token jika belum ada
    if (!snapToken) {
        try {
            const res = await fetch('/payment/snap-token', {
                method:  'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfMeta?.content ?? '',
                    'Accept':       'application/json',
                },
                body: JSON.stringify({ order_id: orderId }),
            });

            const data = await res.json();

            if (!data.success) {
                showStatus('error', '❌ ' + (data.message || 'Gagal memuat pembayaran.'));
                resetBtn();
                return;
            }
            snapToken = data.snap_token;
        } catch(e) {
            showStatus('error', '❌ Koneksi gagal. Silakan coba lagi.');
            resetBtn();
            return;
        }
    }

    resetBtn();

    // Buka Midtrans Snap popup
    snap.pay(snapToken, {
        onSuccess: async function(result) {
            showStatus('success', '✅ Pembayaran berhasil! Mengalihkan...');
            try {
                const r = await fetch('/payment/midtrans-success', {
                    method:  'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfMeta?.content ?? '' },
                    body:    JSON.stringify({ order_id: result.order_id, snap_token: snapToken }),
                });
                const d = await r.json();
                setTimeout(() => { window.location = d.redirect_to || window.location.href; }, 800);
            } catch(e) {
                setTimeout(() => window.location.reload(), 1500);
            }
        },
        onPending: function(result) {
            showStatus('info', '⏳ Pembayaran sedang diproses. Cek email untuk konfirmasi.');
        },
        onError: function(result) {
            showStatus('error', '❌ Pembayaran gagal. Silakan coba lagi.');
            resetBtn();
        },
        onClose: function() {
            resetBtn();
        }
    });
}

function resetBtn() {
    document.getElementById('pay-btn').disabled = false;
    document.getElementById('pay-spinner').style.display = 'none';
    document.getElementById('pay-btn-text').textContent = '⚡ Bayar Sekarang — {{ $order->formatted_total }}';
}

function showStatus(type, msg) {
    const el = document.getElementById('midtrans-status');
    const styles = {
        success: 'background:#f0fdf4;color:#166534;border:1px solid #bbf7d0;',
        error:   'background:#fef2f2;color:#991b1b;border:1px solid #fecaca;',
        info:    'background:#eff6ff;color:#1e40af;border:1px solid #bfdbfe;',
    };
    el.style.cssText = (styles[type] || styles.info) + 'display:block;padding:.875rem;border-radius:.875rem;font-size:.875rem;font-weight:600;margin-bottom:1rem;';
    el.textContent = msg;
}
</script>
@endif

@if(!$isMidtrans)
<script>
function transferPage() {
    return {
        file: null, preview: null, fileName: '', uploading: false,
        previewFile(e) {
            const f = e.target.files[0];
            if (!f) return;
            this.file = f;
            this.fileName = f.name;
            if (f.type.startsWith('image/')) {
                const r = new FileReader();
                r.onload = ev => this.preview = ev.target.result;
                r.readAsDataURL(f);
            } else {
                this.preview = null;
            }
        },
        async uploadProof() {
            if (!this.file) return;
            this.uploading = true;
            const fd = new FormData();
            fd.append('proof', this.file);
            fd.append('_token', document.querySelector('meta[name="csrf-token"]')?.content ?? '');
            try {
                const res  = await fetch('/checkout/upload-proof/{{ $order->id }}', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    Swal.fire({ icon:'success', title:'Berhasil!', text:data.message, confirmButtonColor:'#16a34a' })
                    .then(() => location.reload());
                } else {
                    Swal.fire({ icon:'error', title:'Gagal', text:data.message });
                }
            } catch(e) {
                Swal.fire({ icon:'error', title:'Error', text:'Terjadi kesalahan. Coba lagi.' });
            }
            this.uploading = false;
        }
    };
}

function copyText(text) {
    navigator.clipboard.writeText(text).then(() => {
        Swal.fire({ icon:'success', title:'Disalin!', timer:1200, showConfirmButton:false, toast:true, position:'top-end' });
    });
}
</script>
@endif
@endpush
