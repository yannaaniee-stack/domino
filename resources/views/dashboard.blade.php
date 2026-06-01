<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Domino's Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Custom Scrollbar for Sidebar */
        aside::-webkit-scrollbar {
            width: 8px;
        }
        aside::-webkit-scrollbar-track {
            background: #0B1F3A; /* Domino’s blue */
        }
        aside::-webkit-scrollbar-thumb {
            background-color: #E31837; /* Domino’s red */
            border-radius: 4px;
        }
        aside::-webkit-scrollbar-thumb:hover {
            background-color: #c4162f; /* darker red */
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-gray-100 font-sans">

<div class="flex">

    <!-- SIDEBAR -->
    <aside class="fixed top-0 left-0 h-screen w-64 bg-[#0B1F3A] text-white flex flex-col shadow-2xl overflow-y-auto">
        <div class="p-6 border-b border-white/10">
            <h1 class="text-2xl font-black">🍕 Domino’s Admin</h1>
            <p class="text-xs text-gray-300 mt-1">Kiosk Management System</p>
        </div>

        <nav class="flex-1 p-4 space-y-2">
        <a href="{{ route('admin.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition">
            🏠 Home
        </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-red-600 font-bold shadow-lg">
                📊 Dashboard
            </a>
            <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition">
                📦 Orders
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition">
                🍕 Products
            </a>
            <a href="{{ route('admin.inventory.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition">
                📋 Inventory
            </a>
        </nav>

          <!-- FOOTER -->
        <div class="p-4 border-t border-white/10">

            <div class="bg-white/10 rounded-2xl p-4">
                <p class="font-semibold text-sm">Admin Console</p>
                <p class="text-xs text-gray-300">manager@dominos.test</p>
            </div>

        </div>

    </aside>

   

    <!-- MAIN -->
    <main class="flex-1 ml-64 p-8 overflow-y-auto">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-4xl font-black text-gray-800">Dashboard Overview</h2>
                <p class="text-gray-500">Real-time Domino’s kiosk performance system</p>
            </div>
            <div class="flex gap-3">
                <input type="text"
                       placeholder="Search..."
                       class="px-4 py-3 rounded-xl border shadow-sm focus:ring-2 focus:ring-red-500">
               
            </div>
        </div>

        <!-- STATS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-3xl p-6 shadow-md border-l-4 border-red-600">
                <p class="text-gray-500 text-sm">Total Orders</p>
                <h3 class="text-3xl font-black mt-2">{{ $totalOrders }}</h3>
                <span class="text-xs text-green-600 font-bold">Live</span>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-md border-l-4 border-blue-600">
                <p class="text-gray-500 text-sm">Total Products</p>
                <h3 class="text-3xl font-black mt-2">{{ $totalProducts }}</h3>
                <span class="text-xs text-blue-600 font-bold">Inventory</span>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-md border-l-4 border-yellow-500">
                <p class="text-gray-500 text-sm">Pending Orders</p>
                <h3 class="text-3xl font-black mt-2">{{ $pendingOrders }}</h3>
                <span class="text-xs text-yellow-600 font-bold">Waiting</span>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-md border-l-4 border-green-600">
                <p class="text-gray-500 text-sm">System Status</p>
                <h3 class="text-3xl font-black text-green-600">ONLINE</h3>
                <span class="text-xs text-green-600 font-bold">Active</span>
            </div>
        </div>

        <!-- ORDERS + TOP PRODUCTS -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
            <!-- ORDERS -->
            <div class="xl:col-span-2 bg-white rounded-3xl p-6 shadow-lg">
                <h3 class="text-2xl font-bold mb-6">Recent Orders</h3>
                <table class="w-full text-left">
                    <thead class="text-gray-500 text-sm border-b">
                    <tr>
                        <th class="pb-3">ID</th>
                        <th class="pb-3">Customer</th>
                        <th class="pb-3">Type</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($recentOrders as $order)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-4 font-bold">#{{ $order->id }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->type ?? 'N/A' }}</td>
                            <td>
                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($order->status == 'completed') bg-green-100 text-green-700
                                    @else bg-blue-100 text-blue-700
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="font-bold">₱{{ $order->total_price }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-400 py-4">
                                No orders found
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- TOP PRODUCTS -->
            <div class="bg-white rounded-3xl p-6 shadow-lg">
                <h3 class="text-2xl font-bold mb-6">Top Selling Items</h3>
                @forelse($topProducts as $product)
                    <div class="mb-5">
                        <div class="flex justify-between mb-2">
                            <span class="font-medium">{{ $product->name }}</span>
                            <span class="text-sm text-gray-500">{{ $product->total_sold }} sold</span>
                        </div>
                        <div class="w-full bg-gray-200 h-3 rounded-full">
                            <div class="bg-red-600 h-3 rounded-full w-[80%]"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400">No data yet</p>
                @endforelse
            </div>
        </div>

        <!-- PRODUCT AVAILABILITY -->
        <div class="bg-[#0B1F3A] text-white rounded-3xl p-6 shadow-2xl">
            <h3 class="text-2xl font-bold">Product Availability</h3>
            <p class="text-gray-300 text-sm mb-5">Live product status from database</p>
            <div class="space-y-3">
                @forelse($productsAvailability as $item)
                    <div class="flex justify-between items-center bg-white/10 px-4 py-3 rounded-xl">
                        <span class="font-medium">{{ $item->name }}</span>
                        @if($item->is_available)
                            <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-xs font-bold">
                                AVAILABLE
                            </span>
                        @else
                            <span class="bg-red-500/20 text-red-300 px-3 py-1 rounded-full text-xs font-bold">
                                NOT AVAILABLE
                            </span>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-400">No products found</p>
                @endforelse
            </div>
        </div>

    </main>
</div>

</body>
</html>
