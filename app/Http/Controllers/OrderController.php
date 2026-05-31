<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{

    public function index()
    {
    $orders = Order::with('patient')->latest()->paginate(5);

    $role = auth()->user()->role;

    $view = match($role) {
        'admin'       => 'admin.orders.index',
        'pharmacist'  => 'pharmacist.orders.index',
        default       => 'admin.orders.index',
    };

    return view($view, compact('orders'));
    }
    public function update(Request $request, Order $order){
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled'
        ]);
        $oldstatus = $order->status;
        $newstatus = $request->status;

        if($newstatus === 'cancelled' && $oldstatus === 'confirmed'){
             foreach($order->orderitems as $item){
                $item->product->increment('quantity', $item->quantity);
            }
        }
        $order->update([
            'status' => $newstatus,
        ]);
        return redirect()->route('pharmacist.orders.index')->with('success', 'order updated');
    }
    public function patientOrders(){
        $orders = Order::where('patient_id', auth()->id())->with('orderItems.product')->latest()->paginate(5);
        return view('patient.orders.index', compact('orders'));
    }
    public function store(Request $request){
        $request->validate([
            'products' => 'required|array',
            'quantities' => 'required|array',
            'prescription_id' => 'nullable|exists:prescriptions,id'
        ]);
        $total =0;
        foreach($request->products as $index => $product_id){
            $product = Product::find($product_id);
            $total += $product->price * $request->quantities[$index];
        }
        $order = Order::create([
            'patient_id' => auth()->id(),
            'prescription_id' => $request->prescription_id,
            'total_price' => $total,
            'status' => 'pending',
        ]);
        foreach($request->products as $index => $product_id){
             $product = Product::find($product_id);
             OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product_id,
                'quantity' => $request->quantities[$index],
                'unit_price' => $product->price
             ]);
             $product->decrement('quantity', $request->quantities[$index]);
        }
        return redirect()->route('patient.orders.index')->with('success', 'Order Placed');
    }
    public function cancel(Order $order){
        $order->update(['status' => 'cancelled']);
        foreach($order->orderItems as $item){
            $item->product->increment('quantity', $item->quantity);
        }
        return redirect()->route('patient.orders.index')->with('success', 'Order Cancelled');
    }
}
