<?php
namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailService
{
    protected PHPMailer $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->mailer->isSMTP();
        $this->mailer->Host       = env('MAIL_HOST', 'smtp.hostinger.com');
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = env('MAIL_USERNAME', 'noreply@arifsiddikm.com');
        $this->mailer->Password   = env('MAIL_PASSWORD', 'SatuDua345!!');
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $this->mailer->Port       = (int) env('MAIL_PORT', 465);
        $this->mailer->CharSet    = 'UTF-8';
        $this->mailer->setFrom(env('MAIL_USERNAME'), env('APP_NAME', 'TokoSaya'));
    }

    public function send(string $to, string $toName, string $subject, string $body, array $attachments = []): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->clearAttachments();
            $this->mailer->addAddress($to, $toName);
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $subject;
            $this->mailer->Body    = $body;

            foreach ($attachments as $att) {
                if (!empty($att['path']) && file_exists($att['path'])) {
                    $this->mailer->addAttachment($att['path'], $att['name'] ?? basename($att['path']));
                }
            }

            $this->mailer->send();
            return true;
        } catch (Exception $e) {
            \Log::error('MailService Error: ' . $e->getMessage());
            return false;
        }
    }

    // ── Helper: kumpulkan semua lampiran file dari semua item pesanan ──────────
    protected function collectAttachments(\App\Models\Order $order): array
    {
        $attachments = [];
        foreach ($order->items as $item) {
            if (!$item->product) continue;
            foreach ($item->product->files as $file) {
                $path = storage_path('app/public/' . $file->file_path);
                if (file_exists($path)) {
                    $attachments[] = [
                        'path' => $path,
                        'name' => $file->file_name ?? basename($file->file_path),
                    ];
                }
            }
        }
        return $attachments;
    }

    // ── Email Templates ────────────────────────────────────────────────────────

    public function sendOrderCreatedToAdmin(\App\Models\Order $order): bool
    {
        $method = $order->payment_method === 'bank_transfer' ? 'Transfer Bank' : 'Midtrans';
        $subject = "🛍️ Pesanan Baru #{$order->order_number} - TokoSaya";
        $body = $this->wrapTemplate("Pesanan Baru Masuk", "
            <p>Halo Admin,</p>
            <p>Ada pesanan baru masuk dari <strong>{$order->buyer_name}</strong>.</p>
            <table style='width:100%;border-collapse:collapse;margin:12px 0;'>
                <tr><td style='padding:8px;border:1px solid #e2e8f0;color:#6b7280;'>No. Pesanan</td><td style='padding:8px;border:1px solid #e2e8f0;font-weight:700;'>{$order->order_number}</td></tr>
                <tr><td style='padding:8px;border:1px solid #e2e8f0;color:#6b7280;'>Pembeli</td><td style='padding:8px;border:1px solid #e2e8f0;'>{$order->buyer_name}</td></tr>
                <tr><td style='padding:8px;border:1px solid #e2e8f0;color:#6b7280;'>Email</td><td style='padding:8px;border:1px solid #e2e8f0;'>{$order->buyer_email}</td></tr>
                <tr><td style='padding:8px;border:1px solid #e2e8f0;color:#6b7280;'>Total</td><td style='padding:8px;border:1px solid #e2e8f0;font-weight:700;color:#16a34a;'>{$order->formatted_total}</td></tr>
                <tr><td style='padding:8px;border:1px solid #e2e8f0;color:#6b7280;'>Metode</td><td style='padding:8px;border:1px solid #e2e8f0;'>{$method}</td></tr>
            </table>
            <p><a href='" . url('/admin/orders/'.$order->id) . "' style='background:#16a34a;color:white;padding:10px 20px;border-radius:6px;text-decoration:none;display:inline-block;'>Lihat & Konfirmasi Pesanan</a></p>
        ");
        return $this->send(env('ADMIN_EMAIL'), 'Admin TokoSaya', $subject, $body);
    }

    public function sendOrderCreatedToBuyer(\App\Models\Order $order, \App\Models\Payment $payment): bool
    {
        $bankInfo = '';
        if ($payment->method === 'bank_transfer') {
            $bankInfo = "
                <div style='background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:16px;margin:12px 0;'>
                    <p style='font-weight:700;color:#1e40af;margin:0 0 8px;'>🏦 Transfer ke Rekening Berikut</p>
                    <p style='margin:4px 0;color:#1e40af;'>Bank: <strong>{$payment->bank_name}</strong></p>
                    <p style='margin:4px 0;color:#1e40af;'>No. Rekening: <strong>{$payment->bank_account}</strong></p>
                    <p style='margin:4px 0;color:#1e40af;'>Atas Nama: <strong>{$payment->bank_account_name}</strong></p>
                    <p style='margin:8px 0 0;font-size:18px;font-weight:900;color:#1e40af;'>{$order->formatted_total}</p>
                </div>
                <p>Setelah transfer, silakan upload bukti transfer di halaman pesanan Anda.</p>
            ";
        } else {
            $bankInfo = "<p>Silakan selesaikan pembayaran melalui Midtrans sesuai instruksi yang diberikan.</p>";
        }

        $itemsHtml = '';
        foreach ($order->items as $item) {
            $itemsHtml .= "<li>{$item->product_name} <span style='color:#6b7280;'>×{$item->quantity}</span></li>";
        }

        $subject = "✅ Pesanan #{$order->order_number} Berhasil Dibuat - TokoSaya";
        $body = $this->wrapTemplate("Pesanan Berhasil Dibuat", "
            <p>Halo <strong>{$order->buyer_name}</strong>,</p>
            <p>Terima kasih telah berbelanja di TokoSaya! Pesanan Anda telah berhasil dibuat.</p>
            <p><strong>Produk yang dipesan:</strong></p>
            <ul style='color:#374151;'>{$itemsHtml}</ul>
            {$bankInfo}
        ");
        return $this->send($order->buyer_email, $order->buyer_name, $subject, $body);
    }

    public function sendProofUploadedToAdmin(\App\Models\Order $order): bool
    {
        $subject = "📤 Bukti Transfer Diupload - #{$order->order_number}";
        $body = $this->wrapTemplate("Bukti Transfer Diupload", "
            <p>Halo Admin,</p>
            <p>Pembeli <strong>{$order->buyer_name}</strong> telah mengupload bukti transfer untuk pesanan <strong>#{$order->order_number}</strong>.</p>
            <p>Segera cek dan konfirmasi pembayaran agar produk bisa langsung dikirim ke pembeli.</p>
            <p><a href='" . url('/admin/orders/'.$order->id) . "' style='background:#16a34a;color:white;padding:10px 20px;border-radius:6px;text-decoration:none;display:inline-block;'>Konfirmasi Sekarang</a></p>
        ");
        return $this->send(env('ADMIN_EMAIL'), 'Admin TokoSaya', $subject, $body);
    }

    public function sendProofUploadedToBuyer(\App\Models\Order $order): bool
    {
        $subject = "📬 Bukti Transfer Diterima - #{$order->order_number}";
        $body = $this->wrapTemplate("Bukti Transfer Diterima", "
            <p>Halo <strong>{$order->buyer_name}</strong>,</p>
            <p>Bukti transfer Anda untuk pesanan <strong>#{$order->order_number}</strong> telah kami terima.</p>
            <p>Kami sedang memproses konfirmasi. Setelah dikonfirmasi, produk digital akan langsung dikirim ke email ini.</p>
        ");
        return $this->send($order->buyer_email, $order->buyer_name, $subject, $body);
    }

    public function sendOrderCompletedToAdmin(\App\Models\Order $order): bool
    {
        $subject = "🎉 Pesanan Selesai & Produk Terkirim - #{$order->order_number}";
        $body = $this->wrapTemplate("Pesanan Selesai", "
            <p>Halo Admin,</p>
            <p>Pesanan <strong>#{$order->order_number}</strong> dari <strong>{$order->buyer_name}</strong> telah diselesaikan.</p>
            <p>Produk digital telah dikirim ke email pembeli: <strong>{$order->buyer_email}</strong></p>
        ");
        return $this->send(env('ADMIN_EMAIL'), 'Admin TokoSaya', $subject, $body);
    }

    /**
     * Kirim email selesai ke pembeli + LAMPIRKAN semua file dari semua produk yang dibeli
     * Support multi-item, multi-file per item
     */
    public function sendOrderCompletedToBuyer(\App\Models\Order $order): bool
    {
        // Kumpulkan semua file dari semua produk di pesanan ini
        $attachments = $this->collectAttachments($order);

        // Build daftar produk + file
        $itemsHtml = '';
        foreach ($order->items as $item) {
            $files = $item->product?->files ?? collect();
            $fileList = '';
            foreach ($files as $f) {
                $fileList .= "<li style='color:#6b7280;font-size:13px;'>📎 {$f->file_name}</li>";
            }
            if ($fileList) {
                $fileList = "<ul style='margin:4px 0 0 16px;'>{$fileList}</ul>";
            }
            $itemsHtml .= "
                <li style='margin-bottom:8px;'>
                    <strong>{$item->product_name}</strong> ×{$item->quantity}
                    {$fileList}
                </li>
            ";
        }

        $attachNote = count($attachments) > 0
            ? "<div style='background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:14px;margin:12px 0;'>
                <p style='font-weight:700;color:#166534;margin:0 0 4px;'>✅ File digital terlampir di email ini!</p>
                <p style='color:#166534;font-size:13px;margin:0;'>Simpan file dengan baik. Jika ada masalah, hubungi kami via WhatsApp.</p>
               </div>"
            : "<p style='color:#6b7280;font-size:14px;'>File akan segera dikirim terpisah atau dapat diunduh di akun Anda.</p>";

        $subject = "🎉 Pembayaran Dikonfirmasi - Produk Digital Siap! #{$order->order_number}";
        $body = $this->wrapTemplate("Produk Digital Anda Siap!", "
            <p>Halo <strong>{$order->buyer_name}</strong>,</p>
            <p>Selamat! 🎉 Pembayaran Anda untuk pesanan <strong>#{$order->order_number}</strong> telah dikonfirmasi.</p>
            <p><strong>Produk yang Anda beli:</strong></p>
            <ul style='color:#374151;line-height:1.8;'>{$itemsHtml}</ul>
            {$attachNote}
            <p>Terima kasih telah berbelanja di <strong>TokoSaya</strong>! Jangan lupa berikan ulasan ya 😊</p>
            <p><a href='" . url('/dashboard/orders') . "' style='background:#16a34a;color:white;padding:10px 20px;border-radius:6px;text-decoration:none;display:inline-block;'>Lihat Pesanan Saya</a></p>
        ");

        return $this->send($order->buyer_email, $order->buyer_name, $subject, $body, $attachments);
    }

    protected function wrapTemplate(string $title, string $content): string
    {
        return "
        <!DOCTYPE html>
        <html>
        <head><meta charset='UTF-8'><meta name='viewport' content='width=device-width,initial-scale=1'></head>
        <body style='font-family:Arial,sans-serif;background:#f8fafc;margin:0;padding:20px 0;'>
            <div style='max-width:600px;margin:0 auto;background:white;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);'>
                <div style='background:linear-gradient(135deg,#052e16,#15803d);padding:24px 32px;'>
                    <h1 style='color:white;margin:0;font-size:20px;'>🛍️ TokoSaya</h1>
                    <p style='color:rgba(255,255,255,0.75);margin:4px 0 0;font-size:13px;'>Toko Produk Digital Terpercaya</p>
                </div>
                <div style='padding:32px;'>
                    <h2 style='color:#1a202c;margin-top:0;font-size:18px;border-bottom:2px solid #f0fdf4;padding-bottom:12px;'>{$title}</h2>
                    <div style='color:#374151;line-height:1.75;'>{$content}</div>
                </div>
                <div style='background:#f8fafc;padding:16px 32px;border-top:1px solid #e2e8f0;text-align:center;'>
                    <p style='color:#9ca3af;font-size:12px;margin:0;'>© " . date('Y') . " TokoSaya. Semua hak dilindungi.</p>
                    <p style='color:#9ca3af;font-size:12px;margin:4px 0 0;'>Email ini dikirim otomatis, harap tidak membalas langsung.</p>
                </div>
            </div>
        </body>
        </html>";
    }
}
