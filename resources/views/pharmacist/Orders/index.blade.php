@extends('layouts.layout')

@section('content')



@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
<h1>{{__('message.All Orders')}}</h1>

@foreach($orders as $order)
    <p>{{__('message.Patient')}}: {{ $order->patient->name }}</p>
    <p>{{__('message.total')}}: {{ $order->total_price }}</p>
    <p>{{__('message.status')}}: {{ $order->status }}</p>

    <form method="POST" action="{{ route('pharmacist.orders.update', $order->id) }}">
        @csrf
        @method('PUT')
        <select name="status">
            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>{{__('message.Pending')}}</option>
            <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>{{__('message.Confirmed')}}</option>
            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>{{__('message.Cancelled')}}</option>
        </select>
        <button type="submit">{{__('message.Update')}}</button>
    </form>
    <br>
@endforeach
 {{ $orders->links() }}

@endsection