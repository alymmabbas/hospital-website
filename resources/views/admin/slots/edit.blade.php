@extends('layouts.layout')

@section('content')
<a href="{{ route('admin.doctors') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>


@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
<h1>{{__('message.Edit Slot')}}</h1>

<form method="POST" action="{{ route('admin.slots.update', $slot->id) }}">
    @csrf
    @method('PUT')

    <div>
        <label>{{__('message.date')}}</label>
        <input type="date" name="date" value="{{ $slot->date }}">
    </div>

    <div>
        <label>{{__('message.Start Time')}}</label>
        <input type="time" name="start_time" value="{{ $slot->start_time }}">
    </div>

    <div>
        <label>{{__('message.End Time')}}</label>
        <input type="time" name="end_time" value="{{ $slot->end_time }}">
    </div>

    <div>
        <label>{{__('message.Room Name')}}</label>
        <input type="text" name="room_name" value="{{ $slot->room_name }}">
    </div>

    <button type="submit">{{__('message.Update')}}</button>
</form>

@endsection