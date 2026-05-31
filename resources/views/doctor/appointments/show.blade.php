@extends('layouts.layout')

@section('content')
<a href="{{ route('doctor.appointments.index') }}" class="btn btn-secondary btn-sm">← Back to Appointments</a>


<h1>{{ __('message.Appointment Details') }}</h1>

<p>{{__('message.Patient')}}: {{ $appointment->patient->name }}</p>
<p>{{__('message.date')}}: {{ $appointment->slot->date }}</p>
<p>{{__('message.time')}}: {{ $appointment->slot->start_time }} - {{ $appointment->slot->end_time }}</p>
<p>{{__('message.Room Name')}}: {{ $appointment->slot->room_name }}</p>
<p>{{__('message.status')}}: {{ $appointment->status }}</p>


@if($appointment->status === 'confirmed')
    <form method="POST" action="{{ route('doctor.appointments.update', $appointment->id) }}">
        @csrf
        @method('PUT')
        <button type="submit">{{ __('message.Mark As Completed') }}</button>
    </form>
@endif

<hr>


<h2>{{__('message.prescription')}}</h2>
@if($appointment->prescription)
    <p>{{__('message.Diagnosis')}}: {{ $appointment->prescription->diagnosis }}</p>
    <p>{{ __('message.notes') }}: {{ $appointment->prescription->notes }}</p>
    <a href="{{ route('doctor.prescriptions.edit', $appointment->prescription->id) }}">{{ __('message.Edit Prescription') }}</a>
@else
    <a href="{{ route('doctor.prescriptions.create', $appointment->id) }}">{{__('message.Add Prescription')}}</a>
@endif

<hr>

{{-- Lab Requests --}}
<h2>{{__('message.lab_requests')}}</h2>
@forelse($appointment->labRequests as $labRequest)
    <p>{{__('message.Test')}}: {{ $labRequest->tests_required }}</p>
    <p>{{__('message.status')}}: {{ $labRequest->status }}</p>
    @if($labRequest->result)
        <p>{{__('message.Result')}}: <a href="{{ asset('storage/' . $labRequest->result->result) }}" target="_blank">{{__('message.view result')}}</a></p>
        <p>{{ __('message.Lab Comment') }} : {{ $labRequest->result->notes }}</p>
        @if ($labRequest->result->doctor_comment)
        <p>{{__('message.doctor comment')}}: {{ $labRequest->result->doctor_comment }}</p>
        @else
        <form method="POST" action="{{ route('doctor.lab.result.update', $labRequest->result->id) }}">
            @csrf
            @method('PUT')
            <textarea name="doctor_comment" placeholder="Add Your Comment"></textarea>
            <button type="submit" class="btn btn-primary">{{ __('message.Add Comment') }}</button>
        </form>
        
        @endif
        @else
        <p>{{ __('message.Waiting for lab results') }}</p>
    @endif
    <br>
@empty
    <p>{{ __('message.No lab requests yet') }}</p>
@endforelse

<a href="{{ route('doctor.lab.create', $appointment->id) }}">{{ __('message.Request Lab Test') }}</a>

@endsection