<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TiPeed · Register</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-wrap">
    <section class="auth-hero">
        <div class="auth-overlay"></div>
        <div class="auth-copy">
            <div class="small" style="color:rgba(255,255,255,.7);letter-spacing:.12em;text-transform:uppercase">TiPeed</div>
            <h1 style="font-size:44px;line-height:1.1;margin:12px 0 0;">Create your account and join the campus feed.</h1>
        </div>
    </section>
    <section class="auth-panel">
        <div class="auth-card card" style="padding:28px;">
            <h2 style="margin:0 0 8px;">Register</h2>
            <form method="POST" action="{{ route('register.store') }}" class="stack">
                @csrf
                <div class="grid grid-2">
                    <input class="input" type="text" name="first_name" placeholder="First name" value="{{ old('first_name') }}" required>
                    <input class="input" type="text" name="last_name" placeholder="Last name" value="{{ old('last_name') }}" required>
                </div>
                <div class="grid grid-2">
                    <input class="input" type="text" name="student_id" placeholder="Student ID" value="{{ old('student_id') }}">
                    <input class="input" type="number" name="year_level" placeholder="Year level" value="{{ old('year_level') }}">
                </div>
                <input class="input" type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                <input class="input" type="password" name="password" placeholder="Password" required>
                <input class="input" type="password" name="password_confirmation" placeholder="Confirm password" required>
                <button class="btn btn-primary" type="submit">Create account</button>
            </form>
            <hr class="sep">
            <div class="small"><a href="{{ route('login') }}">Back to login</a></div>
        </div>
    </section>
</div>
</body>
</html>
