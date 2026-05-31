@extends('layouts.layout')
@section('title')

@endsection
@section('content')

 <p>{{__('message.name')}}:{{ $product->name }}</p>
 <p>{{__('message.description')}}:{{ $product->description}}</p>
 <p>{{__('message.price')}}:{{ $product->price }}</p>
 <p>{{__('message.Quantity')}}:{{ $product->quantity }}</p>
 @if ($product->image)
 <img src="{{ asset('storage/'.$product->image) }}" width="100" alt="{{ $product->name }}">
 @else
 <p>No image</p>
 @endif
<br>

  <br>
@endsection