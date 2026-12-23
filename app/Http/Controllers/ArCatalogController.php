<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ArCatalogController extends Controller
{
    /**
     * Marker-scanning AR page (Mode Katalog).
     *
     * The compiled MindAR targets in public/targets/catalog-targets.mind are
     * ordered by product id, so the JavaScript anchors map 1:1 to this list.
     * Products added later need the targets file recompiled to be scannable.
     */
    public function index(): View
    {
        // The compiled targets cover the first 23 products by id (see above).
        $products = Product::query()->orderBy('id')->take(23)->get();

        $productsData = $products->values()->map(function (Product $product) {
            // Printed-photo aspect (height/width) from the local thumbnail,
            // used to size the shadow-catcher plane in the scanner.
            $aspect = 1.15;
            $thumbPath = $product->thumbnail_path
                ? storage_path('app/public/'.$product->thumbnail_path)
                : null;
            if ($thumbPath && is_file($thumbPath)) {
                $size = @getimagesize($thumbPath);
                if ($size && $size[0] > 0) {
                    $aspect = $size[1] / $size[0];
                }
            }

            return [
                'id' => $product->id,
                'name' => $product->name,
                'umkm_name' => $product->umkm_name,
                'price' => 'Rp '.number_format((float) $product->price, 0, ',', '.'),
                'dimensions' => $product->dimensions,
                'description' => $product->description,
                'whatsapp_url' => $product->whatsapp_url,
                'detail_url' => route('products.show', $product),
                'thumbnail_url' => $product->thumbnail_url,
                'model_url' => $product->model_glb_url,
                'target_aspect' => $aspect,
            ];
        })->values();

        return view('ar.catalog', compact('products', 'productsData'));
    }
}
