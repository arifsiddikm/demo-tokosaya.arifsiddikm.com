<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['product_id','order_id','user_id','reviewer_name','reviewer_email','rating','comment','status','approved_at'];
    protected $casts = ['approved_at'=>'datetime'];
    public function product() { return $this->belongsTo(Product::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function user() { return $this->belongsTo(User::class); }
}
