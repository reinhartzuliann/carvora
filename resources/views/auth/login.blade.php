<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carvora - Log In</title>
    <style>
        /* CSS sengaja disamakan persis dengan Sign In agar transisinya mulus dan rapi */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: sans-serif;
        }

        .split-container {
            display: flex;
            min-height: 100vh;
        }

        .left-blue {
            width: 50%;
            background-color: #3b82f6;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 20px;
        }

        .right-form {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .form-wrapper {
            width: 100%;
            max-width: 320px;
        }

        .form-wrapper h2 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 25px;
            color: #1f2937;
            text-align: center;
        }

        .input-box {
            width: 100%;
            border: 1px solid #d1d5db;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
            outline: none;
        }

        .input-box:focus {
            border-color: #3b82f6;
        }

        .btn-submit {
            width: 100%;
            background-color: #3b82f6;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: #2563eb;
        }
    </style>
</head>

<body>

    <div class="split-container">
        <div class="left-blue">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Carvora"
                style="height: 90px; width: auto; object-fit: contain;">
            <h1
                style="margin-top: 15px; letter-spacing: 2px; text-transform: uppercase; font-size: 24px; font-weight: bold;">
                Carvora</h1>
        </div>
        <div class="right-form">
            <div class="form-wrapper">
                <h2>Log In</h2>

                @if ($errors->any())
                    <p style="color: red; font-size: 13px; margin-bottom: 15px; text-align: center;">
                        {{ $errors->first() }}</p>
                @endif

                @if (session('success'))
                    <p
                        style="color: #10b981; font-size: 13px; margin-bottom: 15px; text-align: center; font-weight: bold;">
                        {{ session('success') }}</p>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <input type="text" name="name" placeholder="Name" required class="input-box">
                    <input type="password" name="password" placeholder="Password" required class="input-box">

                    <div style="font-size: 12px; text-align: center; color: #6b7280; margin-bottom: 15px;">
                        Belum punya akun? <a href="{{ route('signin') }}"
                            style="color:#3b82f6; text-decoration:none; font-weight: bold;">Sign In</a>
                    </div>
                    <button type="submit" class="btn-submit">Log In</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>
