<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carvora - Admin Panel</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Navbar Admin */
        .admin-nav {
            background: #ffffff;
            border-bottom: 1px solid #e9ecef;
            padding: 15px 20px;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
            color: #212529;
            text-decoration: none;
        }

        .btn-link {
            text-decoration: none;
            color: #6c757d;
            font-weight: 500;
            font-size: 14px;
        }

        .btn-link:hover {
            color: #3b82f6;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .btn-logout {
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }

        .admin-container {
            flex: 1;
            max-width: 1200px;
            width: 100%;
            margin: 20px auto;
            padding: 20px;
        }

        .admin-footer {
            background-color: #e9ecef;
            color: #6c757d;
            text-align: center;
            padding: 20px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <nav class="admin-nav">
        <div class="nav-container">
            <div class="nav-left">
                <a href="{{ route('admin.index') }}" class="logo">Carvora Admin</a>
                <a href="{{ route('home') }}" class="btn-link">← Ke Website User</a>
            </div>
            <div class="nav-right">
                <span style="font-size: 14px; font-weight:500;">{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        @if (session('success'))
            <div
                style="background: #d1fae5; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </div>

    <footer class="admin-footer">
        <p>2026 Copyright Store</p>
    </footer>

</body>

</html>
