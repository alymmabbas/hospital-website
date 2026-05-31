@extends('layouts.layout')

@section('content')

<h1>{{__('message.My Appointments')}}</h1>

@forelse($appointments as $appointment)
    <p>{{ __('message.Patient') }}: {{ $appointment->patient->name }}</p>
    <p>{{__('message.date')}}: {{ $appointment->slot->date }}</p>
    <p>{{__('message.time')}}: {{ $appointment->slot->start_time }} - {{ $appointment->slot->end_time }}</p>
    <p>{{__('message.status')}}: {{ $appointment->status }}</p>
    
    <a href="{{ route('doctor.appointments.show', $appointment->id) }}">{{__('message.view')}}</a>
    <a href="{{ route('doctor.patient.profile', $appointment->patient->id) }}">{{ __('message.View patient profile') }}</a>
    <br>
@empty
    <p>{{ __('message.No appointments yet') }}</p>
@endforelse
 {{ $appointments->links() }}

@endsection