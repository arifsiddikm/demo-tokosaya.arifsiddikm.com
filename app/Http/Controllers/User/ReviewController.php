<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);
        abort_if($order->status !== 'completed', 403, 'Pesanan belum selesai.');

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'required|string|min:10',
        ]);

        Review::updateOrCreate(
            ['order_id' => $order->id, 'product_id' => $request->product_id],
            [
                'user_id'        => auth()->id(),
                'reviewer_name'  => auth()->user()->name,
                'reviewer_email' => auth()->user()->email,
                'rating'         => $request->rating,
                'comment'        => $request->comment,
                'status'         => 'pending',
            ]
        );

        return response()->json(['success' => true, 'message' => 'Ulasan berhasil dikirim, menunggu persetujuan admin.']);
    }

    public function storeTestimonial(Request $request, Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);

        $request->validate([
            'content' => 'required|string|min:10',
            'rating'  => 'required|integer|min:1|max:5',
        ]);

        Testimonial::updateOrCreate(
            ['order_id' => $order->id],
            [
                'user_id'      => auth()->id(),
                'buyer_name'   => auth()->user()->name,
                'buyer_email'  => auth()->user()->email,
                'content'      => $request->content,
                'rating'       => $request->rating,
                'status'       => 'pending',
            ]
        );

        return response()->json(['success' => true, 'message' => 'Testimoni berhasil dikirim, menunggu persetujuan admin.']);
    }
}
