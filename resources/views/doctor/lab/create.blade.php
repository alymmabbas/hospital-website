@extends('layouts.layout')
<a href="{{ route('doctor.appointments.index') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>

@section('content')

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

<h1>{{__('message.Request Lab Test')}}</h1>

<form method="POST" action="{{ route('doctor.lab.store') }}">
    @csrf
    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

    <div>
        <label>{{__('message.test Type')}}</label>
        <input type="text" name="tests_required" placeholder="e.g. Blood Test, X-Ray, MRI">
    </div>

    <div>
        <label>{{__('message.Comments')}}</label>
        <textarea name="comments" placeholder="Additional details..."></textarea>
    </div>

    <button type="submit">{{__('message.Submit Request')}}</button>
</form>

@endsection