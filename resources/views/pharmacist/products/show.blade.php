@extends('layouts.layout')
@section('title')

@endsection
@section('content')



@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
<a href="{{ route('pharmacist.products.edit', $product) }}">{{__('message.Update')}}</a>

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
 <form method="POST" action="{{ route('pharmacist.products.destroy', $product->id) }}">
    @csrf
    @method('DELETE')
    <button type="submit" class="alert alert-danger">{{__('message.delete')}}</button>
 </form>
  <br>
@endsection