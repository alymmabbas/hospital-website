<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('patient_id', $request->user()->id)->with('orderitems.product')->latest()->get()
                       ->map(function($order) {
                           return [
                               'id'          => $order->id,
                               'total_price' => $order->total_price,
                               'status'      => $order->status,
                               'date'        => $order->created_at->format('Y-m-d'),
                               'items'       => $order->orderitems->map(function($item) {
                                   return [
                                       'product'    => $item->product->name,
                                       'quantity'   => $item->quantity,
                                       'unit_price' => $item->unit_price,
                                   ];
                               })
                           ];
                       });

        return response()->json([
            'orders' => $orders
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'products'        => 'required|array',
            'quantities'      => 'required|array',
            'prescription_id' => 'nullable|exists:prescriptions,id',
        ]);

        $total = 0;
        foreach($request->products as $index => $product_id) {
            $product = Product::find($product_id);
            $total += $product->price * $request->quantities[$index];
        }

        $order = Order::create([
            'patient_id'      => $request->user()->id,
            'prescription_id' => $request->prescription_id,
            'total_price'     => $total,
            'status'          => 'pending',
        ]);

        foreach($request->products as $index => $product_id) {
            $product = Product::find($product_id);
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $product_id,
                'quantity'   => $request->quantities[$index],
                'unit_price' => $product->price,
            ]);
            $product->decrement('quantity', $request->quantities[$index]);
        }

        return response()->json([
            'message' => 'Order placed successfully',
            'order'   => $order
        ], 201);
    }

    public function cancel(Request $request, Order $order)
    {
        if($order->patient_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $order->update(['status' => 'cancelled']);

        foreach($order->orderitems as $item) {
            $item->product->increment('quantity', $item->quantity);
        }

        return response()->json([
            'message' => 'Order cancelled successfully'
        ]);
    }
}