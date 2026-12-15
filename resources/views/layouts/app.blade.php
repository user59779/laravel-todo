<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Laravel Todo')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header>
        <nav>
            <a href="{{ url('/') }}">
                Laravel Todo
            </a>

            <div class="nav-actions">
                @auth
                    <span>{{ auth()->user()->name }}</span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit">
                            Вийти
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}">
                        Увійти
                    </a>

                    <a href="{{ route('register') }}">
                        Реєстрація
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
