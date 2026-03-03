<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() 
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function store(Request $request) 
    {
        // 1. Remove 'current_stock' from validation so it doesn't block the save
        $validated = $request->validate([
            'product_code' => 'required|unique:products',
            'product_name' => 'required',
            'price' => 'required|numeric',
        ]);
        
        // 2. Explicitly set stock to 0 since the form doesn't provide it anymore
        $validated['current_stock'] = 0;

        // 3. Create the product using the validated data
        Product::create($validated);
        
        return redirect()->back()->with('success', 'Product added to Inventory with 0 stock!');
    }

    public function update(Request $request, Product $product) 
    {
        // This is for editing existing products
        $validated = $request->validate([
            'product_code' => 'required|unique:products,product_code,' . $product->id,
            'product_name' => 'required',
            'price' => 'required|numeric'
        ]);
        
        $product->update($validated);
        
        return redirect()->back()->with('success', 'Product details updated!');
    }
    
    public function destroy(Product $product) 
    {
        $product->delete();
        
        return redirect()->back()->with('success', 'Product removed.');
    }
    
    public function edit(Product $product) 
    {

    return view('products.edit', compact('product'));
    }
    
    public function show($id) 
    {
        $product = \App\Models\Product::with('suppliers')->findOrFail($id);
    
        return view('products.show', compact('product'));
    }
    
    public function stockHistory() 
    {
        $products = \App\Models\Product::with('suppliers')->get();
    
        return view('products.history', compact('products'));
    }

    public function storeStock(Request $request) 
    {
        $request->validate
        ([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
            'delivery_reference' => 'required|unique:stock_entries,delivery_reference'
        ]);

        $product = Product::findOrFail($request->product_id);

        $product->suppliers()->attach
        ($request->supplier_id, [
            'quantity' => $request->quantity,
            'delivery_reference' => $request->delivery_reference,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $product->increment('current_stock', $request->quantity);

        return redirect()->back()->with('success', 'Stock delivery recorded and inventory updated!');
    }
}