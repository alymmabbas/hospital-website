@extends('layouts.layout')

@section('content')
<a href="{{ route('pharmacist.products.index') }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>


@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
@if ($errors->any())
@foreach ($errors->all() as $error)
<div class="alert alert-danger">{{ $error }}</div>
@endforeach
@endif

    <form method="POST" action="{{ route('pharmacist.products.store') }}" enctype="multipart/form-data">
    @csrf

    <label>{{__('message.Creat Product')}}</label><br>
    {{ __('message.name') }}: <input type="text" name="name" value="{{ old('name') }}"> <br>
    {{__('message.description')}}: <input type="text" name="description" value="{{ old('description') }}"> <br>
    {{__('message.price')}}: <input type="number" name="price" value="{{ old('price') }}"> <br>
    {{__('message.Quantity')}}: <input type="number" name="quantity" value="{{ old('quantity') }}"> <br>
    {{__('message.Product Image')}}: <input type="file" name="image" accept=".jpg, .jpeg, .png,">
    </select>

    <button type="submit" class="btn btn-primary">{{__('message.Create')}}</button>
</form>
@endsection

