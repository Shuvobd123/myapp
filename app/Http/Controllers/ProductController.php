<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(5);
        $all = Product::all();
        $totalstock = Product:: sum('stock');
        $totalproducts = $all->count();
        return view('Products.index', compact('products', 'totalstock','totalproducts'));
    }

    public function create()
    {
        return view('Products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Product added successfully!');
    }
    public function show(Product $product)
{
    return view('Products.Show', compact('product'));
}

public function edit(Product $product)
{
    return view('Products.edit', compact('product'));
}

    
    
    
    
    
    
    
public function update(Request $request, Product $product)
    {



        $product->update($request->only('name', 'description', 'price', 'stock'));

        return redirect()->route('products.index')->with('success', 'Product  updated successfully.');
    }


          public function destroy( Product $product){
  
$product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
  
  
  
}
}