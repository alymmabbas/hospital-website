@extends('layouts.layout')
@section('content')
<a href="{{ route('doctor.appointments.index') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}

<h1>{{__('message.Patient')}}: {{ $patient->name }}</h1>
<p>{{__('message.phone')}}: {{ $patient->phone }}</p>
<p>{{__('message.email')}}: {{ $patient->email }}</p>
@if ($patient->profile_picture)
 <P>{{__('message.profile Picture')}}</P>
 <img src="{{ asset('storage/' . $patient->profile_picture) }}" width="60" style="border-radius:50%" alt="{{ $patient->name }}">
 @endif

<hr>

<h2>{{ __('message.Appointment History') }}</h2>

@forelse($appointments as $appointment)
    <p>{{__('message.date')}}: {{ $appointment->slot->date }}</p>
    <p>{{__('message.status')}}: {{ $appointment->status }}</p>

    @if($appointment->prescription)
        <p>{{__('message.Diagnosis')}}: {{ $appointment->prescription->diagnosis }}</p>
    @endif

    <a href="{{ route('doctor.appointments.show', $appointment->id) }}">{{ __('message.View Details') }}</a>
    <br>
@empty
    <p>{{ __('message.No appointments with this patient yet') }}</p>
@endforelse
@endsection