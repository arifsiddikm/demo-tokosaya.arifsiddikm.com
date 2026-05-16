<?php
namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    /**
     * Request snap token via Riplabs API
     * Pattern identik dengan jualanebook1 yang terbukti bekerja
     */
    public function requestSnapToken(Order $order): array
    {
        $riplabsKey  = config('midtrans.riplabs_key',           env('RIPLABS_KEY'));
        $riplabsUrl  = config('midtrans.riplabs_snaptoken_url', env('RIPLABS_SNAPTOKEN_URL'));
        $orderPrefix = config('midtrans.order_prefix',          env('MIDTRANS_ORDER_PREFIX', 'TOKOSAYA'));

        // order_id WAJIB prefix TOKOSAYA agar Riplabs Payment.php route ke TokoSaya
        $midtransOrderId = $orderPrefix . '-' . $order->order_number;

        // ⚠️ FIX 1: namaproduk MAX 50 karakter (Midtrans item name limit)
        // Ambil nama produk pertama saja, jangan gabungkan semua
        $productName = $order->items->first()?->product_name ?? 'Produk Digital';
        $productName = substr($productName, 0, 50);

        // ⚠️ FIX 2: total_harga HARUS integer bulat (round), tidak boleh desimal
        // Riplabs buat 1 item_details: price=total_harga, qty=1
        // gross_amount harus = price×qty = total_harga persis (no decimal mismatch)
        $totalHarga = (int) round((float) $order->total);

        $postFields = [
            'key'         => $riplabsKey,
            'order_id'    => $midtransOrderId,
            'total_harga' => (string) $totalHarga,
            'nama'        => $order->buyer_name,
            'email'       => $order->buyer_email,
            'notelp'      => $order->buyer_phone ?? '0',
            'namaproduk'  => $productName,
        ];

        Log::info('Riplabs: requesting snap token', [
            'order'          => $order->order_number,
            'midtrans_id'    => $midtransOrderId,
            'total_harga'    => $totalHarga,
            'namaproduk'     => $productName,
            'url'            => $riplabsUrl,
        ]);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $riplabsUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $postFields,
            CURLOPT_TIMEOUT        => 30,
        ]);

        $response  = curl_exec($ch);
        $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        Log::info('Riplabs: response received', [
            'order'     => $order->order_number,
            'http_code' => $httpCode,
            'curl_error'=> $curlError ?: null,
            'raw'       => substr((string)$response, 0, 500),
        ]);

        if ($curlError) {
            return ['success' => false, 'message' => 'cURL error: ' . $curlError];
        }

        if ($httpCode !== 200 || !$response) {
            return ['success' => false, 'message' => "Server payment error HTTP {$httpCode}"];
        }

        $data      = json_decode($response, true);
        $snapToken = $data['snaptoken'] ?? $data['snap_token'] ?? null;

        // Riplabs returns: {"status":true,"message":"...","snaptoken":"uuid"}
        $statusOk = ($data['status'] ?? false) === true || ($data['status'] ?? '') === 'true';

        if (!$snapToken || !$statusOk) {
            $errMsg = $data['message'] ?? 'Gagal: ' . substr($response, 0, 200);
            Log::error('Riplabs: snap token failed', ['data' => $data]);
            return ['success' => false, 'message' => is_string($errMsg) ? $errMsg : 'Gagal mendapatkan token.'];
        }

        Log::info('Riplabs: snap token OK', ['order' => $order->order_number, 'token_prefix' => substr($snapToken, 0, 8)]);

        return [
            'success'           => true,
            'snap_token'        => $snapToken,
            'midtrans_order_id' => $midtransOrderId,
        ];
    }
}
