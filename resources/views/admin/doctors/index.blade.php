@extends('layouts.layout')

@section('content')



 @foreach ($doctors as $doctor)
 <a href="{{ route('admin.doctors.show', $doctor->id) }}">#{{__('message.doctor')}}{{ $loop->iteration }}</a>
 <p>{{ __('message.name') }}:{{ $doctor->name }}</p>
 <p>{{ __('message.phone') }}{{ $doctor->phone }}</p>
 <p>{{ __('message.email') }}:{{ $doctor->email }}</p>
  @if ($doctor -> doctorProfile)
 <p>{{__('message.Specialization')}}:{{ $doctor->doctorProfile->specialization }}</p>
 @else
 <p>doctor profile not updated</p>
 @endif
 <form method="POST" action="{{ route('admin.doctors.changestatus', $doctor->id) }}">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-sm {{ $doctor->is_active ? 'btn-warning' : 'btn-success' }}">
            {{ $doctor->is_active ? 'Deactivate' : 'Activate' }}
        </button>
    </form>
 <br>
 @endforeach
 {{ $doctors->links() }}
@endsection