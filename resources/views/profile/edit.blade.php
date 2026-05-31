@extends('layouts.layout')

@section('content')

<h1>Edit My Profile</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

<form method="POST" action="{{ route('profile.update') }}" 
      enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div>
        <label>Profile Picture</label><br>
        @if($user->profile_picture)
            <img src="{{ asset('storage/' . $user->profile_picture) }}" 
                 width="80" style="border-radius:50%"><br>
        @endif
        <input type="file" name="profile_picture" accept=".jpg,.jpeg,.png">
    </div>

    <div>
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}">
    </div>

    <div>
        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
    </div>

    <div>
        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" 
               value="{{ old('date_of_birth', $user->date_of_birth) }}">
    </div>

    <div>
        <label>Gender</label>
        <select name="gender">
            <option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>Male</option>
            <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Female</option>
        </select>
    </div><br>
{{ __('message.Update Password') }}
<form method="POST" action="{{ route('user-password.update') }}">

    @csrf
    @method('PUT')

    <input type="password" name="current_password" placeholder="current_password">

    <input type="password" name="password" placeholder="password">

    <input type="password" name="password_confirmation" placeholder="password_confirmation">

    <button type="submit">
        {{ __('message.Update Password') }}
    </button>

</form>

    <button type="submit">Update Profile</button>
</form>

@endsection