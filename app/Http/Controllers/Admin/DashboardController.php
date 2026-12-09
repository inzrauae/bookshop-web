<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $valid = Order::where('status', '!=', 'cancelled');

        return view('admin.dashboard', [
            'stats' => [
                'revenue' => (clone $valid)->sum('total'),
                'revenue_month' => (clone $valid)->where('created_at', '>=', now()->startOfMonth())->sum('total'),
                'orders' => Order::count(),
                'pending' => Order::where('status', 'pending')->count(),
                'books' => Book::count(),
                'out_of_stock' => Book::where('stock', '<=', 0)->count(),
                'customers' => User::where('is_admin', false)->count(),
                'messages' => ContactMessage::where('is_read', false)->count(),
            ],
            'recentOrders' => Order::latest()->take(8)->get(),
            'lowStock' => Book::where('is_active', true)->where('stock', '<=', 2)->orderBy('stock')->take(8)->get(),
        ]);
    }
}
