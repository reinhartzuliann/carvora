<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carvora - Temukan Mobil Impianmu</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8f9fa;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;

        }

        nav {
            background-color: #ffffff;
            border-bottom: 1px solid #e9ecef;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #212529;
            text-decoration: none;
            letter-spacing: 0.5px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: #6c757d;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: #3b82f6;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .btn-login {
            background-color: #3b82f6;
            color: white;
            padding: 8px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
        }

        .btn-login:hover {
            background-color: #2563eb;
        }

        .cart-icon {
            text-decoration: none;
            color: #495057;
            font-size: 20px;
            position: relative;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -10px;
            background-color: #dc3545;
            color: white;
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 50%;
        }

        main {
            flex-grow: 1;
            /* Membuat konten di tengah mengambil sisa ruang kosong */
            width: 100%;
        }

        footer {
            background-color: #e9ecef;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #6c757d;
            width: 100%;
        }

        .btn-logout {
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            text-decoration: underline;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <nav>
        <div class="nav-container">
            <a href="{{ route('home') }}" class="logo">Carvora</a>
            <div class="nav-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('shop') }}">Shop</a>
                <a href="{{ route('promo') }}">Promo</a>
                <a href="{{ route('privacy') }}">Privacy</a>
            </div>
            @auth
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.index') }}"
                        style="background-color: #3b82f6; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 14px; margin-left: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        ⚙️ Dashboard Admin
                    </a>
                @endif
            @endauth
            <div class="nav-actions">
                <a href="{{ route('cart.index') }}" class="cart-icon">
                    🛒
                    @if (session('cart'))
                        <span class="cart-badge">{{ count(session('cart')) }}</span>
                    @endif
                </a>

                @auth
                    <span style="font-size: 14px; font-weight:500;">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-login">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
        @if (session('success'))
            <div id="popup"
                style="position: fixed; top: 20px; right: 20px; background: #10b981; color: white; padding: 15px 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 9999;">
                {{ session('success') }}
            </div>
            <script>
                setTimeout(() => {
                    document.getElementById('popup').style.display = 'none';
                }, 3000);
            </script>
        @endif
    </main>

    <footer>
        <p>2026 Copyright Store</p>
    </footer>

</body>

</html>
