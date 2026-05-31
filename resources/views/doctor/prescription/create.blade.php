@extends('layouts.layout')

@section('content')
<a href="{{ route('doctor.appointments.show', $appointment->id) }}" class="btn btn-secondary btn-sm">← {{__('message.back')}}</a>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
<h1>{{__('message.Add Prescription')}}</h1>

<form method="POST" action="{{ route('doctor.prescriptions.store') }}">
    @csrf
    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

    <div>
        <label>{{__('message.Diagnosis')}}</label>
        <textarea name="diagnosis">{{ old('diagnosis') }}</textarea>
    </div>

    <div>
        <label>{{__('message.notes')}}</label>
        <textarea name="notes">{{ old('notes') }}</textarea>
    </div>

    <hr>
    <h3>{{ __('message.Medications') }}</h3>

    <div id="medications">
        <div class="medication-row">
            <select name="products[]">
                <option value="">{{__('message.Select Product')}}</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>
            <input type="text" name="dosage[]" placeholder="Dosage e.g. 500mg">
            <input type="text" name="duration[]" placeholder="Duration e.g. 7 days">
            <input type="text" name="instructions[]" placeholder="Instructions (optional)">
        </div>
    </div>

    <button type="button" onclick="addMedication()">+ {{__('message.Add Another Medication')}}</button>

    <br><br>
    <button type="submit">{{__('message.Save Prescription')}}</button>
</form>

<script>
function addMedication() {
    const div = document.querySelector('.medication-row').cloneNode(true);
    div.querySelectorAll('input').forEach(i => i.value = '');
    div.querySelector('select').selectedIndex = 0;
    document.getElementById('medications').appendChild(div);
}
</script>

@endsection