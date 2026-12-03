<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#174d3c">
    <title>Login | EduVerify Nepal</title>

    <style>
        :root {
            color-scheme: light;
            font-family: Arial, Helvetica, sans-serif;
            color: #20342b;
            background: #f7f8f6;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            --green: #1d5a45;
            --green-dark: #174b3a;
            --muted: #748078;
            --line: #e2e8e2;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .login-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(390px, .92fr) 1.08fr;
        }

        .brand-panel {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            padding: 38px clamp(32px, 5vw, 76px) 25px;
            color: #fff;
            background:
                radial-gradient(ellipse at 86% 20%, rgb(148 190 135 / 14%), transparent 34%),
                linear-gradient(145deg, #1d5b45, #143f34);
        }

        .brand-panel::before,
        .brand-panel::after {
            position: absolute;
            width: 310px;
            height: 310px;
            border: 1px solid rgb(225 242 222 / 10%);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .brand-panel::before {
            top: 28%;
            left: -205px;
        }

        .brand-panel::after {
            right: -200px;
            bottom: -180px;
            width: 400px;
            height: 400px;
        }

        .brand {
            position: relative;
            z-index: 1;
            display: inline-flex;
            width: fit-content;
            align-items: center;
            gap: 11px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            color: #c8e2bd;
        }

        .brand-mark svg {
            width: 100%;
            height: 100%;
        }

        .brand-name {
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .brand-name span {
            color: #c8e2bd;
        }

        .brand-content {
            position: relative;
            z-index: 1;
            width: min(100%, 520px);
            margin: auto;
            padding: 40px 0;
        }

        .brand-kicker {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 20px;
            color: #c7dfc7;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.6px;
        }

        .brand-kicker::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #abd09b;
            box-shadow: 0 0 0 4px rgb(195 225 180 / 12%);
            content: "";
        }

        .brand-content h1 {
            max-width: 450px;
            margin: 0;
            color: #fff;
            font-size: clamp(35px, 4vw, 51px);
            font-weight: 600;
            letter-spacing: -2px;
            line-height: 1.12;
        }

        .brand-content h1 span {
            color: #c8e2bd;
        }

        .brand-copy {
            max-width: 390px;
            margin: 17px 0 0;
            color: #d3e2d7;
            font-size: 14px;
            line-height: 1.8;
        }

        .illustration {
            width: min(100%, 460px);
            margin: 25px auto 0;
            filter: drop-shadow(0 20px 30px rgb(5 29 20 / 18%));
        }

        .illustration svg {
            display: block;
            width: 100%;
            height: auto;
        }

        .brand-footer {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 9px;
            color: #c1d5c7;
            font-size: 10px;
        }

        .brand-footer span {
            display: grid;
            width: 20px;
            height: 20px;
            place-items: center;
            border: 1px solid rgb(205 228 209 / 36%);
            border-radius: 50%;
            color: #d3e6cf;
            font-size: 11px;
        }

        .form-panel {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 45px clamp(28px, 6vw, 88px);
            background: #fbfcfa;
        }

        .login-form-wrap {
            width: min(100%, 430px);
        }

        .form-heading {
            margin-bottom: 27px;
        }

        .form-eyebrow {
            margin: 0 0 9px;
            color: #5b8069;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: 1.4px;
        }

        .form-heading h2 {
            margin: 0;
            color: #21362b;
            font-size: 31px;
            font-weight: 650;
            letter-spacing: -1px;
        }

        .form-heading p:last-child {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px 14px;
            border: 1px solid;
            border-radius: 8px;
            font-size: 12px;
            line-height: 1.55;
        }

        .alert-success {
            border-color: #c9e2cd;
            color: #28643a;
            background: #f0f8f0;
        }

        .alert-danger {
            border-color: #efd1d1;
            color: #953f3f;
            background: #fff6f5;
        }

        .alert p {
            margin: 0;
        }

        .section-label {
            margin: 0 0 9px;
            color: #394b40;
            font-size: 12px;
            font-weight: 700;
        }

        .role-options {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 22px;
        }

        .role-options input {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }

        .role-options label {
            min-height: 42px;
            display: grid;
            place-items: center;
            padding: 8px 5px;
            border: 1px solid #dfe6df;
            border-radius: 8px;
            color: #59685e;
            background: #fff;
            font-size: 11px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: border-color .18s ease, color .18s ease, background .18s ease;
        }

        .role-options label:hover {
            border-color: #a9c5ad;
            background: #f6faf5;
        }

        .role-options input:checked + label {
            border-color: #5d8a69;
            color: #25513a;
            background: #eef5ed;
            box-shadow: inset 0 0 0 1px #5d8a69;
        }

        .role-options input:focus-visible + label {
            outline: 3px solid rgb(76 129 88 / 25%);
            outline-offset: 2px;
        }

        .field {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            margin-bottom: 7px;
            color: #394b40;
            font-size: 12px;
            font-weight: 650;
        }

        .form-control {
            width: 100%;
            height: 46px;
            padding: 0 13px;
            border: 1px solid #dce4dc;
            border-radius: 8px;
            outline: none;
            color: #263a2f;
            background: #fff;
            font-size: 12px;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .form-control::placeholder {
            color: #a0aaa2;
        }

        .form-control:focus {
            border-color: #75a180;
            box-shadow: 0 0 0 3px rgb(84 139 96 / 13%);
        }

        .forgot {
            margin-top: -6px;
            text-align: right;
        }

        .forgot a,
        .bottom-links a {
            color: #39704e;
            font-size: 11px;
            font-weight: 650;
        }

        .forgot a:hover,
        .bottom-links a:hover {
            color: #1e5035;
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            min-height: 47px;
            margin-top: 21px;
            border: 1px solid var(--green);
            border-radius: 8px;
            color: #fff;
            background: var(--green);
            font-size: 13px;
            font-weight: 700;
            transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
        }

        .login-btn:hover {
            transform: translateY(-1px);
            border-color: var(--green-dark);
            background: var(--green-dark);
            box-shadow: 0 6px 15px rgb(29 90 69 / 17%);
        }

        .login-btn:focus-visible,
        a:focus-visible {
            outline: 3px solid #82ad8b;
            outline-offset: 3px;
        }

        .bottom-links {
            margin-top: 20px;
            color: #78837b;
            font-size: 11px;
            text-align: center;
        }

        .bottom-links p {
            margin: 0 0 13px;
        }

        .bottom-links .home-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #68786d;
            font-weight: 550;
        }

        @media (max-width: 900px) {
            .login-page {
                grid-template-columns: minmax(320px, .82fr) 1.18fr;
            }

            .brand-panel {
                padding-inline: 32px;
            }

            .brand-content h1 {
                font-size: 38px;
            }

            .form-panel {
                padding-inline: 38px;
            }
        }

        @media (max-width: 700px) {
            .login-page {
                grid-template-columns: 1fr;
            }

            .brand-panel {
                min-height: 0;
                padding: 24px 25px 20px;
            }

            .brand-mark {
                width: 35px;
                height: 35px;
            }

            .brand-name {
                font-size: 16px;
            }

            .brand-content {
                width: min(100%, 470px);
                display: grid;
                grid-template-columns: 1fr minmax(115px, 35%);
                align-items: center;
                gap: 8px;
                padding: 24px 0 18px;
            }

            .brand-kicker {
                grid-column: 1 / -1;
                margin-bottom: 0;
                font-size: 9px;
            }

            .brand-content h1 {
                font-size: clamp(27px, 7vw, 36px);
                letter-spacing: -1.3px;
            }

            .brand-copy {
                margin-top: 9px;
                font-size: 11px;
                line-height: 1.55;
            }

            .illustration {
                width: 100%;
                margin: 0;
            }

            .brand-footer {
                font-size: 9px;
            }

            .form-panel {
                min-height: 0;
                padding: 37px 25px 40px;
            }

            .login-form-wrap {
                width: min(100%, 460px);
            }

            .form-heading h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 420px) {
            .brand-panel {
                padding-inline: 20px;
            }

            .brand-content {
                grid-template-columns: 1fr 112px;
                gap: 6px;
            }

            .brand-content h1 {
                font-size: 27px;
            }

            .brand-copy {
                font-size: 10px;
            }

            .form-panel {
                padding: 31px 20px 35px;
            }

            .role-options {
                gap: 6px;
            }

            .role-options label {
                font-size: 10px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
    <main class="login-page">
        <section class="brand-panel" aria-label="About EduVerify Nepal">
            <a class="brand" href="{{ url('/') }}" aria-label="EduVerify Nepal home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M16 3.5 27 8v7.2c0 6.7-4.7 11.6-11 13.3C9.7 26.8 5 21.9 5 15.2V8l11-4.5Z" fill="currentColor" opacity=".14"/>
                        <path d="m10.5 16.2 3.6 3.5 7.5-7.7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16 3.5 27 8v7.2c0 6.7-4.7 11.6-11 13.3C9.7 26.8 5 21.9 5 15.2V8l11-4.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="brand-name">EduVerify <span>Nepal</span></span>
            </a>

            <div class="brand-content">
                <span class="brand-kicker">ACADEMIC CREDENTIALS, VERIFIED</span>
                <div>
                    <h1>Your hard work.<br><span>Clearly verified.</span></h1>
                    <p class="brand-copy">A trusted place to issue and verify academic certificates across Nepal.</p>
                </div>
                <div class="illustration" role="img" aria-label="Illustration of a verified academic certificate">
                    <svg viewBox="0 0 480 340" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <ellipse cx="243" cy="292" rx="185" ry="19" fill="#0C3329" fill-opacity=".26"/>
                        <circle cx="241" cy="167" r="143" fill="#BBD5AE" fill-opacity=".08"/>
                        <circle cx="241" cy="167" r="119" stroke="#D7E9D1" stroke-opacity=".22" stroke-dasharray="3 8"/>
                        <path d="m91 76 8.5 5.2 9.5-1.6-1.6 9.5 5.2 8.5-9 3.3-4.1 8.7-7.1-6.5-9.6.1 3.2-9-4.8-8.3 9.2-2.7L91 76Z" fill="#D6E7C8" fill-opacity=".8"/>
                        <path d="m376 212 6 3.7 6.7-1.1-1.1 6.7 3.7 6-6.4 2.3-2.9 6.2-5-4.6-6.8.1 2.3-6.4-3.4-5.9 6.5-1.9 2.4-5.1Z" fill="#D6E7C8" fill-opacity=".7"/>
                        <g transform="rotate(-7 237 165)">
                            <rect x="145" y="46" width="181" height="239" rx="12" fill="#FDFEFB"/>
                            <rect x="157" y="58" width="157" height="215" rx="7" stroke="#DCE8DC" stroke-width="1.5"/>
                            <circle cx="236" cy="102" r="23" fill="#EDF5E9"/>
                            <path d="M236 82 251 88v10c0 9.1-6.4 15.7-15 18-8.6-2.3-15-8.9-15-18V88l15-6Z" fill="#D7E9D1"/>
                            <path d="m229 98 5 5 10-11" stroke="#397650" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M185 140h102" stroke="#92B496" stroke-width="3" stroke-linecap="round"/>
                            <path d="M177 158h118" stroke="#E4EBE3" stroke-width="6" stroke-linecap="round"/>
                            <path d="M188 174h96" stroke="#E4EBE3" stroke-width="6" stroke-linecap="round"/>
                            <path d="M199 190h74" stroke="#E4EBE3" stroke-width="6" stroke-linecap="round"/>
                            <path d="M201 229c7-8 12-10 17-8 4 2 6 7 11 7 6 0 9-10 15-10 4 0 7 4 12 4" stroke="#6F9B76" stroke-width="2" stroke-linecap="round"/>
                            <path d="M178 244h60" stroke="#D7E3D7" stroke-width="1.5"/>
                            <circle cx="282" cy="240" r="15" fill="#F2F7EF" stroke="#B6D1B4" stroke-width="1.5"/>
                            <path d="m276 240 4 4 8-8" stroke="#4F855E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <g filter="url(#shadow)">
                            <rect x="300" y="91" width="112" height="45" rx="10" fill="#fff"/>
                            <circle cx="321" cy="113.5" r="11" fill="#E8F4E8"/>
                            <path d="m316.5 113.5 3 3 6-6" stroke="#448056" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M340 109h54" stroke="#355B43" stroke-width="3" stroke-linecap="round"/>
                            <path d="M340 118h38" stroke="#A8B5AA" stroke-width="2" stroke-linecap="round"/>
                        </g>
                        <defs>
                            <filter id="shadow" x="286" y="81" width="140" height="73" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feGaussianBlur in="BackgroundImageFix" stdDeviation="5"/>
                                <feComposite in2="SourceAlpha" operator="in" result="effect1_backgroundBlur"/>
                                <feColorMatrix in="SourceAlpha" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                                <feOffset dy="4"/>
                                <feGaussianBlur stdDeviation="4"/>
                                <feComposite in2="hardAlpha" operator="out"/>
                                <feColorMatrix values="0 0 0 0 0.02 0 0 0 0 0.12 0 0 0 0 0.08 0 0 0 0.15 0"/>
                                <feBlend in2="effect1_backgroundBlur" result="effect2_dropShadow"/>
                                <feBlend in="SourceGraphic" in2="effect2_dropShadow" result="shape"/>
                            </filter>
                        </defs>
                    </svg>
                </div>
            </div>

            <div class="brand-footer"><span aria-hidden="true">✓</span> Confidence in every achievement</div>
        </section>

        <section class="form-panel" aria-labelledby="login-title">
            <div class="login-form-wrap">
                <div class="form-heading">
                    <p class="form-eyebrow">WELCOME BACK</p>
                    <h2 id="login-title">Sign in to your account</h2>
                    <p>Choose your account type and enter your details to continue.</p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ url('/login') }}" method="POST">
                    @csrf

                    <p class="section-label">Select your role</p>
                    <div class="role-options">
                        <div>
                            <input type="radio" name="role" id="institute" value="INSTITUTE_STAFF" @checked(old('role') === 'INSTITUTE_STAFF') required>
                            <label for="institute">Institute</label>
                        </div>
                        <div>
                            <input type="radio" name="role" id="student" value="STUDENT" @checked(old('role', 'STUDENT') === 'STUDENT')>
                            <label for="student">Student</label>
                        </div>
                    </div>

                    <div class="field">
                        <label class="form-label" for="email">Email address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter your registered email"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            required
                        >
                    </div>

                    <div class="field">
                        <label class="form-label" for="password">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <div class="forgot">
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    </div>

                    <button type="submit" class="login-btn">Login</button>
                </form>

                <div class="bottom-links">
                    <p>Don't have an account? <a href="{{ url('/register') }}">Register</a></p>
                    <a class="home-link" href="{{ url('/') }}"><span aria-hidden="true">←</span> Back to home page</a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
