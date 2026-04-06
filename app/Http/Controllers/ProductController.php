<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Homepage – displays all products (with optional filters).
     */
    
    public function index(Request $request)
    {
         $products = Product::with('category')->get(); // أو paginate
    return view('home', compact('products'));
        $category = null;
        $categorySlug = $request->get('category');
        $sort = $request->get('sort', 'new');
        $perPage = (int) $request->get('per_page', 24);
        $priceMin = $request->get('price_min');
        $priceMax = $request->get('price_max');

        $query = Product::with('category');

        // Filter by category (including its descendants)
        if ($categorySlug) {
            $category = Category::where('slug', $categorySlug)->first();
            if (!$category) {
                return redirect()->route('home')->with('error', 'Category not found.');
            }
            $ids = array_merge([$category->id], $category->getAllDescendantIds());
            $query->whereIn('category_id', $ids);
        }

        // Price filter
        if ($priceMin !== null && $priceMax !== null && $priceMin !== '' && $priceMax !== '') {
            $query->whereBetween('price', [(float)$priceMin, (float)$priceMax]);
        } elseif ($priceMin !== null && $priceMin !== '') {
            $query->where('price', '>=', (float)$priceMin);
        } elseif ($priceMax !== null && $priceMax !== '') {
            $query->where('price', '<=', (float)$priceMax);
        }

        // Sorting
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate($perPage)->withQueryString();

        // For the filter sidebar (if used)
        $categories = Category::whereNull('parent_id')->with('children')->get();

        $filters = $request->only(['sort', 'per_page', 'price_min', 'price_max', 'category']);

        return view('home', compact('products', 'categories', 'category', 'filters'));
    }

    /**
     * Show a single product.
     */
    public function show($slug)
{
    $product = Product::where('slug', $slug)->firstOrFail();
    return view('products.show', compact('product'));
}
    /**
     * Search products by name/description/category.
     */
    public function search(Request $request)
    {
        $q = trim($request->get('q', ''));
        $perPage = (int) $request->get('per_page', 24);
        $priceMin = $request->get('price_min');
        $priceMax = $request->get('price_max');

        $query = Product::with('category');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhereHas('category', function ($qry) use ($q) {
                        $qry->where('name', 'like', "%{$q}%");
                    });
            });
        }

        // Price filter
        if ($priceMin !== null && $priceMax !== null && $priceMin !== '' && $priceMax !== '') {
            $query->whereBetween('price', [(float)$priceMin, (float)$priceMax]);
        } elseif ($priceMin !== null && $priceMin !== '') {
            $query->where('price', '>=', (float)$priceMin);
        } elseif ($priceMax !== null && $priceMax !== '') {
            $query->where('price', '<=', (float)$priceMax);
        }

        $products = $query->latest()->paginate($perPage)->withQueryString();

        $categories = Category::whereNull('parent_id')->with('children')->get();
        $filters = $request->only(['q', 'per_page', 'price_min', 'price_max', 'sort']);
        $category = null;

        return view('home', compact('products', 'categories', 'filters', 'category'));
    }

    /**
     * Display products for a specific category (including its children).
     */
    public function category($slug, Request $request)
    {
        $category = Category::with('children')->where('slug', $slug)->first();

        if (!$category) {
            return redirect()->route('home')->with('error', 'Category not found.');
        }

        $descendantIds = $category->getAllDescendantIds();
        $categoryIds = array_merge([$category->id], $descendantIds);

        $sort = $request->get('sort', 'new');
        $perPage = (int) $request->get('per_page', 24);
        $priceMin = $request->get('price_min');
        $priceMax = $request->get('price_max');

        $query = Product::whereIn('category_id', $categoryIds)->with('category');

        // Price filter
        if ($priceMin !== null && $priceMax !== null && $priceMin !== '' && $priceMax !== '') {
            $query->whereBetween('price', [(float)$priceMin, (float)$priceMax]);
        } elseif ($priceMin !== null && $priceMin !== '') {
            $query->where('price', '>=', (float)$priceMin);
        } elseif ($priceMax !== null && $priceMax !== '') {
            $query->where('price', '<=', (float)$priceMax);
        }

        // Sorting
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate($perPage)->withQueryString();

        // For the filter sidebar (if used)
        $categories = Category::whereNull('parent_id')->with('children')->get();
        $filters = $request->only(['sort', 'per_page', 'price_min', 'price_max']);

        return view('category', compact('category', 'products', 'categories', 'filters'));
    }
}