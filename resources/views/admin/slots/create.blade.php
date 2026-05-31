@extends('layouts.layout')

@section('content')
<a href="{{ route('admin.doctors') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
@if ($errors->any())
@foreach ($errors->all() as $error)
<div class="alert alert-danger">{{ $error }}</div>
@endforeach
@endif


    <form method="POST" action="{{ route('admin.slots.store') }}">
    @csrf

    <label>{{ __('message.Create Slot') }}</label><br>

    {{__('message.name')}}: <select name="doctor_id" class="block mt-1 w-full">
        <option value="">-- Choose Doctor --</option>

        @foreach($doctors as $doctor)
            <option value="{{ $doctor->id }}">
                {{ $doctor->name }}
            </option>
        @endforeach 
       <br>
       <hr>
    {{__('message.date')}}: <input type="date" name="date" value="{{ old('date') }}"> <br>
    {{__('message.Start Time')}}: <input type="time" name="start_time" value="{{ old('start_time') }}"> <br>
    {{__('message.End Time')}}: <input type="time" name="end_time" value="{{ old('end_time') }}"> <br>
    {{__('message.Room Name')}}: <input type="text" name="room_name" value="{{ old('room_name') }}"> <br>
    </select>

    <button type="submit" class="btn btn-primary">{{__('message.Create')}}</button>
</form>
@endsection
 
