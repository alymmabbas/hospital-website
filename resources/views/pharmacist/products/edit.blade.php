@extends('layouts.layout')

@section('content')
<a href="{{ route('pharmacist.products.index') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>



@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

<h1>{{__('message.Edit product')}}</h1>

<form method="POST" action="{{ route('pharmacist.products.update', $product->id) }}">
    @csrf
    @method('PUT')

    <div>
        <label>{{__('message.name')}}</label>
        <input type="text" name="name" value="{{ $product->name }}">
    </div>

    <div>
        <label>{{__('message.description')}}</label>
        <input type="text" name="description" value="{{ $product->description }}">
    </div>

    <div>
        <label>{{__('message.price')}}</label>
        <input type="number" name="price" value="{{ $product->price }}">
    </div>

    <div>
        <label>{{__('message.Quantity')}}</label>
        <input type="number" name="quantity" value="{{ $product->quantity }}">
    </div>

    <button type="submit">{{__('message.Update')}}</button>
</form>

@endsection