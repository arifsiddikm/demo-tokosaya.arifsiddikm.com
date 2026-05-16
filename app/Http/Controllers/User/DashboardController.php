<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $totalOrders     = Order::where('user_id', $user->id)->count();
        $completedOrders = Order::where('user_id', $user->id)->where('status', 'completed')->count();
        $pendingOrders   = Order::where('user_id', $user->id)->whereIn('status', ['pending','waiting_payment'])->count();
        $recentOrders    = Order::where('user_id', $user->id)->with('items')->latest()->take(5)->get();
        return view('user.dashboard.index', compact('user','totalOrders','completedOrders','pendingOrders','recentOrders'));
    }

    public function profile()
    {
        return view('user.dashboard.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name'     => 'required|string|max:100',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:255',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = $request->only('name','phone','address');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
