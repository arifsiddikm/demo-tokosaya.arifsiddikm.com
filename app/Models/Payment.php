<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id','payment_code','method','bank_name','bank_account','bank_account_name',
        'amount','proof_image','status','midtrans_transaction_id','midtrans_payment_type',
        'midtrans_response','confirmed_at','confirmed_by','admin_notes'
    ];
    protected $casts = ['confirmed_at'=>'datetime','amount'=>'decimal:2','midtrans_response'=>'array'];
    public function order() { return $this->belongsTo(Order::class); }
    public function confirmedBy() { return $this->belongsTo(User::class,'confirmed_by'); }
}
