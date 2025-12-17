<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Optional Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
        }
        .landing-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 1rem 3rem rgba(0,0,0,0.2);
            padding: 3rem 2rem;
            max-width: 500px;
            width: 100%;
            text-align: center;
            transition: transform 0.3s ease;
        }
        .landing-card:hover {
            transform: translateY(-5px);
        }
        .btn-custom {
            min-width: 120px;
            font-weight: 600;
            transition: transform 0.2s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
        }
        h1 {
            font-weight: 700;
        }
        p {
            color: #6c757d;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="landing-card">
        <h1 class="mb-3">{{ config('app.name', 'Laravel') }}</h1>
        <p class="mb-4">"The Barangay Permit Application Portal is a web-based system that allows residents to request and track barangay permits online. Submit applications, upload documents, and check status without visiting the office. Administrators can review, approve, or reject applications digitally, making the process faster, easier, and more transparent for everyone."</p>

        <div class="d-flex justify-content-center gap-3 flex-wrap">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/home') }}" class="btn btn-primary btn-custom">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-success btn-custom">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-outline-dark btn-custom">Register</a>
                    @endif
                @endauth
            @endif
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
