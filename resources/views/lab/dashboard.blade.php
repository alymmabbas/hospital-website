@extends('layouts.layout')
@section('content')


@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
<h1>{{__('message.Welcome')}} {{ auth()->user()->name }}</h1>
<h1>{{ __('message.Lab Supervisor Dashboard') }}</h1>

<a href="{{ route('lab.requests.index') }}">{{ __('message.All Lab Requests') }}</a>

<h2>{{ __('message.Pending Requests') }}</h2>

@forelse($labRequests as $labRequest)
    <p>{{__('message.Patient')}}: {{ $labRequest->patient->name }}</p>
    <p>{{__('message.Test')}}: {{ $labRequest->test_type }}</p>
    <p>{{__('message.doctor')}}: {{ $labRequest->doctor->name }}</p>
    <a href="{{ route('lab.requests.show', $labRequest->id) }}">{{__('message.Upload Result')}}</a>
    <br>
@empty
    <p>{{ __('message.No pending requests') }}</p>
@endforelse
<br>
@endsection