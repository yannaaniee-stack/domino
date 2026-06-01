```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Domino's Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans overflow-hidden">

<div class="flex h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-[#0B1F3A] text-white flex flex-col fixed left-0 top-0 h-screen z-40">

        <!-- LOGO -->
        <div class="p-6 border-b border-white/10">
            <h1 class="text-2xl font-black tracking-wide">🍕 Domino's Admin</h1>
            <p class="text-xs text-gray-300 mt-1">Kiosk Management System</p>
        </div>

        <!-- NAVIGATION -->
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">

         <a href="{{ route('admin.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition">
            🏠 Home
        </a>
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('admin.dashboard') ? 'bg-red-600 font-semibold' : 'hover:bg-white/10' }}">
                <span>📊</span>
                <span>Dashboard</span>
            </a>

            <!-- Orders -->
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('admin.orders.*') ? 'bg-red-600 font-semibold' : 'hover:bg-white/10' }}">
                <span>📦</span>
                <span>Orders</span>
            </a>

            <!-- Products -->
            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('admin.products.*') ? 'bg-red-600 font-semibold' : 'hover:bg-white/10' }}">
                <span>🍕</span>
                <span>Products</span>
            </a>

            <!-- Inventory -->
            <a href="{{ route('admin.inventory.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition">
                <span>📋</span>
                <span>Inventory</span>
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

    <!-- MAIN CONTENT -->
    <main class="flex-1 ml-64 h-screen overflow-y-auto p-8">

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="bg-green-500 text-white px-5 py-3 rounded-2xl mb-6 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

            <div>
                <h2 class="text-4xl font-black text-gray-800">Products</h2>
                <p class="text-gray-500">Manage pizza menu items</p>
            </div>

            <button onclick="openAddModal()"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-bold">
                + Add Product
            </button>

        </div>

        <!-- CATEGORY NAV -->
        <div class="flex gap-2 overflow-x-auto pb-4 mb-8">

            @foreach($categories as $categoryName => $items)

                <a href="#{{ Str::slug($categoryName) }}"
                   class="whitespace-nowrap px-4 py-2 bg-white border rounded-xl text-sm font-semibold hover:border-red-500 hover:text-red-600">
                    {{ $categoryName }} ({{ $items->count() }})
                </a>

            @endforeach

        </div>

        <!-- PRODUCTS -->
        @foreach($categories as $categoryName => $products)

        <section id="{{ Str::slug($categoryName) }}" class="mb-12">

            <h3 class="text-2xl font-bold text-gray-800 mb-6">
                {{ $categoryName }}
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                @foreach($products as $product)

                <div class="bg-white rounded-3xl shadow-sm border overflow-hidden hover:shadow-lg transition">

                    <!-- IMAGE -->
                    <div class="h-40 bg-gray-100 flex items-center justify-center overflow-hidden">

                        @if($product->image)

                            <img src="{{ asset('storage/' . $product->image) }}"
                                 class="w-full h-full object-cover">

                        @else

                            <span class="text-5xl">🍕</span>

                        @endif

                    </div>

                    <!-- CONTENT -->
                    <div class="p-5">

                        <p class="text-xs text-gray-500">
                            Product ID #{{ $product->id }}
                        </p>

                        <h4 class="font-bold text-gray-800 truncate mt-1">
                            {{ $product->name }}
                        </h4>

                        <p class="text-sm text-gray-500 mt-2 line-clamp-2">
                            {{ $product->description }}
                        </p>

                        <div class="flex items-center justify-between mt-5">

                            <span class="text-xl font-black text-gray-800">
                                ₱{{ number_format($product->price, 2) }}
                            </span>

                            <button
                                data-product='@json($product)'
                                onclick="openEditModal(this)"
                                class="bg-gray-900 hover:bg-gray-700 text-white text-xs px-4 py-2 rounded-xl">
                                Edit
                            </button>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        </section>

        @endforeach

    </main>

</div>

<!-- ADD PRODUCT MODAL -->
<div id="addProductModal"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 overflow-y-auto">

    <div class="bg-white w-full max-w-md rounded-3xl p-6 my-10">

        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-black text-gray-800">
                Add Product
            </h2>

            <button onclick="closeAddModal()"
                    class="text-gray-500 text-2xl">
                ×
            </button>

        </div>

        <form action="{{ route('admin.products.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <input type="text"
                   name="name"
                   placeholder="Product Name"
                   required
                   class="w-full border p-3 rounded-xl mb-4">

            <select name="category"
                    required
                    class="w-full border p-3 rounded-xl mb-4 bg-white">

                <option value="">Select Category</option>
                <option value="Classic">Classic</option>
                <option value="Domino's Finest">Domino's Finest</option>
                <option value="Specialty">Specialty</option>
                <option value="Pasta">Pasta</option>
                <option value="Chicken">Chicken</option>
                <option value="Flavored Fries">Flavored Fries</option>
                <option value="Bread and Calzones">Bread and Calzones</option>
                <option value="Dessert">Dessert</option>
                <option value="Beverages">Beverages</option>
                <option value="Extras">Extras</option>

            </select>

            <input type="number"
                   step="0.01"
                   name="price"
                   placeholder="Price"
                   required
                   class="w-full border p-3 rounded-xl mb-4">

            <textarea name="description"
                      placeholder="Description"
                      required
                      class="w-full border p-3 rounded-xl mb-4"></textarea>

            <input type="file"
                   name="image"
                   class="w-full border p-3 rounded-xl mb-4">

            <label class="flex items-center gap-2 mb-5">

                <input type="checkbox"
                       name="is_available"
                       value="1"
                       checked>

                Available

            </label>

            <button class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-xl font-bold">
                Save Product
            </button>

        </form>

    </div>

</div>

<!-- EDIT PRODUCT MODAL -->
<div id="editProductModal"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 overflow-y-auto">

    <div class="bg-white w-full max-w-md rounded-3xl p-6 my-10">

        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-black text-gray-800">
                Edit Product
            </h2>

            <button onclick="closeEditModal()"
                    class="text-gray-500 text-2xl">
                ×
            </button>

        </div>

        <!-- EDIT FORM -->
        <form id="editForm"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <input type="text"
                   id="edit_name"
                   name="name"
                   required
                   class="w-full border p-3 rounded-xl mb-4">

            <input type="text"
                   id="edit_category"
                   name="category"
                   required
                   class="w-full border p-3 rounded-xl mb-4">

            <input type="number"
                   step="0.01"
                   id="edit_price"
                   name="price"
                   required
                   class="w-full border p-3 rounded-xl mb-4">

            <textarea id="edit_description"
                      name="description"
                      required
                      class="w-full border p-3 rounded-xl mb-4"></textarea>

            <input type="file"
                   name="image"
                   class="w-full border p-3 rounded-xl mb-4">

            <label class="flex items-center gap-2 mb-5">

                <input type="checkbox"
                       id="edit_is_available"
                       name="is_available"
                       value="1">

                Available

            </label>

            <div class="flex justify-between gap-3">

                <!-- DELETE -->
                <button type="button"
                        onclick="confirmDelete()"
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl font-bold">
                    Delete
                </button>

                <div class="flex gap-3">

                    <button type="button"
                            onclick="closeEditModal()"
                            class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-xl font-bold">
                        Cancel
                    </button>

                    <button class="bg-gray-900 hover:bg-gray-700 text-white px-5 py-3 rounded-xl font-bold">
                        Update
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<!-- DELETE FORM -->
<form id="deleteForm" method="POST" class="hidden">

    @csrf
    @method('DELETE')

</form>

<!-- JAVASCRIPT -->
<script>

let selectedProductId = null;

/* OPEN ADD MODAL */
function openAddModal() {
    document.getElementById('addProductModal').classList.remove('hidden');
}

/* CLOSE ADD MODAL */
function closeAddModal() {
    document.getElementById('addProductModal').classList.add('hidden');
}

/* OPEN EDIT MODAL */
function openEditModal(button) {

    const product = JSON.parse(button.dataset.product);

    selectedProductId = product.id;

    document.getElementById('editForm').action =
        `/admin/products/${product.id}`;

    document.getElementById('edit_name').value =
        product.name || '';

    document.getElementById('edit_category').value =
        product.category || '';

    document.getElementById('edit_price').value =
        product.price || '';

    document.getElementById('edit_description').value =
        product.description || '';

    document.getElementById('edit_is_available').checked =
        product.is_available == 1;

    document.getElementById('editProductModal')
        .classList.remove('hidden');
}

/* CLOSE EDIT MODAL */
function closeEditModal() {

    document.getElementById('editProductModal')
        .classList.add('hidden');
}

/* DELETE PRODUCT */
function confirmDelete() {

    if (!selectedProductId) return;

    if (confirm('Delete this product?')) {

        const form = document.getElementById('deleteForm');

        form.action = `/admin/products/${selectedProductId}`;

        form.submit();
    }
}

</script>

</body>
</html>
```
