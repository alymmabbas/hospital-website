@extends('layouts.layout')

@section('content')
<a href="{{ route('admin.doctors') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
<h1>{{ __('message.create staff member') }}</h1>
<form action="{{ route('admin.doctors.store') }}" method="post">
    @csrf
    {{ __('message.role') }} : <select name="role">
            <option value="doctor" >{{ __('message.doctor') }}</option>
            <option value="lab_supervisor" >{{ __('message.lab_supervisor') }}</option>
            <option value="pharmacist" >{{ __('message.pharmacist') }}</option>
        </select> <br>
    {{ __('message.name') }}: <input type="text" name="name" value="{{ old('name') }}"> <br>
    {{ __('message.email') }}: <input type="email" name="email" value="{{ old('email') }}"> <br>
    {{ __('message.password') }}: <input type="password" name="password"> <br>
    {{ __('message.phone') }}: <input type="text" name="phone" value="{{ old('phone') }}"> <br>
    {{__('message.gender')}}:   <select name="gender">
            <option value="">Select Gender</option>
            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>{{__('message.male')}}</option>
    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>{{ __('message.female') }}</option>
        </select> <br>
    D{{ __('message.date of birth') }}: <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"> <br>
    <button type="submit" class="btn btn-primary">{{ __('message.create staff member') }}</button> <br>
</form>
@endsection

