<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function home()
    {
        $categories = Category::latest()->take(4)->get();

        $products = Product::with('category')
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('welcome', compact('categories', 'products'));
    }

    public function index(Request $request)
    {
        $products = Product::with('category')
            ->where('is_active', true);

        if ($request->filled('category_id')) {
            $products->where(
                'category_id',
                $request->input('category_id')
            );
        }

        $products = $products->latest()->get();

        return view('products.index', compact('products'));
    }
}
