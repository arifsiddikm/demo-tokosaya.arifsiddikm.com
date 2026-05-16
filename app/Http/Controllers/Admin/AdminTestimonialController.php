<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class AdminTestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::with('user','order');
        if ($request->filled('status')) $query->where('status', $request->status);
        $testimonials = $query->latest()->paginate(20)->withQueryString();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function approve(Testimonial $testimonial)
    {
        $testimonial->update(['status'=>'approved','is_featured'=>true,'approved_at'=>now()]);
        return response()->json(['success'=>true,'message'=>'Testimoni disetujui dan ditampilkan di homepage.']);
    }

    public function reject(Testimonial $testimonial)
    {
        $testimonial->update(['status'=>'rejected']);
        return response()->json(['success'=>true,'message'=>'Testimoni ditolak.']);
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return response()->json(['success'=>true,'message'=>'Testimoni dihapus.']);
    }
}
