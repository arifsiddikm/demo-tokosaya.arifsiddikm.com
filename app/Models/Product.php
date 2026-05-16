<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id','name','slug','short_description','description','price','price_sale',
        'thumbnail','gallery','stock','sold_count','is_featured','is_active','type','rating_avg','rating_count'
    ];
    protected $casts = ['gallery'=>'array','is_featured'=>'boolean','is_active'=>'boolean','price'=>'decimal:2','price_sale'=>'decimal:2'];

    public function category() { return $this->belongsTo(Category::class); }
    public function files() { return $this->hasMany(ProductFile::class); }
    public function reviews() { return $this->hasMany(Review::class)->where('status','approved'); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }

    public function getEffectivePriceAttribute() {
        return $this->price_sale ?? $this->price;
    }

    public function getFormattedPriceAttribute() {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedSalePriceAttribute() {
        return $this->price_sale ? 'Rp ' . number_format($this->price_sale, 0, ',', '.') : null;
    }
}
