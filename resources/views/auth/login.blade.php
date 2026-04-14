<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TiPeed · Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-wrap">
    <section class="auth-hero">
        <div class="auth-overlay"></div>
        <div class="auth-copy">
            <div class="small" style="color:rgba(255,255,255,.7);letter-spacing:.12em;text-transform:uppercase">TiPeed</div>
            <h1 style="font-size:44px;line-height:1.1;margin:12px 0 0;">Connect students, faculty, communities, and support in one place.</h1>
        </div>
    </section>
    <section class="auth-panel">
        <div class="auth-card card" style="padding:28px;">
            <h2 style="margin:0 0 8px;">Sign in</h2>
            <p class="small" style="margin:0 0 20px;">Use your email and password.</p>
            @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="flash flash-error">{{ $errors->first() }}</div>@endif
            <form method="POST" action="{{ route('login.store') }}" class="stack">
                @csrf
                <input class="input" type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                <input class="input" type="password" name="password" placeholder="Password" required>
                <button class="btn btn-primary" type="submit">Login</button>
            </form>
            <hr class="sep">
            <div class="small">No account yet? <a href="{{ route('register') }}"><strong>Create one</strong></a></div>
        </div>
    </section>
</div>
</body>
</html>
