<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ចូលប្រើប្រព័ន្ធ — Tout Phirum</title>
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
            <h1>ចូលប្រើប្រព័ន្ធ</h1>
            <p class="subtitle">បញ្ចូលព័ត៌មានគណនីរបស់អ្នកដើម្បីចូលផ្ទាំងគ្រប់គ្រង។</p>

            @if (session('status'))
                <div class="alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <label for="email">អ៊ីមែល / ឈ្មោះអ្នកប្រើ</label>
                <div class="field">
                    <span class="ic ic-user">&#128100;</span>
                    <input type="email" id="email" name="email" placeholder="account@depot.com"
                        value="{{ old('email') }}" required autofocus autocomplete="email">
                </div>

                <div class="lbl-row">
                    <label for="password">លេខសម្ងាត់</label>
                    @if (Route::has('password.request'))
                        <a class="forgot" href="{{ route('password.request') }}">ភ្លេច?</a>
                    @endif
                </div>
                <div class="field">
                    <span class="ic ic-lock">&#128274;</span>
                    <input type="password" id="password" name="password" placeholder="@#$%&*!" required
                        autocomplete="current-password">
                    <span class="ic eye" id="togglePassword" role="button" tabindex="0">&#128065;</span>
                </div>

                <label class="remember">
                    <input type="checkbox" name="remember" id="remember">
                    <span>ចងចាំឧបករណ៍នេះ</span>
                </label>

                <button type="submit" class="btn" id="submitBtn">ចូលទៅផ្ទាំងគ្រប់គ្រង</button>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/login.js') }}"></script>
</body>

</html>