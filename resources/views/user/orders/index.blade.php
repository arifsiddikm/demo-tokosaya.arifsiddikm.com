@extends('layouts.app')
@section('title', 'Pesanan Saya')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
        <div>
            <h1 style="font-size:1.625rem;font-weight:800;color:#111827;">📦 Pesanan Saya</h1>
            <p style="color:#9ca3af;font-size:.875rem;margin-top:.2rem;">Kelola dan unduh produk digital Anda</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-outline btn-sm">+ Beli Produk Lain</a>
    </div>

    @if($orders->count() > 0)
    <div style="display:flex;flex-direction:column;gap:1rem;">
        @foreach($orders as $order)
        @php
            $isCompleted = in_array($order->status, ['completed','paid']);
            $bc = match($order->status) {
                'completed'     => 'badge-green',
                'paid'          => 'badge-blue',
                'waiting_payment','processing' => 'badge-yellow',
                'cancelled'     => 'badge-red',
                default         => 'badge-gray'
            };
        @endphp
        <div style="background:#fff;border-radius:1.25rem;border:1.5px solid #f1f5f9;box-shadow:0 2px 8px rgba(0,0,0,.04);overflow:hidden;">
            {{-- Header --}}
            <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid #f8fafc;flex-wrap:wrap;gap:.5rem;">
                <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
                    <div>
                        <p style="font-size:.7rem;color:#9ca3af;font-weight:700;text-transform:uppercase;letter-spacing:.06em;">No. Pesanan</p>
                        <p style="font-weight:800;color:#16a34a;font-size:.9rem;">{{ $order->order_number }}</p>
                    </div>
                    <span class="{{ $bc }}">{{ $order->status_label }}</span>
                </div>
                <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
                    <span style="font-size:.78rem;color:#9ca3af;">{{ $order->created_at->format('d M Y H:i') }}</span>
                    <a href="{{ route('user.orders.show', $order->id) }}" class="btn-outline btn-sm">Detail</a>
                </div>
            </div>

            {{-- Items --}}
            <div style="padding:.75rem 1.25rem 0;">
                @foreach($order->items as $item)
                @php
                    $productFiles = $item->product?->files ?? collect();
                    $canDownload  = $isCompleted && $productFiles->count() > 0;
                @endphp
                <div style="display:flex;align-items:center;gap:.875rem;padding:.75rem 0;border-bottom:1px solid #f8fafc;">
                    {{-- Thumbnail --}}
                    <div style="width:2.75rem;height:2.75rem;background:#f8fafc;border-radius:.625rem;overflow:hidden;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        @if($item->product?->thumbnail)
                        <img src="{{ Storage::url($item->product->thumbnail) }}" style="width:100%;height:100%;object-fit:cover;" alt="">
                        @else
                        <span style="font-size:1.25rem;">📦</span>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div style="flex:1;min-width:0;">
                        <p style="font-size:.875rem;font-weight:600;color:#111827;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $item->product_name }}</p>
                        <p style="font-size:.75rem;color:#9ca3af;">Rp {{ number_format($item->price,0,',','.') }} × {{ $item->quantity }}</p>
                    </div>

                    {{-- Download buttons --}}
                    @if($canDownload)
                    <div style="display:flex;flex-wrap:wrap;gap:.375rem;flex-shrink:0;">
                        @foreach($productFiles as $file)
                        <a href="{{ Storage::url($file->file_path) }}" download="{{ $file->file_name }}"
                            class="btn-primary btn-sm"
                            style="background:#16a34a;white-space:nowrap;"
                            title="Unduh {{ $file->label ?? $file->file_name }}">
                            <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            {{ $file->label ?? 'Unduh' }}
                        </a>
                        @endforeach
                    </div>
                    @elseif($isCompleted && $productFiles->count() === 0)
                    <span style="font-size:.75rem;color:#9ca3af;flex-shrink:0;">File dikirim via email</span>
                    @elseif(!$isCompleted)
                    <span style="font-size:.75rem;color:#d97706;font-weight:600;flex-shrink:0;background:#fef9c3;padding:.2rem .625rem;border-radius:.4rem;">
                        {{ match($order->status) { 'waiting_payment','pending' => '⏳ Menunggu', default => '🔄 Diproses' } }}
                    </span>
                    @endif
                </div>
                @endforeach
            </div>

            {{-- Footer --}}
            <div style="display:flex;align-items:center;justify-content:space-between;padding:.875rem 1.25rem;flex-wrap:wrap;gap:.5rem;">
                <div style="font-size:.8rem;color:#6b7280;">
                    Metode: <strong>{{ $order->payment_method === 'bank_transfer' ? 'Transfer Bank' : 'Midtrans' }}</strong>
                </div>
                <div>
                    <span style="font-size:.8rem;color:#6b7280;">Total: </span>
                    <span style="font-weight:800;color:#16a34a;font-size:.95rem;">{{ $order->formatted_total }}</span>
                </div>
            </div>

            {{-- Upload Bukti (jika waiting_payment + bank_transfer) --}}
            @if($order->status === 'waiting_payment' && $order->payment_method === 'bank_transfer' && $order->payment?->status === 'pending')
            <div style="padding:.875rem 1.25rem;border-top:1px solid #f8fafc;background:#fffbeb;">
                <p style="font-size:.8rem;font-weight:700;color:#92400e;margin-bottom:.5rem;">⚠️ Belum upload bukti transfer</p>
                <a href="{{ route('user.orders.show', $order->id) }}" class="btn-primary btn-sm" style="background:#d97706;">
                    Upload Bukti Transfer
                </a>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    <div style="margin-top:1.5rem;">{{ $orders->links() }}</div>

    @else
    <div style="text-align:center;padding:5rem 1rem;">
        <div style="font-size:4rem;margin-bottom:1rem;">📦</div>
        <h2 style="font-size:1.25rem;font-weight:800;color:#374151;margin-bottom:.5rem;">Belum Ada Pesanan</h2>
        <p style="color:#9ca3af;margin-bottom:1.5rem;">Ayo mulai belanja produk digital di TokoSaya!</p>
        <a href="{{ route('products.index') }}" class="btn-primary">Lihat Produk</a>
    </div>
    @endif
</div>
@endsection
