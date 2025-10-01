<!DOCTYPE html>
<html>
<head>
    <title>Blog Post System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('style.css') }}" rel="stylesheet">

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="">Blog</a>
            <div>
                @auth
                    <span class="text-white me-3"></span>
                    <a href="" class="btn btn-outline-light btn-sm">Logout</a>
                @else
                    <a href="" class="btn btn-outline-light btn-sm">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
