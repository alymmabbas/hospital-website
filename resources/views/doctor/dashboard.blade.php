@extends('layouts.layout')

@section('content')
<h1>{{__('message.Welcome')}} {{ auth()->user()->name }}</h1>

<h1>{{__('message.Doctor Dashboard')}}</h1>

<p>{{__('message.Total Appointments')}}: {{ $totalAppointments }}</p>
<a href="{{ route('doctor.appointments.index') }}">{{ __('message.View my Appointments') }}</a>
<p>{{__('message.Today Appointments')}}: {{ $todayAppointments }}</p>
<p>{{__('message.Pending LabRequest')}}: {{ $pendingLabRequests }}</p>
<hr>
<h3>{{ __('message.My Unavailable Days') }}</h3>

@forelse($unavailabilities as $unavailability)
    <p> {{ $unavailability->date }} 
       @if($unavailability->reason) - {{ $unavailability->reason }} @endif
    </p>
    
    <form method="POST" action="{{ route('doctor.unavailability.destroy', $unavailability->id) }}">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-primary">{{__('message.Mark as available')}}</button>
    </form>
    <br>
@empty
    <p>{{__('message.No unavailable days marked')}}</p>
@endforelse
<form method="POST" action="{{ route('doctor.unavailability.store') }}">
    @csrf
    <input type="date" name="date">
    <input type="text" name="reason" placeholder="Reason (optional)">
    <button type="submit">{{ __('message.Mark As Unavailable') }}</button>
</form>
<hr>
<a href="{{ route('doctor.profile.edit') }}">{{__('message.Edit Medical Profile')}}</a><br>
@endsection