@extends('layouts.layout')
@section('content')
<a href="{{ route('patient.doctors') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>

<h1>Available slots</h1>


@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
@forelse($slots as $slot)
<p>{{__('message.date')}}: {{ $slot ->date }}</p>
<p>{{__('message.time')}}: {{ $slot -> start_time }} - {{ $slot -> end_time }}</p>
<p>{{__('message.Room Name')}}: {{ $slot -> room_name }}</p>
<form method="POST" action="{{ route('patient.appointments.store') }}">
    @csrf
    <input type="hidden" name="doctor_slot_id" value="{{ $slot->id }}">
    <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
    <button type="submit">{{__('message.Book')}}</button>
</form>
<br>
@empty
<p>{{ __('message.No available slots for this Doctor') }}</p>
@endforelse

@endsection