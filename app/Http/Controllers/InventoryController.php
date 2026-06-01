<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::latest()->get();

        return view('inventory', [
            'inventories' => $inventories,
            'totalItems' => Inventory::count(),
            'lowStock' => Inventory::where('stock', '<=', 10)->count(),
            'criticalStock' => Inventory::where('stock', '<=', 5)->count(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'stock' => 'required|integer',
        ]);

        Inventory::create([
            'name' => $request->name,
            'category' => $request->category,
            'stock' => $request->stock,
        ]);

        return back()->with('success', 'Inventory added successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'stock' => 'required|integer',
        ]);

        $inventory = Inventory::findOrFail($id);

        $inventory->update([
            'name' => $request->name,
            'category' => $request->category,
            'stock' => $request->stock,
        ]);

        return back()->with('success', 'Inventory updated successfully!');
    }

    public function destroy($id)
    {
        $inventory = Inventory::findOrFail($id);

        $inventory->delete();

        return back()->with('success', 'Inventory deleted successfully!');
    }
}