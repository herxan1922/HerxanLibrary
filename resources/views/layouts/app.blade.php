<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'HerxanLibrary') }}</title>
</head>
<body>
    <header>
        <nav>
            <ul>
                @auth
                    <li>Halo, {{ Auth::user()->name }}</li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </li>
                @endauth

                @guest
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('register') }}">Register</a></li>
                @endguest
            </ul>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
