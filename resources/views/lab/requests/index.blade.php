@extends('layouts.layout')

@section('content')
<a href="{{ route('lab.dashboard') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>

<h1>{{ __('message.All Lab Requests') }}</h1>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

@forelse($labRequests as $labRequest)
    <p>{{__('message.Patient')}}: {{ $labRequest->patient->name }}</p>
    <p>{{__('message.doctor')}}: {{ $labRequest->doctor->name }}</p>
    <p>{{ __('message.Test') }}: {{ $labRequest->tests_required }}</p>
    <p>{{__('message.status')}}: {{ $labRequest->status }}</p>
    <a href="{{ route('lab.requests.show', $labRequest->id) }}">{{__('message.view')}}</a>
    <br>
@empty
    <p>No lab requests yet.</p>
@endforelse
 {{ $labRequests->links() }}

@endsection