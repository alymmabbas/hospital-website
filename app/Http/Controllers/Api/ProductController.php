<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('quantity', '>', 0)->get()
                            ->map(function($product) {
                                return [
                                    'id'          => $product->id,
                                    'name'        => $product->name,
                                    'description' => $product->description,
                                    'price'       => $product->price,
                                    'stock'       => $product->quantity,
                                    'image'       => $product->image ? asset('storage/' . $product->image) : null,
                                ];
                            });

        return response()->json([
            'products' => $products
        ]);
    }
}