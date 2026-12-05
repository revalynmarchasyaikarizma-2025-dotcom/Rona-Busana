
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rona Busana')</title>

    @stack('styles')

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f7f2ec;
            color: #49382f;
        }

        .dashboard-header {
            background: #795548;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dashboard-header h2 {
            margin: 0;
        }

        .logout button {
            background: white;
            color: #795548;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        main {
            padding: 40px 7%;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            color: #795548;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000010;
        }

        .card h3 {
            color: #795548;
        }

        .card p {
            color: #777;
            line-height: 1.6;
        }

        .role {
            display: inline-block;
            background: #ead9c9;
            color: #795548;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
        }
    </style>
</head>

<body>
    @hasSection('guest-navbar')
        @yield('guest-navbar')
    @else
        <header class="dashboard-header">
            <h2>Rona Busana</h2>

            @auth
                <form class="logout" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @endauth
        </header>
    @endif

    <main>
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
