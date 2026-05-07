<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShoeProduct;

/**
 * Manages CRUD operations for shoe products (admin interface).
 */
class ShoeProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $products = ShoeProduct::latest()->paginate(20);
        return view('shoe_products.index', compact('products'));
    }

    public function create()
    {
        return view('shoe_products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:100',
            'stock_quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        ShoeProduct::create($data);

        return redirect()->route('shoe-products.index')->with('success', 'Product created.');
    }

    public function show(ShoeProduct $shoe_product)
    {
        return view('shoe_products.show', ['shoe_product' => $shoe_product]);
    }

    public function edit(ShoeProduct $shoe_product)
    {
        return view('shoe_products.edit', compact('shoe_product'));
    }

    public function update(Request $request, ShoeProduct $shoe_product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:100',
            'stock_quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $shoe_product->update($data);

        return redirect()->route('shoe-products.index')->with('success', 'Product updated.');
    }

    public function destroy(ShoeProduct $shoe_product)
    {
        $shoe_product->delete();
        return redirect()->route('shoe-products.index')->with('success', 'Product deleted.');
    }
}
