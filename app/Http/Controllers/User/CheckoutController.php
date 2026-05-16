<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Services\MailService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    protected MailService $mail;
    public function __construct(MailService $mail) { $this->mail = $mail; }

    public function index()
    {
        $cartItems = $this->getCartItems();
        if ($cartItems->isEmpty()) return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
        $total     = $cartItems->sum(fn($i) => ($i->product->price_sale ?? $i->product->price) * $i->quantity);
        $user      = auth()->user();
        $banks     = BankAccount::active()->get();  // dari database
        return view('user.checkout.index', compact('cartItems','total','user','banks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buyer_name'     => 'required|string|max:255',
            'buyer_email'    => 'required|email|max:255',
            'payment_method' => 'required|in:bank_transfer,midtrans',
            'bank_choice'    => 'nullable|string',
        ]);

        $cartItems = $this->getCartItems();
        if ($cartItems->isEmpty()) return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');

        $total = $cartItems->sum(fn($i) => ($i->product->price_sale ?? $i->product->price) * $i->quantity);

        // Buat order
        $order = Order::create([
            'order_number'   => 'ORD-' . strtoupper(Str::random(8)),
            'user_id'        => auth()->id(),
            'buyer_name'     => $request->buyer_name,
            'buyer_email'    => $request->buyer_email,
            'buyer_phone'    => $request->buyer_phone,
            'payment_method' => $request->payment_method,
            'total'          => $total,
            'status'         => 'pending',
        ]);

        // Order items
        foreach ($cartItems as $item) {
            $price = $item->product->price_sale ?? $item->product->price;
            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $item->product_id,
                'product_name' => $item->product->name,
                'price'        => $price,
                'quantity'     => $item->quantity,
                'subtotal'     => $price * $item->quantity,
            ]);
            $item->product->increment('sold_count', $item->quantity);
        }

        // Payment record
        $paymentData = ['order_id' => $order->id, 'amount' => $total, 'method' => $request->payment_method, 'status' => 'pending'];

        if ($request->payment_method === 'bank_transfer') {
            // Ambil detail bank dari DB berdasarkan pilihan
            $bank = null;
            if ($request->bank_choice) {
                $bank = BankAccount::where('bank_name', $request->bank_choice)->where('is_active', true)->first();
            }
            // fallback ke bank pertama aktif
            if (!$bank) {
                $bank = BankAccount::active()->first();
            }
            if ($bank) {
                $paymentData['bank_name']         = $bank->bank_name;
                $paymentData['bank_account']      = $bank->account_number;
                $paymentData['bank_account_name'] = $bank->account_name;
            }
            $paymentData['payment_code'] = $order->order_number;
        }

        $payment = Payment::create($paymentData);

        // Clear cart
        $this->clearCart();
        $order->update(['status' => 'waiting_payment']);

        // Send emails
        try {
            $this->mail->sendOrderCreatedToAdmin($order);
            $this->mail->sendOrderCreatedToBuyer($order, $payment);
        } catch (\Exception $e) {
            \Log::error('Checkout email error: ' . $e->getMessage());
        }

        return redirect()->route('checkout.success', $order->id);
    }

    public function success(Order $order)
    {
        $order->load('items.product', 'payment');
        return view('user.checkout.success', compact('order'));
    }

    public function uploadProof(Request $request, Order $order)
    {
        $request->validate(['proof' => 'required|image|mimes:jpg,jpeg,png|max:2048']);
        $path = $request->file('proof')->store('payments', 'public');
        $order->payment()->update(['proof_image' => $path, 'status' => 'uploaded']);
        $order->update(['status' => 'waiting_payment']);
        try {
            $this->mail->sendProofUploadedToAdmin($order);
            $this->mail->sendProofUploadedToBuyer($order);
        } catch (\Exception $e) {
            \Log::error('Proof upload email error: ' . $e->getMessage());
        }
        return response()->json(['success' => true, 'message' => 'Bukti transfer berhasil diupload! Admin akan segera memproses pesanan Anda.']);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private function getCartItems()
    {
        if (auth()->check()) {
            return Cart::where('user_id', auth()->id())->with('product')->get();
        }
        return Cart::where('session_id', session('cart_session_id'))->with('product')->get();
    }

    private function clearCart(): void
    {
        if (auth()->check()) {
            Cart::where('user_id', auth()->id())->delete();
        } else {
            Cart::where('session_id', session('cart_session_id'))->delete();
        }
    }
}
