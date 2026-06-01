<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Welcome / index page (entry point for admin panel)
     */
    public function welcome()
    {
        return view('index');
    }

    /**
     * Main dashboard with stats and data
     */
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();

        $recentOrders = Order::latest()->take(5)->get();

        // Top selling products
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // Product availability
        $productsAvailability = Product::select('id', 'name', 'is_available')
            ->orderBy('name')
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalOrders',
            'pendingOrders',
            'recentOrders',
            'topProducts',
            'productsAvailability'
        ));
    }
}
