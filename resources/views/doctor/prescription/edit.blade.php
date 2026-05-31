@extends('layouts.layout')

@section('content')
<a href="{{ route('doctor.appointments.show', $appointment->id) }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
<h1>{{__('message.Edit Prescription')}}</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('doctor.prescriptions.update', $prescription->id) }}">
    @csrf
    @method('PUT')

    <div>
        <label>{{__('message.Diagnosis')}}</label>
        <textarea name="diagnosis">{{ old('diagnosis', $prescription->diagnosis) }}</textarea>
    </div>

    <div>
        <label>{{__('message.notes')}}</label>
        <textarea name="notes">{{ old('notes', $prescription->notes) }}</textarea>
    </div>

    <hr>
    <h3>{{ __('message.Current Medications') }}</h3>

    @forelse($prescription->items as $item)
        <p>{{ $item->product->name }} 
           — {{ $item->dosage }} 
           — {{ $item->duration }}
        </p>
    @empty
        <p>{{ __('message.No medications added yet') }}</p>
    @endforelse

    <button type="submit">{{__('message.update prescription')}}</button>
</form>

@endsection