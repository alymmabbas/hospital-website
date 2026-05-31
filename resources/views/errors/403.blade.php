@extends('layouts.layout')

@section('content')

<div style="text-align:center; padding:50px">
    <h1>403</h1>
    <h2>Access Denied</h2>
    <p>You don't have permission to access this page.</p>
    <a href="{{ url()->previous() }}" class="btn btn-secondary">← Go Back</a>
</div>

@endsection