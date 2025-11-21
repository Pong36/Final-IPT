<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Community Workshop Hub' }}</title>
    {{-- Bootstrap CSS via CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('landing') }}">Workshop Hub</a>
            <div>
                <a class="nav-link d-inline text-white" href="{{ route('workshops.index') }}">Workshops</a>
                <a class="nav-link d-inline text-white" href="{{ route('instructors.index') }}">Instructors</a>
                <a class="nav-link d-inline text-white" href="{{ route('registrations.index') }}">Registrations</a>
                <a class="nav-link d-inline text-white" href="{{ route('about') }}">About</a>
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
