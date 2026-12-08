<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request) {
        $search = trim((string) $request->input('search'));
        $categoryId = $request->input('category');

        $products = Product::query()
            ->with(['category', 'productImages'])
            ->when($search !== '', function ($query) use ($search) {
                $term = '%' . addcslashes($search, '%_\\') . '%';
                $query->where(function ($query) use ($term) {
                    $query->where('name', 'like', $term)
                    ->orWhere('slug', 'like', $term)
                    ->orWhere('sku', 'like', $term);
                });
            })
            ->when(filled($categoryId), function ($query) use($categoryId) {
                $query->where('category_id', '=', $categoryId);
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'search' => $search,
            'categoryId' => $categoryId
        ]);
    }

    public function show(Product $product) {
        return view('shop.show', [
           'product' => $product->load('productImages')
        ]);
    }
}
