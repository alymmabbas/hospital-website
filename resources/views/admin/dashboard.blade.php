@extends('layouts.layout')

@section('content')
<h1>{{__('message.Welcome')}} {{ auth()->user()->name }}</h1>
<h1>{{ __('message.Admin Dashboard') }}</h1>
<p>{{ __('message.Total Doctors') }}: {{ $totalDoctors }}</p>
<a href="{{ route('admin.doctors') }}">{{__('message.View all doctors')}}</a><br>
<p>{{ __('message.total lab supervisors') }}: {{ $totalSupervisors }}</p>
<a href="{{ route('admin.lab_supervisors.index') }}">{{__('message.lab_supervisor')}}</a><br>
<p>{{ __('message.total pharmacists') }}: {{ $totalPharmacists }}</p>
<a href="{{ route('admin.pharmacist.index') }}">{{__('message.pharmacist')}}</a><br>
<p>{{__('message.Total Patients')}}: {{ $totalPatients }}</p>
<p>{{ __('message.Total Appointments') }}: {{ $totalAppointments }}</p>
<p>{{ __('message.Total Products') }}: {{ $totalProducts }}</p>
<a href="{{ route('admin.products.index') }}">{{ __('message.View all Products') }}</a>
<p>{{ __('message.Total Orders') }}: {{ $totalOrders }}</p>
<a href="{{ route('admin.orders.index') }}">{{ __('message.View all Orders') }}</a><br>
<a href={{ route('admin.doctors.create') }} class="btn btn-success">{{__('message.create staff member')}}</a> <br>
@endsection