<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\MailService;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(
        private MidtransService $midtrans,
        private MailService     $mail,
    ) {}

    /**
     * POST /payment/snap-token
     * Dipanggil via JS fetch dari halaman payment/success
     */
    public function getSnapToken(Request $request)
    {
        $request->validate(['order_id' => 'required|exists:orders,id']);

        $order = Order::with('items')->findOrFail($request->order_id);

        // Auth check
        if (auth()->check() && $order->user_id && $order->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        // Reuse snap token yang sudah ada jika masih pending
        $existingPayment = $order->payment;
        if ($existingPayment?->payment_code && $existingPayment->status === 'pending') {
            return response()->json([
                'success'    => true,
                'snap_token' => $existingPayment->payment_code,
                'client_key' => config('midtrans.client_key', env('MIDTRANS_CLIENT_KEY')),
                'snap_js'    => config('midtrans.snap_js_url', env('MIDTRANS_SNAP_JS_URL', 'https://app.sandbox.midtrans.com/snap/snap.js')),
            ]);
        }

        $result = $this->midtrans->requestSnapToken($order);

        if (!$result['success']) {
            return response()->json(['success' => false, 'message' => $result['message']], 500);
        }

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'payment_code' => $result['snap_token'],
                'method'       => 'midtrans',
                'amount'       => $order->total,
                'status'       => 'pending',
            ]
        );

        return response()->json([
            'success'    => true,
            'snap_token' => $result['snap_token'],
            'order_id'   => $result['midtrans_order_id'],
            'client_key' => config('midtrans.client_key', env('MIDTRANS_CLIENT_KEY')),
            'snap_js'    => config('midtrans.snap_js_url', env('MIDTRANS_SNAP_JS_URL', 'https://app.sandbox.midtrans.com/snap/snap.js')),
        ]);
    }

    /**
     * POST /payment/midtrans-success
     * JS onSuccess fallback — update status dari browser
     */
    public function midtransSuccess(Request $request)
    {
        $midtransOrderId = $request->input('order_id', '');
        $snapToken       = $request->input('snap_token', '');

        $orderNumber = preg_replace('/^TOKOSAYA-/', '', $midtransOrderId);

        $order = Order::with('items.product.files')
            ->where('order_number', $orderNumber)->first();

        if (!$order && $snapToken) {
            $pay = Payment::where('payment_code', $snapToken)->first();
            if ($pay) $order = Order::with('items.product.files')->find($pay->order_id);
        }

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order tidak ditemukan.'], 404);
        }

        if ($order->status === 'completed') {
            return response()->json([
                'success'     => true,
                'already'     => true,
                'redirect_to' => route('payment.finish_redirect') . '?order_id=' . $midtransOrderId . '&transaction_status=settlement',
            ]);
        }

        $order->update(['status' => 'completed', 'paid_at' => now(), 'completed_at' => now()]);
        $order->payment()->update(['status' => 'confirmed', 'confirmed_at' => now()]);

        try {
            $this->mail->sendOrderCompletedToAdmin($order);
            $this->mail->sendOrderCompletedToBuyer($order);
        } catch (\Throwable $e) {
            Log::warning('Email midtrans-success: ' . $e->getMessage());
        }

        return response()->json([
            'success'     => true,
            'redirect_to' => route('payment.finish_redirect') . '?order_id=' . $midtransOrderId . '&transaction_status=settlement',
        ]);
    }

    /**
     * POST /payment/callback  (no CSRF)
     * Callback dari Riplabs setelah Midtrans settlement
     * Riplabs kirim: key, transaction_status, payment_type, order_id
     */
    public function callback(Request $request)
    {
        $key = $request->input('key', '');
        if ($key !== config('midtrans.callback_key', env('MIDTRANS_CALLBACK_KEY'))) {
            Log::warning('Payment callback: invalid key');
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $transactionStatus = $request->input('transaction_status', '');
        $paymentType       = $request->input('payment_type', '');
        $midtransOrderId   = $request->input('order_id', '');

        if (!$transactionStatus || !$midtransOrderId) {
            return response()->json(['success' => false, 'message' => 'Parameter tidak lengkap'], 422);
        }

        Log::info('Payment callback', compact('transactionStatus', 'paymentType', 'midtransOrderId'));

        $orderNumber = preg_replace('/^TOKOSAYA-/', '', $midtransOrderId);
        $order = Order::with('items.product.files')->where('order_number', $orderNumber)->first();

        if (!$order) {
            Log::warning('Callback: order not found', ['id' => $midtransOrderId]);
            return response()->json(['success' => false, 'message' => 'Order tidak ditemukan'], 404);
        }

        switch ($transactionStatus) {
            case 'settlement':
            case 'capture':
                if ($order->status === 'completed') {
                    return response()->json(['success' => true, 'message' => 'Sudah diproses']);
                }
                $order->update(['status' => 'completed', 'paid_at' => now(), 'completed_at' => now()]);
                $order->payment()->update(['status' => 'confirmed', 'midtrans_payment_type' => $paymentType, 'confirmed_at' => now()]);
                try {
                    $this->mail->sendOrderCompletedToAdmin($order);
                    $this->mail->sendOrderCompletedToBuyer($order);
                } catch (\Throwable $e) {
                    Log::warning('Email callback: ' . $e->getMessage());
                }
                return response()->json(['success' => true, 'message' => 'Pembayaran berhasil dikonfirmasi']);

            case 'pending':
                $order->update(['status' => 'waiting_payment']);
                $order->payment()->update(['midtrans_payment_type' => $paymentType]);
                return response()->json(['success' => true, 'message' => 'Pending']);

            case 'deny':
            case 'cancel':
            case 'expire':
                $order->update(['status' => 'cancelled']);
                $order->payment()->update(['status' => 'failed']);
                return response()->json(['success' => true, 'message' => 'Dibatalkan/expire']);

            default:
                return response()->json(['success' => true, 'message' => 'Status tidak dikenal']);
        }
    }

    /**
     * GET /payment/finish-redirect?order_id=TOKOSAYA-ORD-xxx&transaction_status=settlement
     * Redirect dari Riplabs setelah user selesai bayar di Midtrans popup
     */
    public function finishRedirect(Request $request)
    {
        $midtransOrderId = $request->query('order_id', '');
        $txStatus        = $request->query('transaction_status', '');

        Log::info('finishRedirect', compact('midtransOrderId', 'txStatus'));

        $orderNumber = preg_replace('/^TOKOSAYA-/', '', $midtransOrderId);
        $order = Order::with('items.product', 'payment')
            ->where('order_number', $orderNumber)->first()
            ?? Order::with('items.product', 'payment')->where('order_number', $midtransOrderId)->first();

        if (!$order) {
            return redirect()->route('home')->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('user.checkout.success', compact('order'));
    }

    /**
     * GET /payment/finish/{order}
     */
    public function finish(Order $order)
    {
        $order->load('items.product', 'payment');
        return view('user.checkout.success', compact('order'));
    }

    /**
     * GET /payment/status/{order}
     * Polling dari JS
     */
    public function checkStatus(Order $order)
    {
        $order->load('payment');
        return response()->json([
            'success'        => true,
            'order_status'   => $order->status,
            'payment_status' => $order->payment?->status,
            'is_paid'        => in_array($order->status, ['paid', 'completed']),
        ]);
    }
}
