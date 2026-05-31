@extends('layouts.layout')

@section('content')

 @foreach ($doctors as $doctor)
 <p>D{{__('message.name')}}:{{ $doctor->name }}</p>
 @if ($doctor->profile_picture)
 <P>{{__('message.profile Picture')}}</P>
 <img src="{{ asset('storage/' . $doctor->profile_picture) }}" width="60" style="border-radius:50%" alt="{{ $doctor->name }}">
 @endif
  @if($doctor -> doctorProfile)
 <p>{{__('message.Specialization')}}:{{ $doctor->doctorProfile->specialization }}</p>
 <p>{{__('message.Bio')}}:{{ $doctor->doctorProfile->bio }}</p>

 
 @else
 <p>doctor profile not updated</p>
 @endif
 <a href="{{ route('patient.slots', $doctor->id) }}">{{__('message.Doctor Slots')}}</a>
 <br>
 <a href="{{ route('patient.history', $doctor->id) }}">My history</a>
 @endforeach
  {{ $doctors->links() }}

@endsection