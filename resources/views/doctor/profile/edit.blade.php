@extends('layouts.layout')

@section('content')
<a href="{{ route('doctor.dashboard') }}" class="btn btn-secondary btn-sm">← {{ __('message.back') }}</a>

<h1>{{__('message.Edit Medical Profile')}}</h1>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

<form method="POST" action="{{ route('doctor.profile.update') }}">
    @csrf
    @method('PUT')

    <div>
        <label>{{__('message.Specialization')}}</label>
        <input type="text" name="specialization" 
               value="{{ old('specialization', $doctor->doctorProfile->specialization ?? '') }}">
    </div>

    <div>
        <label>{{__('message.Bio')}}</label>
        <textarea name="bio">{{ old('bio', $doctor->doctorProfile->bio ?? '') }}</textarea>
    </div>

    <button type="submit">{{__('message.Save Profile')}}</button>
</form>

<br>
<a href="/user/profile">{{__('message.Edit Personal Info & Photo')}}</a>
<a href="/user/password">{{__('message.Change Password')}}</a>

@endsection