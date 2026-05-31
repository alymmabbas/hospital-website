<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class PharmacistController extends Controller
{
    public function index()
{
    $totalProducts  = Product::count();
    $totalOrders    = Order::count();
    $pendingOrders  = Order::where('status', 'pending')->count();
    $lowStock       = Product::where('quantity', '<', 10)->count();

    return view('pharmacist.dashboard', compact(
        'totalProducts',
        'totalOrders',
        'pendingOrders',
        'lowStock'
    ));
}

}
