@extends('layouts.layout')

@section('content')
<a href="{{ route('patient.profile') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>


@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
<h1>{{__('message.History with Dr.')}} {{ $doctor->name }}</h1>

@forelse($appointments as $appointment)
    <p>{{__('message.date')}}: {{ $appointment->slot->date }}</p>
    <p>{{__('message.status')}}: {{ $appointment->status }}</p>

    @if($appointment->prescription)
        <h3>{{__('message.prescription')}}</h3>
        <p>{{__('message.Diagnosis')}}: {{ $appointment->prescription->diagnosis }}</p>

        @foreach($appointment->prescription->items as $item)
            <p>{{ $item->product->name }} 
               - {{ $item->dose }} 
               - {{ $item->duration }}
            </p>
        @endforeach
    @endif

    @if($appointment->labRequests->count() > 0)
        <h3>{{__('message.lab_requests')}}</h3>
        @foreach($appointment->labRequests as $labRequest)
            <p>{{__('message.Test')}}: {{ $labRequest->tests_required }}</p>
            <p>{{__('message.status')}}: {{ $labRequest->status }}</p>
            @if($labRequest->result)
                <p>{{__('message.Result')}} : <a href="{{ asset('storage/' . $labRequest->result->result) }}" target="_blank">View Result</a></p>
              <a href="{{ asset('storage/' . $labRequest->result->result) }}" download class="btn btn-primary">Download Result </a>
                 @if ($labRequest->result->doctor_comment)
                <p>{{__('message.doctor comment')}}: {{ $labRequest->result->doctor_comment }}</p>
                @else
                <p>{{ __('message.Doctor has not viewed it yet') }}</p>
                @endif
            @endif    
            <hr>
        @endforeach
    @endif

    <br>
@empty
    <p>{{__('message.No history with this doctor yet')}}.</p>
@endforelse

@endsection