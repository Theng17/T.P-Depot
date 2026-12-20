<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>កំណត់លេខសម្ងាត់ឡើងវិញ — Tout Phirum</title>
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
            <h1>កំណត់លេខសម្ងាត់ឡើងវិញ</h1>
            <p class="subtitle">បញ្ចូលលេខសម្ងាត់ថ្មីរបស់អ្នកខាងក្រោម។</p>

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <label for="email">អ៊ីមែល</label>
                <div class="field">
                    <span class="ic ic-user">&#128100;</span>
                    <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required autofocus>
                </div>

                <label for="password">លេខសម្ងាត់ថ្មី</label>
                <div class="field">
                    <span class="ic ic-lock">&#128274;</span>
                    <input type="password" id="password" name="password" required autocomplete="new-password">
                </div>

                <label for="password_confirmation">បញ្ជាក់លេខសម្ងាត់ថ្មី</label>
                <div class="field">
                    <span class="ic ic-lock">&#128274;</span>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        autocomplete="new-password">
                </div>

                <button type="submit" class="btn">កំណត់លេខសម្ងាត់ឡើងវិញ</button>
            </form>

            <a href="{{ route('login') }}" class="back-to-login">← ត្រឡប់ទៅចូលប្រព័ន្ធ</a>
        </div>
    </div>
</body>

</html>
