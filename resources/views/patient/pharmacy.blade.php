@extends('layouts.layout')

@section('content')
<a href="{{ route('patient.dashboard') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
<h1>{{__('message.pharmacy')}}</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('patient.orders.store') }}">
    @csrf

    @forelse($products as $product)
        <div>
            <p>{{ $product->name }}</p>
            <p>{{__('message.price')}}: ${{ $product->price }}</p>
            <p>{{ __('message.Stock') }}: {{ $product->quantity }}</p>

            <input type="checkbox" 
                   name="products[]" 
                   value="{{ $product->id }}"> {{__('message.Add to order')}}

            <input type="number" 
                   name="quantities[]" 
                   value="1" 
                   min="1" 
                   max="{{ $product->quantity }}">
        </div>
        <br>
    @empty
        <p>{{__('message.No products available')}}.</p>
    @endforelse

    <button type="submit">{{__('message.Place Order')}}</button>
</form>

@endsection