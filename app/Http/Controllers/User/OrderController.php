<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MailService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected MailService $mail;
    public function __construct(MailService $mail) { $this->mail = $mail; }

    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items', 'payment')
            ->latest()
            ->paginate(10);
        return view('user.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);
        $order->load('items.product', 'payment', 'review', 'testimonial');
        return view('user.orders.show', compact('order'));
    }

    public function uploadProof(Request $request, Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);
        $request->validate(['proof' => 'required|image|mimes:jpg,jpeg,png|max:2048']);

        $path = $request->file('proof')->store('payments', 'public');
        $order->payment()->update(['proof_image' => $path, 'status' => 'uploaded']);
        $order->update(['status' => 'waiting_payment']);

        try {
            $this->mail->sendProofUploadedToAdmin($order);
            $this->mail->sendProofUploadedToBuyer($order);
        } catch (\Exception $e) {}

        return response()->json(['success' => true, 'message' => 'Bukti transfer berhasil diupload!']);
    }
}
