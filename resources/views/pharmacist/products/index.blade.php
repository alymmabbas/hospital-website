@extends('layouts.layout')
@section('title')
<h1>{{__('message.products')}}</h1>
@endsection
@section('content')


<a href={{ route('pharmacist.products.create') }} class="btn btn-success">{{__('message.Creat Product')}}</a> <br>
 @foreach ($products as $product)
 <a href ={{ route('pharmacist.products.show', $product->id) }}>{{__('message.product')}}</a>
 <p >{{__('message.name')}}:{{ $product->name }}</p>
 <p>{{__('message.description')}}:{{ $product->description}}</p>
 <p>{{__('message.price')}}:{{ $product->price }}</p>
 <p>{{__('message.Quantity')}}:{{ $product->quantity }}</p>
<br>
 @endforeach
  {{ $products->links() }}

@endsection