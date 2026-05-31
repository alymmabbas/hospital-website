@extends('layouts.layout')

@section('content')


<h1>{{__('message.All Orders')}}</h1>

@foreach($orders as $order)
    <p>{{__('message.Patient')}}: {{ $order->patient->name }}</p>
    <p>{{__('message.total')}}: {{ $order->total_price }}</p>
    <p>{{__('message.status')}}: {{ $order->status }}</p>


    <br>
@endforeach
 {{ $orders->links() }}

@endsection