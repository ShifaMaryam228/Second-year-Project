<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#174d3c">
    <title>Register | EduVerify Nepal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select {
            font: inherit;
        }

        .register-page {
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
            padding: 38px clamp(28px, 6vw, 88px);
            background: #fbfcfa;
        }

        .register-form-wrap {
            width: min(100%, 450px);
        }

        .form-heading {
            margin-bottom: 22px;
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
            font-size: 30px;
            font-weight: 650;
            letter-spacing: -1px;
        }

        .form-heading p:last-child {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .register-form-wrap .alert-danger {
            margin-bottom: 16px;
            padding: 11px 14px;
            border-color: #efd1d1;
            border-radius: 8px;
            color: #953f3f;
            background: #fff6f5;
            font-size: 12px;
            line-height: 1.55;
        }

        .register-form-wrap .alert-danger p {
            margin: 0;
        }

        .register-form-wrap .mb-3 {
            margin-bottom: 14px !important;
        }

        .form-label {
            display: block;
            margin-bottom: 6px;
            color: #394b40;
            font-size: 12px;
            font-weight: 650;
        }

        .form-control,
        .form-select {
            width: 100%;
            min-height: 43px;
            padding: 9px 12px;
            border: 1px solid #dce4dc;
            border-radius: 8px;
            color: #263a2f;
            background-color: #fff;
            font-size: 12px;
            box-shadow: none;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .form-control::placeholder {
            color: #a0aaa2;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #75a180;
            box-shadow: 0 0 0 3px rgb(84 139 96 / 13%);
        }

        .register-btn {
            width: 100%;
            min-height: 46px;
            border: 1px solid var(--green);
            border-radius: 8px;
            color: #fff;
            background: var(--green);
            font-size: 13px;
            font-weight: 700;
            transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
        }

        .register-btn:hover {
            transform: translateY(-1px);
            border-color: var(--green-dark);
            color: #fff;
            background: var(--green-dark);
            box-shadow: 0 6px 15px rgb(29 90 69 / 17%);
        }

        .register-btn:focus-visible,
        a:focus-visible {
            outline: 3px solid #82ad8b;
            outline-offset: 3px;
        }

        .bottom-links {
            margin-top: 18px;
            color: #78837b;
            font-size: 11px;
            text-align: center;
        }

        .bottom-links p {
            margin: 0 0 12px;
        }

        .bottom-links a {
            color: #39704e;
            font-size: 11px;
            font-weight: 650;
        }

        .bottom-links a:hover {
            color: #1e5035;
            text-decoration: underline;
        }

        .bottom-links .home-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #68786d;
            font-weight: 550;
        }

        .institute-fields {
            display: none;
        }

        @media (max-width: 900px) {
            .register-page {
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
            .register-page {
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
                padding: 34px 25px 40px;
            }

            .register-form-wrap {
                width: min(100%, 460px);
            }

            .form-heading h2 {
                font-size: 27px;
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
                padding-inline: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
    <main class="register-page">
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
                    <svg viewBox="0 0 480 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <ellipse cx="243" cy="266" rx="176" ry="17" fill="#0C3329" fill-opacity=".26"/>
                        <circle cx="241" cy="155" r="132" fill="#BBD5AE" fill-opacity=".08"/>
                        <circle cx="241" cy="155" r="111" stroke="#D7E9D1" stroke-opacity=".22" stroke-dasharray="3 8"/>
                        <g transform="rotate(-7 237 155)">
                            <rect x="152" y="34" width="170" height="225" rx="12" fill="#FDFEFB"/>
                            <rect x="164" y="46" width="146" height="201" rx="7" stroke="#DCE8DC" stroke-width="1.5"/>
                            <circle cx="237" cy="88" r="21" fill="#EDF5E9"/>
                            <path d="M237 70 251 75v9c0 8.5-6 14.7-14 17-8-2.1-14-8.5-14-17v-9l14-5Z" fill="#D7E9D1"/>
                            <path d="m230 86 5 5 9-10" stroke="#397650" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M187 124h100" stroke="#92B496" stroke-width="3" stroke-linecap="round"/>
                            <path d="M181 143h111M190 160h93M199 177h75" stroke="#E4EBE3" stroke-width="6" stroke-linecap="round"/>
                            <path d="M198 213c7-8 12-10 17-8 4 2 6 7 11 7 6 0 9-10 15-10 4 0 7 4 12 4" stroke="#6F9B76" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="278" cy="216" r="13" fill="#F2F7EF" stroke="#B6D1B4" stroke-width="1.5"/>
                            <path d="m273 216 4 4 7-8" stroke="#4F855E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <rect x="304" y="87" width="102" height="42" rx="10" fill="#fff"/>
                        <circle cx="324" cy="108" r="10" fill="#E8F4E8"/>
                        <path d="m320 108 3 3 6-6" stroke="#448056" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M341 104h47M341 113h34" stroke="#77907B" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>

            <div class="brand-footer"><span aria-hidden="true">✓</span> Confidence in every achievement</div>
        </section>

        <section class="form-panel" aria-labelledby="register-title">
            <div class="register-form-wrap">
                <div class="form-heading">
                    <p class="form-eyebrow">GET STARTED</p>
                    <h2 id="register-title">Create your account</h2>
                    <p>Register to access EduVerify Nepal.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ url('/register') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Select Account Type</label>

                        <select name="account_type" id="account_type"
                                class="form-select" required>

                            <option value="STUDENT">Student (Available)</option>
                            <option value="INSTITUTE">Institute (Approval required)</option>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>

                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>

                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" required>
                    </div>

                    <div class="institute-fields" id="instituteFields">

                        <div class="mb-3">
                            <label class="form-label">Institute Name</label>

                            <input type="text" name="institute_name"
                                   class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Institute Address</label>

                            <input type="text" name="address"
                                   class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contact Number</label>

                            <input type="text" name="phone"
                                   class="form-control">
                        </div>

                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>

                        <input type="password" name="password"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>

                        <input type="password" name="password_confirmation"
                               class="form-control" required>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="register-btn">
                            Create Account
                        </button>
                    </div>

                </form>

                <div class="bottom-links">
                    <p>
                        Already have an account?
                        <a href="{{ url('/login') }}">Login</a>
                    </p>

                    <a class="home-link" href="{{ url('/') }}"><span aria-hidden="true">←</span> Back to home page</a>
                </div>
            </div>
        </section>
    </main>

    <script>
        const accountType = document.getElementById('account_type');
        const instituteFields = document.getElementById('instituteFields');

        function toggleInstituteFields() {
            const isInstitute = accountType.value === 'INSTITUTE';

            instituteFields.style.display = isInstitute ? 'block' : 'none';

            instituteFields.querySelectorAll('input').forEach(input => {
                input.required = isInstitute && input.name !== 'phone';
            });
        }

        accountType.addEventListener('change', toggleInstituteFields);

        toggleInstituteFields();
    </script>
</body>
</html>
