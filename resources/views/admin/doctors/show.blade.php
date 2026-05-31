@extends('layouts.layout')

@section('content')
<a href="{{ route('admin.doctors') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>
@
<a href="{{ route('admin.slots.show', $doctor->id) }}">{{__('message.View doctor slots')}}</a>
<a href="{{ route('admin.slots.create', ['doctor' =>$doctor->id]) }}">{{ __('message.Create Slot') }}</a>
<h1>{{__('message.doctor')}} {{ $doctor->name }}</h1>
 <p>{{ __('message.phone') }}:{{ $doctor->phone }}</p>
 <p>{{ __('message.email') }}:{{ $doctor->email }}</p>
 @if ($doctor->profile_picture)
 <P>{{__('message.profile Picture')}}</P>
 <img src="{{ asset('storage/' . $doctor->profile_picture) }}" width="60" style="border-radius:50%" alt="{{ $doctor->name }}">
 @endif
 
 @if ($doctor -> doctorProfile)
 <p>{{__('message.Specialization')}}:{{ $doctor->doctorProfile->specialization }}</p>
 <p>{{__('message.Bio')}}:{{ $doctor->doctorProfile->bio }}</p>
</p>
 @else
 <p>doctor profile not updated</p>
 @endif

 <form method="POST" action="{{ route('admin.doctors.changestatus', $doctor->id) }}">
    @csrf
    @method('PATCH')
    <button type="submit" class="btn btn-warning">
        {{ $doctor->is_active ? 'Deactivate' : 'activate' }}
    </button>
 </form>
 
 <br>

@endsection