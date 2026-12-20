<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Forgot Password — Tout Phirum</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>

<body>
    <div class="login-wrap">
        <div class="login-card">
            <div class="brand-badge">
                <img src="{{ asset('image/logo.png') }}" alt="T.P Depot" class="brand-logo-img">
                <span>T.P Depot</span>
            </div>
            <h1>Forgot Password</h1>
            <p class="subtitle">Admin account only — enter your email to receive a reset link.</p>

            @if (session('status'))
                <div class="alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <label for="email">ADMIN EMAIL</label>
                <div class="field">
                    <span class="ic ic-user">&#128100;</span>
                    <input type="email" id="email" name="email" placeholder="admin@example.com"
                        value="{{ old('email') }}" required autofocus>
                </div>

                <button type="submit" class="btn">SEND RESET LINK</button>
            </form>

            <a href="{{ route('login') }}" class="back-to-login">← Back to Login</a>
        </div>
    </div>
</body>

</html>
