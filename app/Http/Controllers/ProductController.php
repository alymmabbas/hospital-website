<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
    public function index(){
    $products = Product::paginate(5);
    $role = auth()->user()->role;

    $view = match($role) {
        'admin'       => 'admin.products.index',
        'pharmacist'  => 'pharmacist.products.index',
        default       => 'admin.products.index',
    };

    return view($view, compact('products'));
    }
    public function create(){
    return view('pharmacist.products.create');
    
    }
    
    public function store(Request $request){
        $request->validate([
        'name' => 'required|string',
        'description' => 'required|string',
        'price' => 'required|decimal:0,2',
        'quantity' => 'required|integer',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
       
        ]);
        $imagepath =null;
        if($request->hasFile('image')){
            $imagepath = $request->file('image')->store('products', 'public');
        }

    Product::create([
        'name'        => $request->name,
        'description' => $request->description,
        'price'       => $request->price,
        'quantity'    => $request->quantity,
        'image'       => $imagepath,
    ]);
    return redirect()->route('pharmacist.products.index')->with('success', 'product created successfully');
    
    }
    public function show($id){
            $product = Product::findOrFail($id);
            $role = auth()->user()->role;

        $view = match($role) {
        'admin'       => 'admin.products.show',
        'pharmacist'  => 'pharmacist.products.show',
        default       => 'admin.products.show',
    };

    return view($view, compact('product'));
    }
    
    public function edit(Product $product){
        return view('pharmacist.products.edit', compact('product'));
    }
    public function update(Request $request, Product $product){
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|decimal:0,2',
            'quantity' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);
        if($product->hasFile('image')){
            if($product->image){
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] =$request->file('image')->store('producrs', 'public');
        }else{
            unset($data['image']);
        }
        $product->update($data);
        return redirect()->route('pharmacist.products.show', $product->id )->with('success', 'Product updated');
    }
    public function destroy(Product $product){
        $product->delete();
        return redirect()->route('pharmacist.products.index')->with('success', 'product deleted');
    }    
    public function shop(){
        $products = Product::where('quantity', '>', 0)->get();
        return view('patient.pharmacy', compact('products'));
    }
}
