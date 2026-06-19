<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Clinic Management System') }}</title>
    <link rel="shortcut icon" href="{{asset('images/favicon.png')  }}" type="image/x-icon">
    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
        }
        .hero-section {
            background: linear-gradient(135deg, #e0f2fe 0%, #f0fdf4 100%);
            min-height: 75vh;
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>

    <!-- Modern Navbar -->
    <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm sticky-top py-3">
        <div class="container">
            <!-- Brand / Logo -->
            <a class="navbar-brand fw-bold text-primary tracking-wider d-flex align-items-center gap-2" href="#">
               <img src="{{asset('images/sticky-logo.png')}}" alt="Clinic Logo" style="height:60px;">               
           
            </a>

            <!-- Mobile Toggler -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-md-0 ms-md-4">
                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" aria-current="page" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="/#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="/#about">About</a>
                    </li>
                </ul>

                <!-- Right Side Auth Links -->
                <ul class="navbar-nav ms-auto align-items-md-center gap-2 mt-2 mt-md-0">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-dark px-3" href="/register">Sign Up</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold" href="/login">Sign In</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Content Injected Here -->
    {{ $slot }}

    <!-- Simple Footer -->
    <footer class="bg-white border-top py-4">
        <div class="container text-center text-secondary">
            <p class="mb-0">&copy; {{ date('Y') }} MedLink Clinic System. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>