@extends('layouts.layout')

@section('content')
<a href="{{ route('lab.requests.index') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>



@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

<h1>{{ __('message.Lab Request Details') }}</h1>

<p>{{__('message.Patient')}}: {{ $labRequest->patient->name }}</p>
<p>{{__('message.doctor')}}: {{ $labRequest->doctor->name }}</p>
<p>{{ __('message.Test Type') }}: {{ $labRequest->tests_required }}</p>
<p>{{__('message.Comments')}}: {{ $labRequest->comments }}</p>
<p>{{__('message.Comments')}}: {{ $labRequest->status }}</p>

<hr>

@if($labRequest->result)
    <h2>{{ __('message.Result Already Uploaded') }}</h2>
    <p>{{ __('message.Result') }}: {{ $labRequest->result->result }}</p>
    <p>{{ __('message.Notes') }}: {{ $labRequest->result->notes }}</p>
@else
    <h2>{{__('message.Upload Result')}}</h2>
    <form method="POST" action="{{ route('lab.results.store') }}" 
      enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="lab_request_id" value="{{ $labRequest->id }}">

    <div>
        <label>{{__('message.Result File')}}</label>
        <input type="file" name="result" accept=".pdf,.jpg,.jpeg,.png">
    </div>

    <div>
        <label>{{ __('message.Notes') }}</label>
        <textarea name="notes" placeholder="Additional notes..."></textarea>
    </div>

    <button type="submit">{{ __('message.Upload Result') }}</button>
</form>
@endif

@endsection