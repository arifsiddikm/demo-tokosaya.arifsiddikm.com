@extends('layouts.app')
@section('title', 'Keranjang Belanja')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">🛒 Keranjang Belanja</h1>
    @if($cartItems->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Items -->
        <div class="lg:col-span-2 space-y-4" id="cart-container">
            @foreach($cartItems as $item)
            <div class="bg-white rounded-2xl border border-gray-100 p-5 flex gap-4 items-center" id="cart-item-{{ $item->id }}">
                <div class="w-16 h-16 bg-gray-100 rounded-xl overflow-hidden shrink-0 flex items-center justify-center">
                    @if($item->product->thumbnail)
                    <img src="{{ Storage::url($item->product->thumbnail) }}" class="w-full h-full object-cover">
                    @else
                    @php $icons=['ebook'=>'📚','source_code'=>'💻','game_account'=>'🎮','voucher'=>'🎟️','other'=>'📦']; @endphp
                    <span class="text-2xl">{{ $icons[$item->product->type]??'📦' }}</span>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-800 text-sm truncate">{{ $item->product->name }}</h3>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $item->product->category->name }}</p>
                    <div class="flex items-center justify-between mt-3">
                        <div class="flex items-center gap-2">
                            <button onclick="changeQty({{ $item->id }}, -1)" class="w-7 h-7 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center justify-center text-gray-600 font-bold transition-colors">−</button>
                            <span class="w-8 text-center text-sm font-semibold" id="qty-{{ $item->id }}">{{ $item->quantity }}</span>
                            <button onclick="changeQty({{ $item->id }}, 1)" class="w-7 h-7 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center justify-center text-gray-600 font-bold transition-colors">+</button>
                        </div>
                        <span class="font-bold text-primary-600 text-sm" id="subtotal-{{ $item->id }}">
                            Rp {{ number_format(($item->product->price_sale ?? $item->product->price) * $item->quantity, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                <button onclick="removeItem({{ $item->id }})" class="text-gray-300 hover:text-red-500 transition-colors ml-2 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </div>
            @endforeach
        </div>

        <!-- Summary -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6 h-fit sticky top-20">
            <h2 class="text-lg font-bold text-gray-900 mb-5">Ringkasan Pesanan</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span id="total-price" class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Pengiriman</span>
                    <span class="text-green-600 font-semibold">Gratis</span>
                </div>
                <div class="border-t border-gray-100 pt-3 flex justify-between font-bold text-gray-900 text-base">
                    <span>Total</span>
                    <span id="total-price2" class="text-primary-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
            <a href="{{ route('checkout.index') }}" class="btn-primary w-full justify-center mt-5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Lanjut Checkout
            </a>
            <a href="{{ route('products.index') }}" class="block text-center text-sm text-gray-400 hover:text-primary-600 mt-3 transition-colors">← Lanjut Belanja</a>
        </div>
    </div>
    @else
    <div class="text-center py-24">
        <div class="text-7xl mb-5">🛒</div>
        <h2 class="text-xl font-bold text-gray-800 mb-2">Keranjang Anda Kosong</h2>
        <p class="text-gray-400 mb-6">Tambahkan produk ke keranjang untuk melanjutkan belanja</p>
        <a href="{{ route('products.index') }}" class="btn-primary">Mulai Belanja</a>
    </div>
    @endif
</div>
@endsection
@push('scripts')
<script>
const prices = {
    @foreach($cartItems as $item)
    {{ $item->id }}: {{ $item->product->price_sale ?? $item->product->price }},
    @endforeach
};
const quantities = {
    @foreach($cartItems as $item)
    {{ $item->id }}: {{ $item->quantity }},
    @endforeach
};

function changeQty(id, delta) {
    const newQty = Math.max(1, (quantities[id] || 1) + delta);
    quantities[id] = newQty;
    document.getElementById('qty-'+id).textContent = newQty;
    document.getElementById('subtotal-'+id).textContent = 'Rp ' + (prices[id] * newQty).toLocaleString('id-ID');
    updateTotal();
    fetch('/cart/update/'+id, {
        method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrfToken},
        body:JSON.stringify({ quantity: newQty })
    });
}

function updateTotal() {
    let total = 0;
    for (let id in quantities) total += prices[id] * quantities[id];
    const fmt = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('total-price').textContent = fmt;
    document.getElementById('total-price2').textContent = fmt;
}

function removeItem(id) {
    Swal.fire({ title:'Hapus item?', text:'Produk akan dihapus dari keranjang.', icon:'warning', showCancelButton:true,
        confirmButtonColor:'#dc2626', cancelButtonColor:'#9ca3af', confirmButtonText:'Hapus', cancelButtonText:'Batal' })
    .then(result => {
        if (result.isConfirmed) {
            fetch('/cart/remove/'+id, { method:'DELETE', headers:{'X-CSRF-TOKEN':csrfToken,'Accept':'application/json'} })
            .then(r=>r.json()).then(data => {
                if (data.success) {
                    document.getElementById('cart-item-'+id)?.remove();
                    delete prices[id]; delete quantities[id]; updateTotal();
                    Swal.fire({ toast:true, position:'top-end', icon:'success', title:data.message, showConfirmButton:false, timer:1500 });
                }
            });
        }
    });
}
</script>
@endpush
