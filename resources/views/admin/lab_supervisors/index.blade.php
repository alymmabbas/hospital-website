@extends('layouts.layout')

@section('content')

<a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>

<h1>{{__('message.lab_supervisor')}}</h1>


<br>

@forelse($labSupervisors as $supervisor)
    <p>{{ __('message.name') }}: {{ $supervisor->name }}</p>
    <p>{{ __('message.email') }}: {{ $supervisor->email }}</p>
    <p>{{ __('message.phone') }}: {{ $supervisor->phone }}</p>
    <p>{{__('message.Status')}}: {{ $supervisor->is_active ? 'Active' : 'Inactive' }}</p>

    <form method="POST" action="{{ route('admin.doctors.changestatus', $supervisor->id) }}">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-sm {{ $supervisor->is_active ? 'btn-warning' : 'btn-success' }}">
            {{ $supervisor->is_active ? 'Deactivate' : 'Activate' }}
        </button>
    </form>

    <br>
@empty
    <p>{{__('message.No lab supervisors yet')}}.</p>
@endforelse

{{ $labSupervisors->links() }}

@endsection