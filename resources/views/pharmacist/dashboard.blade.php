@extends('layouts.layout')

@section('content')

<h1>{{ __('message.Pharmacist Dashboard') }}</h1>

<p>{{__('message.Total Products')}}: {{ $totalProducts }}</p>
<p>{{__('message.Total Orders')}}: {{ $totalOrders }}</p>
<p>{{__('message.Pending Orders')}}: {{ $pendingOrders }}</p>
<p>{{ __('message.Low Stock Products') }}: {{ $lowStock }}</p>

<a href="{{ route('pharmacist.products.index') }}">{{ __('message.Manage Products') }}</a> <br>
<a href="{{ route('pharmacist.orders.index') }}">{{ __('message.Manage Orders') }}</a>

@endsection