<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $products = Product::with('category')->paginate(20);
    return view('admin.products.index', compact('products'));
}

public function create()
{
    $categories = Category::all();
    return view('admin.products.create', compact('categories'));
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'slug' => 'required|unique:products',
        'price' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|url',
        'stock' => 'required|integer',
        'description' => 'nullable',
    ]);

    Product::create($request->all());
    return redirect()->route('admin.products.index')->with('success', 'Product added.');
}

public function edit(Product $product)
{
    $categories = Category::all();
    return view('admin.products.edit', compact('product', 'categories'));
}

public function update(Request $request, Product $product)
{
    $request->validate([
        'name' => 'required',
        'slug' => 'required|unique:products,slug,' . $product->id,
        'price' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|url',
        'stock' => 'required|integer',
        'description' => 'nullable',
    ]);

    $product->update($request->all());
    return redirect()->route('admin.products.index')->with('success', 'Product updated.');
}

public function destroy(Product $product)
{
    $product->delete();
    return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
}
}
