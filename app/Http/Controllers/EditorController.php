<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EditorController extends Controller
{
    public function index(Request $request): View
    {
        // Individual furniture only (first 20 products); room packages are
        // arrangements themselves and are not editor building blocks.
        $products = Product::query()->orderBy('id')->take(20)->get();

        $productsData = $products->map(fn (Product $product) => [
            'id' => $product->id,
            'name' => $product->name,
            'umkm_name' => $product->umkm_name,
            'price' => 'Rp '.number_format((float) $product->price, 0, ',', '.'),
            'price_raw' => (float) $product->price,
            'dimensions' => $product->dimensions,
            'thumbnail_url' => $product->thumbnail_url,
            'model_url' => $product->model_glb_url,
        ])->values();

        return view('editor.index', [
            'products' => $products,
            'productsData' => $productsData,
            'initialProductId' => $request->query('product') ? (int) $request->query('product') : null,
        ]);
    }
}
