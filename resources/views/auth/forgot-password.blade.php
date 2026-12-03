<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#174d3c">
    <title>Forgot password | EduVerify Nepal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { font-family: Arial, Helvetica, sans-serif; color: #20342b; background: #f7f8f6; }
        * { box-sizing: border-box; }
        body { min-width: 320px; min-height: 100vh; display: grid; place-items: center; margin: 0; padding: 24px; font-family: Arial, Helvetica, sans-serif; }
        a { color: #39704e; text-decoration: none; }
        a:hover { color: #1e5035; text-decoration: underline; }
        .reset-card { width: min(100%, 460px); padding: clamp(25px, 6vw, 42px); border: 1px solid #e2e8e2; border-radius: 14px; background: #fbfcfa; box-shadow: 0 18px 50px rgb(34 65 49 / 8%); }
        .reset-brand { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 31px; color: #20342b; font-size: 16px; font-weight: 700; }
        .reset-brand-mark { width: 36px; height: 36px; display: grid; place-items: center; border-radius: 11px; color: #c8e2bd; background: #1d5a45; font-size: 20px; }
        .reset-brand span:last-child span { color: #1d5a45; }
        .reset-eyebrow { margin: 0 0 8px; color: #5b8069; font-size: 10px; font-weight: 750; letter-spacing: 1.4px; }
        h1 { margin: 0; color: #21362b; font-size: 28px; font-weight: 650; letter-spacing: -.8px; }
        .reset-intro { margin: 9px 0 22px; color: #748078; font-size: 13px; line-height: 1.65; }
        .form-label { color: #394b40; font-size: 12px; font-weight: 650; }
        .form-control { min-height: 44px; border-color: #dce4dc; border-radius: 8px; font-size: 13px; }
        .form-control:focus { border-color: #75a180; box-shadow: 0 0 0 3px rgb(84 139 96 / 13%); }
        .reset-submit { width: 100%; min-height: 46px; margin-top: 7px; border: 1px solid #1d5a45; border-radius: 8px; color: #fff; background: #1d5a45; font-size: 13px; font-weight: 700; }
        .reset-submit:hover { border-color: #174b3a; background: #174b3a; }
        .reset-links { display: flex; justify-content: space-between; gap: 12px; margin-top: 22px; color: #68786d; font-size: 11px; }
        .reset-notice { margin-top: 17px; padding: 11px 12px; border: 1px solid #e5e9d8; border-radius: 8px; color: #6a694e; background: #fbfaf1; font-size: 10px; line-height: 1.55; }
        .alert { border-radius: 8px; font-size: 12px; line-height: 1.55; }
    </style>
</head>
<body>
<main class="reset-card">
    <a class="reset-brand" href="{{ url('/') }}" aria-label="EduVerify Nepal home">
        <span class="reset-brand-mark" aria-hidden="true">✓</span>
        <span>EduVerify <span>Nepal</span></span>
    </a>
    <p class="reset-eyebrow">ACCOUNT RECOVERY</p>
    <h1>Forgot your password?</h1>
    <p class="reset-intro">Enter the email address linked to your account. If an account exists, we’ll send instructions to reset its password.</p>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required autofocus>
        </div>
        <button class="reset-submit" type="submit">Send password reset link</button>
    </form>

    @if (config('mail.default') === 'log')
        <p class="reset-notice" role="note">Email is currently configured for local logging, not delivery. During development, find the reset link in <code>storage/logs/laravel.log</code>. To email users, configure SMTP settings in your server environment.</p>
    @endif

    <div class="reset-links">
        <a href="{{ route('login') }}">← Back to sign in</a>
        <a href="{{ route('admin.login') }}">Administrator sign in</a>
    </div>
</main>
</body>
</html>
