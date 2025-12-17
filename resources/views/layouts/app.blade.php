<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    
</head>
<body class="d-flex flex-column min-vh-100">
    <div id="app" class="d-flex flex-column flex-grow-1">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                    aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarContent">
                    <!-- Left Side -->
                    <ul class="navbar-nav me-auto"></ul>

                    <!-- Right Side -->
                    <div class="d-flex flex-column flex-lg-row gap-2">
                        @guest
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="btn btn-outline-primary mb-2 mb-lg-0">Login</a>
                            @endif

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary mb-2 mb-lg-0">Register</a>
                            @endif
                        @else
                            <a href="{{ route('user.profile') }}" class="btn btn-outline-secondary mb-2 mb-lg-0">Profile</a>

                            @if (Auth::user()->role === 'resident')
                                <a href="{{ route('permits.index') }}" class="btn btn-outline-success mb-2 mb-lg-0">My Permits</a>
                                <a href="{{ route('permits.create') }}" class="btn btn-success mb-2 mb-lg-0">Apply Permit</a>
                            @endif

                            @if (Auth::user()->role === 'admin')
                                <a href="{{ route('permit.permit') }}" class="btn btn-outline-success mb-2 mb-lg-0">Permit</a>
                                <a href="{{ route('permit-types.index') }}" class="btn btn-success mb-2 mb-lg-0">Permit Types</a>
                            @endif
                            
                            <form method="POST" action="{{ route('logout') }}" class="d-inline mb-2 mb-lg-0">
                                @csrf
                                <button type="submit" class="btn btn-danger">Logout</button>
                            </form>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow-1 py-4">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-dark text-white py-4 mt-auto">
            <div class="container text-center">
                <p class="mb-1">&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.</p>
                <p class="mb-0">
                    <a href="#" class="text-white me-2">Privacy Policy</a> |
                    <a href="#" class="text-white ms-2">Terms of Service</a>
                </p>
            </div>
        </footer>
    </div>
</body>

</html>
