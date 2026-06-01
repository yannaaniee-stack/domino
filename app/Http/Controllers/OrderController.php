<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product; // Import Product Model
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Schema;

class OrderController extends Controller
{
    /**
     * Display the orders dashboard screen.
     */
    public function index()
    {
        // Fetch real available products from database inventory for the Kiosk feature
        $availableProducts = Schema::hasTable('products') 
            ? Product::where('is_available', true)->get() 
            : collect([]);

        if (Schema::hasTable('orders')) {
            $orders = Order::orderBy('id', 'desc')->get();
        } else {
            $mockOrders = collect([
                (object)[
                    'id' => 1042,
                    'customer_name' => 'Juan Dela Cruz',
                    'items' => '1x Pepperoni Pizza, 1x Coke',
                    'total_price' => 218.00,
                    'status' => 'Pending',
                    'created_at' => '2026-05-28 13:45:00'
                ]
            ]);
            $sessionOrders = collect(session('mock_orders', []));
            $orders = $mockOrders->merge($sessionOrders)->sortByDesc('id');
        }

        $metrics = [
            'total'     => $orders->count(),
            'pending'   => $orders->where('status', 'Pending')->count(),
            'cooking'   => $orders->where('status', 'Preparing')->count(),
            'completed' => $orders->where('status', 'Delivered')->count(),
        ];

        return view('orders', compact('orders', 'metrics', 'availableProducts'));
    }

    /**
     * Store a newly created order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'items'         => 'required|string',
            'total_price'   => 'required|numeric|min:0',
            'status'        => 'required|string|in:Pending,Preparing,Out for Delivery,Delivered'
        ]);

        if (Schema::hasTable('orders')) {
            Order::create($validated);
        } else {
            $sessionOrders = session('mock_orders', []);
            $newOrder = (object)[
                'id' => count($sessionOrders) + 1043,
                'customer_name' => $validated['customer_name'],
                'items' => $validated['items'],
                'total_price' => (float)$validated['total_price'],
                'status' => $validated['status'],
                'created_at' => now()->format('Y-m-d H:i:s'),
            ];
            $sessionOrders[] = $newOrder;
            session(['mock_orders' => $sessionOrders]);
        }

        return redirect()->back()->with('success', 'Kiosk order generated and injected into operational queue!');
    }

    /**
     * Update order workflow state tracking.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:Pending,Preparing,Out for Delivery,Delivered,Cancelled'
        ]);

        if (Schema::hasTable('orders')) {
            $order = Order::findOrFail($id);
            $order->status = $validated['status'];
            $order->save();
        } else {
            $sessionOrders = session('mock_orders', []);
            foreach ($sessionOrders as $order) {
                if ($order->id == $id) {
                    $order->status = $validated['status'];
                }
            }
            session(['mock_orders' => $sessionOrders]);
        }

        return redirect()->back()->with('success', "Order #{$id} state transitioned to: {$validated['status']}!");
    }
}