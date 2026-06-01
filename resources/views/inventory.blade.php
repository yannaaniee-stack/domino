<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory - Domino's Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-[#0B1F3A] text-white flex flex-col shadow-2xl">
        <div class="p-6 border-b border-white/10">
            <h1 class="text-2xl font-black">🍕 Domino's Admin</h1>
            <p class="text-xs text-gray-300 mt-1">Kiosk Management System</p>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('admin.index') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition">
                🏠 Home
            </a>
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition">
                📊 Dashboard
            </a>
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition">
                📦 Orders
            </a>
            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition">
                🍕 Products
            </a>
            <a href="{{ route('admin.inventory.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-red-600 font-bold shadow-lg">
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
    <main class="flex-1 p-8">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-4xl font-black text-gray-800">Inventory Control</h2>
                <p class="text-gray-500">Manage product availability for kiosk orders</p>
            </div>
            <button onclick="openAddModal()"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-2xl font-bold shadow-lg">
                + Add Item
            </button>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-[#0B1F3A] text-white text-sm uppercase">
                <tr>
                    <th class="p-4 text-left">Product</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th class="text-center">Action</th>
                </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($inventories as $item)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 font-bold text-gray-800">
                            {{ $item->name }}
                        </td>
                        <td class="text-gray-600">
                            {{ $item->category }}
                        </td>
                        <td>
                            @if($item->is_available)
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                    Available
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">
                                    Not Available
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button
                                data-item='@json($item)'
                                onclick="openEditModal(this)"
                                class="bg-[#0B1F3A] hover:bg-gray-800 text-white px-4 py-2 rounded-xl text-xs shadow">
                                Update
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center p-10 text-gray-400">
                            No inventory items found
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- MODALS (Add/Edit logic remains unchanged) -->
</body>
</html>
