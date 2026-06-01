<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - Domino's Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-[#0B1F3A] via-[#006491] to-[#e31837] font-sans">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-[#0B1F3A]/95 text-white flex flex-col shadow-xl">

        <div class="p-6 border-b border-white/10">
            <h1 class="text-2xl font-black tracking-wide">🍕 Domino's Admin</h1>
            <p class="text-xs text-gray-300 mt-1">Kiosk Management System</p>
        </div>

        <nav class="flex-1 p-4 space-y-2">

         <a href="{{ route('admin.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition">
            🏠 Home
        </a>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#006491]/70 transition">
                📊 <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-red-600 font-semibold shadow-md">
                📦 <span>Orders</span>
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#006491]/70 transition">
                🍕 <span>Products</span>
            </a>

            <a href="{{ route('admin.inventory.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#006491]/70 transition">
                📋 <span>Inventory</span>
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
    <main class="flex-1 p-10 bg-gray-50">

        <!-- HEADER -->
        <div class="mb-8">
            <h2 class="text-4xl font-black text-[#0B1F3A]">Orders</h2>
            <p class="text-gray-500">Monitor all kiosk transactions</p>
        </div>

        <!-- STATS -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

            <div class="bg-white p-6 rounded-3xl shadow-lg border-t-4 border-red-600">
                <p class="text-sm text-gray-500">Total Orders</p>
                <h3 class="text-3xl font-black">{{ $metrics['total'] }}</h3>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow-lg border-t-4 border-yellow-500">
                <p class="text-sm text-gray-500">Pending</p>
                <h3 class="text-3xl font-black text-yellow-600">{{ $metrics['pending'] }}</h3>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow-lg border-t-4 border-blue-600">
                <p class="text-sm text-gray-500">Preparing</p>
                <h3 class="text-3xl font-black text-blue-600">{{ $metrics['cooking'] }}</h3>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow-lg border-t-4 border-green-600">
                <p class="text-sm text-gray-500">Completed</p>
                <h3 class="text-3xl font-black text-green-600">{{ $metrics['completed'] }}</h3>
            </div>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-[#0B1F3A]/90 text-left text-xs uppercase text-white">
                    <tr>
                        <th class="p-4">Order ID</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-100 transition">
                        <td class="p-4 font-mono text-gray-600">#{{ $order->id }}</td>
                        <td class="font-semibold">{{ $order->customer_name }}</td>
                        <td class="text-sm text-gray-500">{{ $order->items }}</td>
                        <td>
                            <span class="px-3 py-1 text-xs font-bold rounded-full
                                @if($order->status == 'Pending') bg-yellow-100 text-yellow-700
                                @elseif($order->status == 'Preparing') bg-blue-100 text-blue-700
                                @else bg-green-100 text-green-700 @endif">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="font-bold">₱{{ number_format($order->total_price, 2) }}</td>
                        <td class="text-center">
                            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                @if($order->status !== 'Completed')
                                    <button class="bg-red-600 text-white px-3 py-1 rounded-lg text-xs hover:bg-red-700 transition">
                                        Next
                                    </button>
                                @else
                                    <span class="text-xs text-gray-400">Done</span>
                                @endif
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center p-10 text-gray-400">
                            No orders available
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
