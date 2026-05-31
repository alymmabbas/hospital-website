<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System</title>
    @if(app()->getLocale() == 'ar')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="/">🏥 {{__('message.Hospital')}}</a>
        <div class="ms-auto">
            <a href="{{ route('language.switch', 'en') }}" class="btn btn-sm btn-outline-light">EN</a>
            <a href="{{ route('language.switch', 'ar') }}" class="btn btn-sm btn-outline-light">AR</a>

            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light ms-2">{{__('message.dashboard')}}</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-light ms-2">{{__('message.login')}}</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-outline-light ms-2">{{__('message.register')}}</a>
            @endauth
        </div>
    </div>
</nav>

{{-- Hero --}}
<div class="bg-primary text-white text-center py-5">
    <h1>{{__('message.Welcome to Our Hospital')}}</h1>
    <p>{{ __('message.Browse our doctors and available appointments') }}</p>
    @guest
        <a href="{{ route('register') }}" class="btn btn-light btn-lg mt-2">
            {{__('message.Register to Book an Appointment')}}
        </a>
    @endguest
</div>

{{-- Doctors --}}
<div class="container py-5">
    <h2 class="mb-4">{{__('message.Our Doctors')}}</h2>

    <div class="row">
        @forelse($doctors as $doctor)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">

                        {{-- Doctor Photo --}}
                        @if($doctor->profile_picture)
                            <img src="{{ asset('storage/' . $doctor->profile_picture) }}"
                                 width="80" style="border-radius:50%" class="mb-2">
                        @else
                            <div style="width:80px;height:80px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center" class="mb-2">
                                👤
                            </div>
                        @endif

                        <h5>{{__('message.doctor')}} {{ $doctor->name }}</h5>

                        @if($doctor->doctorProfile)
                            <p class="text-muted">{{ $doctor->doctorProfile->specialization }}</p>
                            <p>{{ $doctor->doctorProfile->bio }}</p>
                        @endif

                        <hr>

                        {{-- Available Slots --}}
                        <h6>{{ __('message.Available Slots') }}:</h6>
                        @forelse($doctor->doctorSlots->take(3) as $slot)
                            <p>📅 {{ $slot->date }} | {{ $slot->start_time }} - {{ $slot->end_time }}</p>
                        @empty
                            <p class="text-muted">{{__('message.No available slots')}}</p>
                        @endforelse

                        {{-- Book Button --}}
                        @auth
                            @if(auth()->user()->role === 'patient')
                                <a href="{{ route('patient.slots', $doctor->id) }}"
                                   class="btn btn-primary btn-sm mt-2">
                                   {{__('message.book_appointment')}}
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="btn btn-outline-primary btn-sm mt-2">
                               {{ __('message.Login to Book') }}
                            </a>
                        @endauth

                    </div>
                </div>
            </div>
        @empty
            <p>{{ __('message.No doctors available.') }}</p>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>