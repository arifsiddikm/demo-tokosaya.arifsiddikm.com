<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProductFile extends Model
{
    protected $fillable = ['product_id','file_name','file_path','file_type','file_size','label'];
    public function product() { return $this->belongsTo(Product::class); }
}
