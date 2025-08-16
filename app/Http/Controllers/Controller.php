<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    public function index()
    {
        $banner = Banner::first();
        $categories = Category::all();
        $products = Product::take(4)->get();

        return view('welcome', compact('banner', 'categories', 'products'));
    }

    public function showCategory($slug)
    {
        $category = Category::where('slug', $slug)
            ->with('products')
            ->firstOrFail();

        $categories = Category::all();
        $products = $category->products;

        return view('product', compact('category', 'categories', 'products'));
    }
}
