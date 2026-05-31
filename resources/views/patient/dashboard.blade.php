@extends('layouts.layout')

@section('content')


<h1>{{__('message.Welcome')}} {{ auth()->user()->name }}</h1>

<p>{{__('message.Total Orders')}}: {{ $totalOrders }}</p>
<p>{{__('message.Pending Orders')}}: {{ $pendingOrders }}</p>

<hr>

<h2>{{__('message.Upcoming Appointments')}}</h2>
@forelse($upcomingAppointments as $appointment)
    <p>{{__('message.doctor')}} {{ $appointment->doctor->name }}</p>
    <p>{{__('message.date')}}: {{ $appointment->slot->date }}</p>
    <p>{{__('message.time')}}: {{ $appointment->slot->start_time }}</p>
    <br>
@empty
    <p>{{__('message.No upcoming appointments')}}.</p>
@endforelse

<hr>

<a href="{{ route('patient.profile') }}">{{__('message.My Profile')}}</a> <br>
<a href="{{ route('patient.doctors') }}">{{__('message.View Doctors')}}</a> <br>
<a href="{{ route('patient.orders.index') }}">{{__('message.My Orders')}}</a> <br>
<a href="{{ route('patient.pharmacy') }}">{{__('message.pharmacy')}}</a>

@endsection