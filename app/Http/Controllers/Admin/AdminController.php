<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_categories' => Category::count(),
            'total_menu_items' => MenuItem::count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_reviews' => Review::count(),
            'recent_orders' => Order::with(['user', 'orderItems'])->latest()->take(5)->get(),
            'popular_items' => MenuItem::withCount('orderItems')
                ->orderBy('order_items_count', 'desc')
                ->take(5)
                ->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $credentials = $request->validate([
                'username' => 'required',
                'password' => 'required',
            ]);

            if (auth()->attempt($credentials)) {
                $user = auth()->user();
                if ($user->isAdmin()) {
                    return redirect()->route('admin.dashboard');
                } else {
                    auth()->logout();
                    return back()->withErrors(['username' => 'Access denied. Admin only.']);
                }
            }

            return back()->withErrors(['username' => 'Invalid credentials.']);
        }

        return view('admin.login');
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('admin.login');
    }
}
