@extends('layouts.layout')

@section('content')
<a href="{{ route('patient.dashboard') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
<h1>{{__('message.My Orders')}}</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@forelse($orders as $order)
    <p>{{__('message.orders')}} #{{ $order->id }}</p>
    <p>{{__('message.total')}}: ${{ $order->total_price }}</p>
    <p>{{__('message.status')}}: {{ $order->status }}</p>
    <p>{{__('message.date')}}: {{ $order->created_at->format('Y-m-d') }}</p>

    <h3>{{__('message.Items')}}:</h3>
    @foreach($order->orderitems as $item)
        <p>{{ $item->product->name }} 
           x{{ $item->quantity }} 
           - ${{ $item->unit_price }}
        </p>
    @endforeach

    @if($order->status === 'pending')
        <form method="POST" action="{{ route('patient.orders.cancel', $order->id) }}">
            @csrf
            @method('PUT')
            
            <button type="submit">{{__('message.Cancel Order')}}</button>
        </form>
    @endif

    <br>
@empty
    <p>{{__('message.No orders yet')}}.</p>
@endforelse
 {{ $orders->links() }}

@endsection