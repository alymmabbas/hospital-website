@extends('layouts.layout')

@section('content')

<div style="text-align:center; padding:50px">
    <h1>404</h1>
    <h2>Page Not Found</h2>
    <p>The page you're looking for doesn't exist.</p>
    <a href="{{ url()->previous() }}" class="btn btn-secondary">← Go Back</a>
</div>

@endsection