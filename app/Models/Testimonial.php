<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['order_id','user_id','buyer_name','buyer_email','avatar','content','rating','status','is_featured','approved_at'];
    protected $casts = ['approved_at'=>'datetime','is_featured'=>'boolean'];
    public function order() { return $this->belongsTo(Order::class); }
    public function user() { return $this->belongsTo(User::class); }
}
