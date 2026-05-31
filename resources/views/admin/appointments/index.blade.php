@extends('layouts.layout')

@section('content')

<h1>{{__('message.appointments')}}</h1>

<table class="table table-striped">
    <thead>
        <tr>
            <th>{{__('message.Patient')}}</th>
            <th>{{__('message.doctor')}}</th>
            <th>{{__('message.date')}}</th>
            <th>{{__('message.time')}}</th>
            <th>{{__('message.status')}}</th>
        </tr>
    </thead>
    <tbody>
        @forelse($appointments as $appointment)
            <tr>
                <td>{{ $appointment->patient->name }}</td>
                <td>Dr. {{ $appointment->doctor->name }}</td>
                <td>{{ $appointment->slot->date }}</td>
                <td>{{ $appointment->slot->start_time }}</td>
                <td>{{ $appointment->status }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">{{__('message.No appointments yet')}}.</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $appointments->links() }}

@endsection