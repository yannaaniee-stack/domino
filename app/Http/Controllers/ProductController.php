<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        $categories = $products->groupBy('category');

        return view('welcome', compact('categories', 'products'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string',
            'price'       => 'required|numeric|min:0',
            'description' => 'required|string',
            'imageFile'   => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imageDbPath = null;

        if ($request->hasFile('imageFile')) {
            $file = $request->file('imageFile');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/products'), $filename);
            $imageDbPath = 'products/' . $filename;
        }

        $product = new Product();
        $product->name         = $request->input('name');
        $product->category     = $request->input('category');
        $product->price        = $request->input('price');
        $product->description  = $request->input('description');
        $product->image        = $imageDbPath;
        $product->is_available = $request->has('is_available');
        $product->save();

        return redirect()->back()->with('success', 'Product added successfully to your dashboard inventory!');
    }

    /**
     * Update an existing product record.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string',
            'price'       => 'required|numeric|min:0',
            'description' => 'required|string',
            'imageFile'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('imageFile')) {
            // Delete old file from storage to avoid bloating disk space
            if ($product->image) {
                $oldImagePath = public_path('storage/' . $product->image);
                if (file_exists($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }

            $file = $request->file('imageFile');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/products'), $filename);
            
            $product->image = 'products/' . $filename;
        }

        $product->name         = $request->input('name');
        $product->category     = $request->input('category');
        $product->price        = $request->input('price');
        $product->description  = $request->input('description');
        $product->is_available = $request->has('is_available');
        $product->save();

        return redirect()->back()->with('success', 'Product changes saved successfully!');
    }

    /**
     * Remove the specified product from storage permanently.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Delete the associated asset file before discarding row
        if ($product->image) {
            $imagePath = public_path('storage/' . $product->image);
            if (file_exists($imagePath)) {
                @unlink($imagePath);
            }
        }

        $product->delete();

        return redirect()->back()->with('success', 'Product deleted permanently from database.');
    }
}