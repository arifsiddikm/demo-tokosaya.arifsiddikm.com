<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo   = $request->get('date_to', now()->toDateString());

        $orders = Order::whereBetween('created_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])
            ->with('items','payment')
            ->latest()
            ->get();

        $stats = [
            'total_orders'    => $orders->count(),
            'total_revenue'   => $orders->where('status','completed')->sum('total'),
            'total_paid'      => $orders->whereIn('status',['paid','completed'])->count(),
            'total_pending'   => $orders->whereIn('status',['pending','waiting_payment'])->count(),
            'total_cancelled' => $orders->where('status','cancelled')->count(),
        ];

        return view('admin.reports.index', compact('orders','stats','dateFrom','dateTo'));
    }

    public function exportPdf(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo   = $request->get('date_to', now()->toDateString());

        $orders = Order::whereBetween('created_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])
            ->with('items','payment')
            ->latest()
            ->get();

        $stats = [
            'total_orders'  => $orders->count(),
            'total_revenue' => $orders->where('status','completed')->sum('total'),
        ];

        $pdf = Pdf::loadView('admin.reports.pdf', compact('orders','stats','dateFrom','dateTo'))
            ->setPaper('a4','landscape');

        return $pdf->download('laporan-tokosaya-'.$dateFrom.'-'.$dateTo.'.pdf');
    }

    public function exportExcel(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo   = $request->get('date_to', now()->toDateString());

        $orders = Order::whereBetween('created_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])
            ->with('items','payment')
            ->latest()
            ->get();

        $filename = 'laporan-tokosaya-'.$dateFrom.'-'.$dateTo.'.csv';
        $headers  = ['Content-Type'=>'text/csv','Content-Disposition'=>'attachment; filename="'.$filename.'"'];

        $callback = function() use ($orders) {
            $file = fopen('php://output','w');
            fputcsv($file, ['No. Pesanan','Pembeli','Email','Total','Metode','Status','Tanggal']);
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    $order->buyer_name,
                    $order->buyer_email,
                    $order->total,
                    $order->payment_method,
                    $order->status,
                    $order->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
