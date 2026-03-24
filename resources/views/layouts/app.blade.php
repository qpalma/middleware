<!DOCTYPE html>
<html>
<head>
    <title>Insurance App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">Insurance</a>

        <div class="navbar-nav me-auto">
            <a class="nav-link text-white" href="{{ route('owners.index') }}">
                Owners
            </a>
        </div>

        <div class="navbar-nav">
            @guest
                <a class="nav-link text-white" href="{{ route('login') }}">Login</a>
                <a class="nav-link text-white" href="{{ route('register') }}">Register</a>
                <a class="nav-link text-white" href="{{ route('owners.index') }}">Continue as Guest</a>
            @endguest

            @auth
                <span class="nav-link text-white">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link text-white" style="text-decoration: none;">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>

@yield('content')

</body>
</html>
