<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    // Admin Dashboard Overview
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'recentOrders' => Order::latest()->take(5)->get(),
            'totalUsers' => User::count()
        ]);
    }

    // Manage Orders
    public function orders()
    {
        return view('admin.orders.index', [
            'orders' => Order::with('user')->paginate(10)
        ]);
    }

    // Update Order Status
    public function updateOrderStatus(Order $order)
    {
        $validated = request()->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);
        
        $order->update(['status' => $validated['status']]);
        return back()->with('success', 'Order status updated');
    }

    // User Management
    public function users()
    {
        return view('admin.users.index', [
            'users' => User::where('is_admin', false)->paginate(10)
        ]);
    }
}