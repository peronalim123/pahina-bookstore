<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalOrders = Order::count();
        $totalCustomers = User::where('is_admin', false)->count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');

        $recentOrders = Order::with('user')
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();

        $topSellingBooks = Book::select('books.*', DB::raw('SUM(order_items.quantity) as total_sold'))
                              ->join('order_items', 'books.id', '=', 'order_items.book_id')
                              ->groupBy('books.id')
                              ->orderBy('total_sold', 'desc')
                              ->limit(5)
                              ->get();

        $dailyRevenue = Order::whereDate('created_at', today())
                            ->where('payment_status', 'paid')
                            ->sum('total_amount');

        $monthlyRevenue = Order::whereMonth('created_at', now()->month)
                              ->where('payment_status', 'paid')
                              ->sum('total_amount');

        return view('admin.dashboard', compact(
            'totalBooks', 'totalOrders', 'totalCustomers', 'totalRevenue',
            'recentOrders', 'topSellingBooks', 'dailyRevenue', 'monthlyRevenue'
        ));
    }
}