<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number','user_id','buyer_name','buyer_email','buyer_phone',
        'subtotal','discount','total','payment_method','status','notes','paid_at','completed_at'
    ];
    protected $casts = ['paid_at'=>'datetime','completed_at'=>'datetime','subtotal'=>'decimal:2','total'=>'decimal:2'];

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function payment() { return $this->hasOne(Payment::class); }
    public function review() { return $this->hasOne(Review::class); }
    public function testimonial() { return $this->hasOne(Testimonial::class); }

    public function getFormattedTotalAttribute() {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    public function getStatusLabelAttribute() {
        return match($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'waiting_payment' => 'Menunggu Konfirmasi',
            'paid' => 'Sudah Dibayar',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'refund' => 'Refund',
            default => ucfirst($this->status),
        };
    }

    public static function generateOrderNumber() {
        return 'TS-' . strtoupper(uniqid()) . '-' . date('Ymd');
    }
}
