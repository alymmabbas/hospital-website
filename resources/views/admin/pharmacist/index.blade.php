@extends('layouts.layout')

@section('content')

<a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>

<h1>{{__('message.pharmacist')}}</h1>

<br><br>

@forelse($pharmacists as $pharmacist)
    <p>{{ __('message.name') }}: {{ $pharmacist->name }}</p>
    <p>{{ __('message.email') }}: {{ $pharmacist->email }}</p>
    <p>{{ __('message.phone') }}: {{ $pharmacist->phone }}</p>
    <p>{{__('message.Status')}}: {{ $pharmacist->is_active ? 'Active' : 'Inactive' }}</p>

    <form method="POST" action="{{ route('admin.doctors.changestatus', $pharmacist->id) }}">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-sm {{ $pharmacist->is_active ? 'btn-warning' : 'btn-success' }}">
            {{ $pharmacist->is_active ? 'Deactivate' : 'Activate' }}
        </button>
    </form>

    <br>
@empty
    <p>{{ __('message.No Pharmacists yet') }}.</p>
@endforelse

{{ $pharmacists->links() }}

@endsection