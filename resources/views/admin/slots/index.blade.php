@extends('layouts.layout')
@section('title')
<h1>{{__('message.Doctor Slots')}}</h1>
@endsection
@section('content')
@section('content')

<a href={{ route('admin.slots.create') }} class="btn btn-success">{{__('message.Create Slot')}}</a> <br>
 @foreach ($slots as $slot)
 <p>{{__('message.name')}}:{{ $slot->doctor->name }}</p>
 <p>{{__('message.date')}}:{{ $slot->date }}</p>
 <p>{{__('message.Start Time')}}:{{ $slot->start_time }}</p>
 <p>{{__('message.Room Name')}}:{{ $slot->room_name }}</p>
 
  <br>
 @endforeach
  {{ $slots->links() }}

@endsection