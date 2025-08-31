<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PublicProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $products = Product::when($q, fn($qr) =>
            $qr->where('name','like',"%$q%")->orWhere('description','like',"%$q%")
        )->latest()->paginate(9);

        return view('products.index', compact('products','q'));
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
}
