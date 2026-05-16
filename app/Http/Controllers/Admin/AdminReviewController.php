<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with('product','user');
        if ($request->filled('status')) $query->where('status', $request->status);
        $reviews = $query->latest()->paginate(20)->withQueryString();
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update(['status'=>'approved','approved_at'=>now()]);
        // Recalculate product rating
        $product = $review->product;
        $avg = Review::where('product_id',$product->id)->where('status','approved')->avg('rating');
        $cnt = Review::where('product_id',$product->id)->where('status','approved')->count();
        $product->update(['rating_avg'=>round($avg,1),'rating_count'=>$cnt]);
        return response()->json(['success'=>true,'message'=>'Ulasan disetujui.']);
    }

    public function reject(Review $review)
    {
        $review->update(['status'=>'rejected']);
        return response()->json(['success'=>true,'message'=>'Ulasan ditolak.']);
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return response()->json(['success'=>true,'message'=>'Ulasan dihapus.']);
    }
}
