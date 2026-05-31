<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" 
      dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_name') | Hospital</title>
    @if(app()->getLocale() == 'ar')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    @yield('title')
</head>
<body class="bg-light">

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        
        {{-- Brand --}}
        <a class="navbar-brand fw-bold" href="/">🏥 Hospital</a>

        {{-- Toggle for mobile --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            
            {{-- Left Links Based On Role --}}
            @auth
                <ul class="navbar-nav me-auto">
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">{{ __('message.dashboard') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.doctors') }}">{{ __('message.doctors') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.products.index') }}">{{ __('message.products') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.orders.index') }}">{{ __('message.orders') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.lab_supervisors.index') }}">{{__('message.lab_supervisor')}}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.appointments.index') }}">{{__('message.appointments')}}</a>
                        </li>

                    @elseif(auth()->user()->role === 'doctor')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('doctor.dashboard') }}">{{ __('message.dashboard') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('doctor.appointments.index') }}">{{ __('message.appointments') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('doctor.profile.edit') }}">{{__('message.mediacl profile')}}</a>
                        </li>

                    @elseif(auth()->user()->role === 'patient')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('patient.dashboard') }}">{{ __('message.dashboard') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('patient.doctors') }}">{{ __('message.doctors') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('patient.profile') }}">{{ __('message.my_profile') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('patient.pharmacy') }}">{{ __('message.pharmacy') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('patient.orders.index') }}">{{ __('message.my_orders') }}</a>
                        </li>

                    @elseif(auth()->user()->role === 'lab_supervisor')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('lab.dashboard') }}">{{ __('message.dashboard') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('lab.requests.index') }}">{{__('message.lab_requests')}}</a>
                        </li>

                    @elseif(auth()->user()->role === 'pharmacist')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('pharmacist.dashboard') }}">{{ __('message.dashboard') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('pharmacist.products.index') }}">{{ __('message.products') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('pharmacist.orders.index') }}">{{ __('message.orders') }}</a>
                        </li>
                    @endif
                </ul>
            @endauth

            {{-- Right Side --}}
            <ul class="navbar-nav ms-auto align-items-center">
                
                {{-- Language Switcher --}}
                <li class="nav-item me-2">
                    <a href="{{ route('language.switch', 'en') }}" 
                       class="btn btn-sm btn-outline-light">EN</a>
                    <a href="{{ route('language.switch', 'ar') }}" 
                       class="btn btn-sm btn-outline-light">AR</a>
                </li>

                @auth
                    {{-- Profile Photo & Name --}}
                    <li class="nav-item me-2">
                        @if(auth()->user()->profile_picture)
                            <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                                 width="35" height="35"
                                 style="border-radius:50%; object-fit:cover">
                        @endif
                        <span class="text-white">{{ auth()->user()->name }}</span>
                    </li>

                    {{-- Edit Profile --}}
                    <li class="nav-item me-2">
                        <a href="{{ route('profile.edit') }}" 
                           class="btn btn-sm btn-outline-light">
                            {{ __('message.edit_profile') }}
                        </a>
                    </li>

                    {{-- Logout --}}
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger">
                                {{ __('message.logout') }}
                            </button>
                        </form>
                    </li>

                    {{-- Notifications Bell --}}
                    <li class="nav-item me-2 dropdown">
                        <a class="nav-link dropdown-toggle text-white" 
                        href="#" 
                        data-bs-toggle="dropdown">
                            🔔
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="badge bg-danger">
                                    {{ auth()->user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="min-width:300px">
                            @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
                                <li>
                                    <a class="dropdown-item" 
                                    href="{{ route('notifications.read', $notification->id) }}">
                                        {{ $notification->data['message'] }}
                                    </a>
                    </li>
        @empty
            <li>
                <span class="dropdown-item text-muted">No new notifications</span>
            </li>
        @endforelse

        @if(auth()->user()->unreadNotifications->count() > 0)
            <li><hr class="dropdown-divider"></li>
            <li>
                <a class="dropdown-item text-center" 
                   href="{{ route('notifications.readAll') }}">
                    Mark all as read
                </a>
            </li>
        @endif
    </ul>
</li>

                @else
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="btn btn-sm btn-light me-2">
                            {{ __('message.login') }}
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-outline-light">
                            {{ __('message.register') }}
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- Flash message --}}
<div class="container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

{{-- Main Content --}}
<div class="container">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>