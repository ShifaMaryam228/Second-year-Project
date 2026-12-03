<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#174d3c">
    <title>Administrator sign in | EduVerify Nepal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { font-family: Arial, Helvetica, sans-serif; color: #20342b; background: #f7f8f6; }
        * { box-sizing: border-box; }
        body { min-width: 0; min-height: 100vh; margin: 0; font-family: Arial, Helvetica, sans-serif; }
        a { color: inherit; text-decoration: none; }
        .admin-login { min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr; }
        .admin-login-brand { position: relative; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; padding: 38px clamp(32px, 6vw, 86px); color: #fff; background: radial-gradient(ellipse at 86% 20%, rgb(148 190 135 / 14%), transparent 34%), linear-gradient(145deg, #1d5b45, #143f34); }
        .admin-login-brand::after { position: absolute; right: -120px; bottom: -180px; width: 430px; height: 430px; border: 1px solid rgb(225 242 222 / 13%); border-radius: 50%; content: ""; }
        .admin-brand { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 11px; font-size: 18px; font-weight: 700; }
        .admin-brand-mark { display: grid; width: 42px; height: 42px; place-items: center; border: 1px solid rgb(205 228 209 / 45%); border-radius: 14px; color: #c8e2bd; font-size: 24px; }
        .admin-brand b { color: #c8e2bd; }
        .admin-brand-copy { position: relative; z-index: 1; width: min(100%, 500px); margin: auto; padding: 65px 0; }
        .admin-brand-copy small { color: #c7dfc7; font-size: 10px; font-weight: 700; letter-spacing: 1.6px; }
        .admin-brand-copy h1 { margin: 18px 0 15px; color: #fff; font-size: clamp(36px, 4vw, 54px); font-weight: 600; letter-spacing: -2px; line-height: 1.1; }
        .admin-brand-copy h1 span { color: #c8e2bd; }
        .admin-brand-copy p { max-width: 400px; margin: 0; color: #d3e2d7; font-size: 14px; line-height: 1.8; }
        .admin-brand-footer { position: relative; z-index: 1; color: #c1d5c7; font-size: 11px; }
        .admin-login-form-panel { display: grid; place-items: center; padding: 35px; background: #fbfcfa; }
        .admin-login-form { width: min(100%, 410px); }
        .admin-login-form h2 { margin: 8px 0; color: #21362b; font-size: 30px; letter-spacing: -1px; }
        .admin-login-form > p { margin: 0 0 25px; color: #748078; font-size: 13px; line-height: 1.6; }
        .admin-login-kicker { color: #5b8069; font-size: 10px; font-weight: 750; letter-spacing: 1.4px; }
        .admin-login-form .form-label { color: #394b40; font-size: 12px; font-weight: 650; }
        .admin-login-form .form-control { min-height: 45px; border-color: #dce4dc; border-radius: 8px; font-size: 13px; }
        .admin-login-form .form-control:focus { border-color: #75a180; box-shadow: 0 0 0 3px rgb(84 139 96 / 13%); }
        .admin-submit { width: 100%; min-height: 46px; margin-top: 9px; border: 0; border-radius: 8px; color: white; background: #1d5a45; font-size: 13px; font-weight: 700; }
        .admin-submit:hover { background: #174b3a; }
        .admin-public-link { display: block; margin-top: 21px; color: #68786d; font-size: 12px; text-align: center; }
        .admin-public-link:hover { color: #1d5a45; text-decoration: underline; }
        .admin-forgot-link { display: block; margin-top: 14px; color: #39704e; font-size: 11px; text-align: right; }
        .admin-forgot-link:hover { color: #1e5035; text-decoration: underline; }
        @media (max-width: 720px) { .admin-login { grid-template-columns: 1fr; } .admin-login-brand { min-height: 280px; padding: 24px; } .admin-brand-copy { padding: 35px 0 24px; } .admin-brand-copy h1 { max-width: 460px; font-size: 36px; } .admin-brand-copy p { font-size: 12px; } .admin-brand-footer { font-size: 10px; } .admin-login-form-panel { padding: 38px 24px; } }
    </style>
</head>
<body>
<main class="admin-login">
    <section class="admin-login-brand" aria-label="Administrator access">
        <a class="admin-brand" href="{{ url('/') }}"><span class="admin-brand-mark" aria-hidden="true">✓</span><span>EduVerify <b>Nepal</b></span></a>
        <div class="admin-brand-copy">
            <small>RESTRICTED ADMINISTRATOR ACCESS</small>
            <h1>Protecting trust in <span>every credential.</span></h1>
            <p>This secure sign-in is reserved for authorized EduVerify Nepal system administrators.</p>
        </div>
        <div class="admin-brand-footer">Authorized access only · Activity is recorded</div>
    </section>
    <section class="admin-login-form-panel">
        <div class="admin-login-form">
            <span class="admin-login-kicker">SYSTEM ADMINISTRATOR</span>
            <h2>Sign in securely</h2>
            <p>Use your administrator account to manage institutes, users, and verification activity.</p>
            @if ($errors->any())
                <div class="alert alert-danger py-2 small" role="alert">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Administrator email</label>
                    <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <button class="admin-submit" type="submit">Sign in to administrator workspace</button>
            </form>
            <a class="admin-forgot-link" href="{{ route('password.request') }}">Forgot password?</a>
            <a class="admin-public-link" href="{{ route('login') }}">Return to public sign in</a>
        </div>
    </section>
</main>
</body>
</html>
