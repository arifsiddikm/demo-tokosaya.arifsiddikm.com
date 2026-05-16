<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    private function getSessionId(): string
    {
        if (!session()->has('cart_session_id')) {
            session(['cart_session_id' => Str::uuid()]);
        }
        return session('cart_session_id');
    }

    private function cartQuery()
    {
        if (auth()->check()) {
            return Cart::where('user_id', auth()->id());
        }
        return Cart::where('session_id', $this->getSessionId());
    }

    public function index()
    {
        $cartItems = $this->cartQuery()->with('product.category')->get();
        $total     = $cartItems->sum(fn($i) => ($i->product->price_sale ?? $i->product->price) * $i->quantity);
        return view('user.cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if (!$product->is_active) {
            return response()->json(['success' => false, 'message' => 'Produk tidak tersedia.'], 400);
        }

        // ── Cek apakah produk sudah pernah dibeli ──
        if (auth()->check()) {
            $alreadyBought = Order::where('user_id', auth()->id())
                ->whereIn('status', ['paid', 'completed', 'processing'])
                ->whereHas('items', fn($q) => $q->where('product_id', $product->id))
                ->exists();

            if ($alreadyBought) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah memiliki produk ini. Unduh di halaman pesanan.',
                    'already_bought' => true,
                ], 400);
            }
        }

        $where = auth()->check()
            ? ['user_id' => auth()->id(), 'product_id' => $product->id]
            : ['session_id' => $this->getSessionId(), 'product_id' => $product->id];

        $cart = Cart::firstOrNew($where);
        $cart->quantity = ($cart->quantity ?? 0) + ($request->quantity ?? 1);
        if (auth()->check()) $cart->user_id = auth()->id();
        else $cart->session_id = $this->getSessionId();
        $cart->product_id = $product->id;
        $cart->save();

        $count = $this->cartQuery()->sum('quantity');
        return response()->json([
            'success'    => true,
            'message'    => 'Produk ditambahkan ke keranjang!',
            'cart_count' => $count,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $cart = $this->cartQuery()->findOrFail($id);
        $cart->update(['quantity' => $request->quantity]);
        return response()->json(['success' => true]);
    }

    public function remove($id)
    {
        $this->cartQuery()->findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Item dihapus dari keranjang.']);
    }

    public function clear()
    {
        $this->cartQuery()->delete();
        return response()->json(['success' => true]);
    }
}
