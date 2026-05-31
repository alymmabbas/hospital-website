@extends('layouts.layout')

@section('content')

<h1>{{__('message.My Profile')}}</h1>

<p>{{__('message.name')}}: {{ $patient->name }}</p>
<p>{{__('message.email')}}: {{ $patient->email }}</p>
<p>{{__('message.phone')}}: {{ $patient->phone }}</p>
<p>{{__('message.date of birth')}}: {{ $patient->date_of_birth }}</p>


<hr>

<h2>{{__('message.My Appointments')}}</h2>

@forelse($appointments as $appointment)
    <p>{{__('message.doctor')}}: {{ $appointment->doctor->name }}</p>
    <p>{{__('message.date')}}: {{ $appointment->slot->date }}</p>
    <p>{{__('message.time')}}: {{ $appointment->slot->start_time }}</p>
    <p>""{{__('message.status')}}"": {{ $appointment->status }}</p>

    @if($appointment->prescription)
        <a href="{{ route('patient.prescriptions.show', $appointment->prescription->id) }}">
            {{__('message.view prescription')}}
        </a>
    @endif
    @if($appointment->lab_results)


    @if($appointment->status === 'confirmed')
        <form method="POST" action="{{ route('patient.appointments.cancel', $appointment->id) }}">
            @csrf
            @method('PUT')
            <button type="submit">{{__('message.cancel appointment')}}</button>
        </form>
    @endif
    @endif
    <br>
@empty
    <p>{{__('message.No appointments yet')}}.</p>
@endforelse

@endsection