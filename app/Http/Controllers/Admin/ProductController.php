<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $product = new Product();
        return view('admin.products.create', compact('product'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name'=>'required|string|max:255',
            'description'=>'nullable|string',
            'price_cents'=>'required|integer|min:0',
            'image_url'=>'nullable|url'
        ]);
        Product::create($data);
        return redirect()->route('admin.products.index')->with('ok','Created.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $r, Product $product)
    {
        $data = $r->validate([
            'name'=>'required|string|max:255',
            'description'=>'nullable|string',
            'price_cents'=>'required|integer|min:0',
            'image_url'=>'nullable|url'
        ]);
        $product->update($data);
        return redirect()->route('admin.products.index')->with('ok','Updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('ok','Deleted.');
    }
}
