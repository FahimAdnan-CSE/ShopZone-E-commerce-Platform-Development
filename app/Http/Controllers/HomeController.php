<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::with('subcategories')->orderBy('name')->get();

        $subcategories = Subcategory::with(['category', 'products'])
            ->has('products')
            ->orderBy('name')
            ->get();

        $totalProducts = Product::count();

        return view('home', compact('categories', 'subcategories', 'totalProducts'));
    }

    public function byCategory(string $categorySlug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        $categories = Category::with('subcategories')->orderBy('name')->get();

        $subcategories = Subcategory::with(['category', 'products'])
            ->where('category_id', $category->id)
            ->has('products')
            ->orderBy('name')
            ->get();

        $totalProducts = $category->products()->count();

        return view('home', compact('categories', 'subcategories', 'totalProducts', 'category'));
    }

    public function bySubcategory(string $subcategorySlug)
    {
        $subcategory = Subcategory::where('slug', $subcategorySlug)->with('category')->firstOrFail();
        $categories  = Category::with('subcategories')->orderBy('name')->get();

        $subcategories = Subcategory::with(['category', 'products'])
            ->where('id', $subcategory->id)
            ->get();

        $totalProducts = $subcategory->products()->count();

        return view('home', compact('categories', 'subcategories', 'totalProducts', 'subcategory'));
    }

    public function productDetail(string $productSlug)
    {
        $product    = Product::where('slug', $productSlug)->with(['category', 'subcategory'])->firstOrFail();
        $categories = Category::with('subcategories')->orderBy('name')->get();

        $relatedProducts = Product::where('subcategory_id', $product->subcategory_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('product_detail', compact('product', 'categories', 'relatedProducts'));
    }

    public function adminDashboard()
    {
        $stats = [
            'categories'    => Category::count(),
            'subcategories' => Subcategory::count(),
            'products'      => Product::count(),
        ];

        $recentProducts = Product::with(['category', 'subcategory'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentProducts'));
    }
}
