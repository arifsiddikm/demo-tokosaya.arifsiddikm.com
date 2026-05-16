<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Review;
use App\Models\Testimonial;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders'       => Order::count(),
            'total_revenue'      => Order::where('status', 'completed')->sum('total'),
            'total_products'     => Product::where('is_active', true)->count(),
            'total_users'        => User::where('role', 'user')->count(),
            'pending_orders'     => Order::whereIn('status', ['pending','waiting_payment'])->count(),
            'pending_reviews'    => Review::where('status', 'pending')->count(),
            'pending_testimonials' => Testimonial::where('status', 'pending')->count(),
            'completed_orders'   => Order::where('status', 'completed')->count(),
        ];

        // Monthly revenue chart (last 6 months)
        $monthlyRevenue = Order::where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('year','month')
            ->orderBy('year')->orderBy('month')
            ->get();

        // Order status chart
        $orderStatusData = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        // Recent orders
        $recentOrders = Order::with('items')->latest()->take(10)->get();

        // Top products
        $topProducts = Product::withCount(['orderItems as sold_total' => fn($q) => $q->select(DB::raw('SUM(quantity)'))])
            ->orderByDesc('sold_total')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'stats', 'monthlyRevenue', 'orderStatusData', 'recentOrders', 'topProducts'
        ));
    }
}
