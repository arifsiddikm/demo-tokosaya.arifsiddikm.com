<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MailService;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    protected MailService $mail;
    public function __construct(MailService $mail) { $this->mail = $mail; }

    public function index(Request $request)
    {
        $query = Order::with('payment')->latest();
        if ($request->filled('search'))
            $query->where(fn($q) => $q->where('order_number','like','%'.$request->search.'%')
                ->orWhere('buyer_name','like','%'.$request->search.'%')
                ->orWhere('buyer_email','like','%'.$request->search.'%'));
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('method')) $query->where('payment_method', $request->method);
        $orders = $query->paginate(20)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product.files','payment','user','review','testimonial');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Konfirmasi pembayaran → langsung complete + kirim email + lampiran semua file produk
     * (Bank transfer manual maupun fallback)
     */
    public function confirmPayment(Request $request, Order $order)
    {
        $request->validate(['admin_notes' => 'nullable|string|max:500']);

        // Update payment record
        $paymentUpdate = [
            'status'       => 'confirmed',
            'confirmed_at' => now(),
            'confirmed_by' => auth()->id(),
            'admin_notes'  => $request->admin_notes,
        ];
        if ($request->hasFile('proof_image')) {
            $request->validate(['proof_image' => 'image|mimes:jpg,jpeg,png|max:2048']);
            $paymentUpdate['proof_image'] = $request->file('proof_image')->store('payments', 'public');
        }
        $order->payment()->update($paymentUpdate);

        // Langsung selesaikan pesanan
        $order->update([
            'status'       => 'completed',
            'paid_at'      => now(),
            'completed_at' => now(),
        ]);

        // Load semua file produk dari semua item pesanan
        $order->load('items.product.files');

        // Kirim email + semua lampiran produk ke pembeli
        try {
            $this->mail->sendOrderCompletedToAdmin($order);
            $this->mail->sendOrderCompletedToBuyer($order); // multi-file
        } catch (\Exception $e) {
            \Log::error('confirmPayment email error: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran dikonfirmasi & produk digital dikirim ke email pembeli!'
        ]);
    }

    /**
     * Complete manual (jarang dipakai, tapi tetap ada sebagai fallback)
     * Misal: pesanan Midtrans yang perlu di-complete manual
     */
    public function complete(Order $order)
    {
        $order->update(['status' => 'completed', 'completed_at' => now()]);
        $order->load('items.product.files');

        try {
            $this->mail->sendOrderCompletedToAdmin($order);
            $this->mail->sendOrderCompletedToBuyer($order);
        } catch (\Exception $e) {
            \Log::error('Complete order email error: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesanan selesai dan produk digital dikirim ke email pembeli!'
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,waiting_payment,paid,processing,completed,cancelled,refund']);
        $order->update(['status' => $request->status]);
        return response()->json(['success' => true, 'message' => 'Status pesanan diperbarui.']);
    }
}
