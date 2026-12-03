<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f8f5">
    <meta name="description" content="Verify academic certificates issued by trusted institutions across Nepal with EduVerify Nepal.">
    <title>EduVerify Nepal | Verify academic certificates</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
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

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Open navigation">
                <span></span><span></span><span></span>
            </button>

            <nav class="primary-nav" id="primary-nav" aria-label="Main navigation">
                <a class="nav-link" href="{{ url('/') }}">Home</a>
                <a class="nav-link" href="#about">About</a>
                <a class="nav-link" href="#contact">Contact</a>
                @auth
                    @php
                        $dashboardRoute = match (auth()->user()->role) {
                            'SYSTEM_ADMIN' => 'admin.dashboard',
                            'INSTITUTE_STAFF' => 'institute.dashboard',
                            default => 'student.dashboard',
                        };
                    @endphp
                    <a class="nav-login" href="{{ route($dashboardRoute) }}">Dashboard <span aria-hidden="true">↗</span></a>
                @else
                    <a class="nav-login" href="{{ route('login') }}">Login <span aria-hidden="true">↗</span></a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <section class="hero section-wrap" id="home">
            <div class="hero-content">
                <div class="eyebrow"><span class="eyebrow-dot"></span> TRUSTED ACADEMIC VERIFICATION</div>
                <h1><span class="headline-line">Good work deserves</span><br><span>to be verified.</span></h1>
                <p class="hero-copy">A simple, secure way to verify academic certificates issued by trusted institutions across Nepal.</p>
                <a class="text-link" href="#verify">Verify a certificate <span aria-hidden="true">↓</span></a>
            </div>

            <div class="hero-art" aria-hidden="true">
                <div class="art-orbit orbit-one"></div>
                <div class="art-orbit orbit-two"></div>
                <div class="art-spark spark-one">✳</div>
                <div class="art-spark spark-two">✦</div>
                <div class="certificate-illustration">
                    <div class="certificate-seal"><span>✓</span></div>
                    <div class="certificate-label">CERTIFICATE OF ACHIEVEMENT</div>
                    <div class="certificate-rule"></div>
                    <div class="certificate-line line-long"></div>
                    <div class="certificate-line line-short"></div>
                    <div class="certificate-signature"></div>
                    <div class="certificate-bottom"><span>EDUVERIFY NEPAL</span><span class="certificate-stamp">✓</span></div>
                </div>
                <div class="verified-float"><span class="float-check">✓</span><span><b>Verified</b><small>Authentic certificate</small></span></div>
                <div class="secure-float"><span aria-hidden="true">⌁</span> Secure &amp; trusted</div>
            </div>
        </section>

        <section class="verify-section" id="verify">
            <div class="container">
                <div class="verify-card">
                    <div class="verify-intro">
                        <span class="section-kicker">QUICK CHECK</span>
                        <h2>Verify a certificate</h2>
                        <p>Scan the QR code or enter the certificate ID to check its authenticity.</p>
                    </div>

                    <button class="scan-button" id="scan-qr" type="button">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M7 3.5H4.5a1 1 0 0 0-1 1V7m9-3.5H15.5a1 1 0 0 1 1 1V7m0 6v2.5a1 1 0 0 1-1 1H13m-6 0H4.5a1 1 0 0 1-1-1V13m3-3h7m-3.5-3.5V13" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Scan a QR code
                    </button>

                    <div class="scan-panel" id="scan-panel" hidden>
                        <video id="qr-video" playsinline muted aria-label="Camera view for scanning a certificate QR code"></video>
                        <p class="scan-message" id="scan-message" role="status">Point your camera at the certificate QR code.</p>
                        <button class="scan-close" id="stop-scan" type="button">Close scanner</button>
                    </div>

                    <div class="verify-divider"><span>OR</span></div>

                    <form class="verify-form" action="{{ url('/verify') }}" method="POST">
                        @csrf
                        <label class="sr-only" for="certificate-code">Certificate ID</label>
                        <div class="input-wrap">
                            <span class="input-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M7 3.75h7.2L19 8.6v11.65H7a2 2 0 0 1-2-2v-12.5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M14 4v5h5M8.5 13h7M8.5 16.5h7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                            </span>
                            <input id="certificate-code" name="certificate_code" type="text" value="{{ old('certificate_code', $code ?? '') }}" placeholder="Enter certificate ID" autocomplete="off" maxlength="255" required>
                        </div>
                        <input type="hidden" name="verification_method" id="verification-method" value="MANUAL_ID">
                        <button class="button button-primary verify-button" type="submit">
                            Verify certificate
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </form>

                    @if ($errors->has('certificate_code') || $errors->has('verification_method'))
                        <p class="form-error" role="alert">{{ $errors->first('certificate_code') ?: $errors->first('verification_method') }}</p>
                    @endif

                    @isset($result)
                        <div class="result-card result-{{ strtolower($result) }}" role="status" aria-live="polite">
                            <div class="result-icon" aria-hidden="true">{{ $result === 'VALID' ? '✓' : ($result === 'REVOKED' ? '!' : '?') }}</div>
                            <div class="result-copy">
                                <strong>{{ $result === 'VALID' ? 'Certificate verified' : ($result === 'REVOKED' ? 'Certificate revoked' : 'Certificate not found') }}</strong>
                                @if ($result === 'VALID' && $certificate)
                                    <span>{{ $certificate->certificate_title }}{{ $certificate->institute ? ' · '.$certificate->institute->institute_name : '' }}</span>
                                    <small>Certificate ID: {{ $certificate->certificate_code }}</small>
                                @elseif ($result === 'REVOKED' && $certificate)
                                    <span>This certificate is no longer valid. Contact the issuing institution for more information.</span>
                                @else
                                    <span>We couldn’t find a certificate with that ID. Check it and try again.</span>
                                @endif
                            </div>
                        </div>
                    @endisset

                    <p class="verify-note"><span aria-hidden="true">▣</span> Your search is private and checked against official records.</p>
                </div>
            </div>
        </section>

        <section class="how-section section-wrap" id="how-it-works">
            <div class="section-heading">
                <span class="section-kicker">A CLEAR PATH TO CONFIDENCE</span>
                <h2>How it works</h2>
                <p>Get the information you need in three simple steps.</p>
            </div>
            <div class="steps-grid container">
                <article class="step-card">
                    <span class="step-number">01</span>
                    <div class="step-icon step-icon-green" aria-hidden="true">
                        <svg viewBox="0 0 28 28" fill="none"><path d="M9 4.5H5.5a1 1 0 0 0-1 1V9m14-4.5h3.5a1 1 0 0 1 1 1V9m0 10v3.5a1 1 0 0 1-1 1H19m-10 0H5.5a1 1 0 0 1-1-1V19m4-5h11m-5.5-5.5V19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <h3>Scan or enter</h3>
                    <p>Scan the QR code or type the certificate ID printed on the document.</p>
                </article>
                <article class="step-card">
                    <span class="step-number">02</span>
                    <div class="step-icon step-icon-blue" aria-hidden="true">
                        <svg viewBox="0 0 28 28" fill="none"><circle cx="12" cy="12" r="7" stroke="currentColor" stroke-width="1.8"/><path d="m17 17 5 5m-10-10 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <h3>We check the record</h3>
                    <p>We compare it with the secure records provided by the issuing institution.</p>
                </article>
                <article class="step-card">
                    <span class="step-number">03</span>
                    <div class="step-icon step-icon-gold" aria-hidden="true">
                        <svg viewBox="0 0 28 28" fill="none"><path d="m14 3 3 2 3.6.3.8 3.5 2 3.2-2 3.2-.8 3.5L17 19l-3 2-3-2-3.6-.3-.8-3.5-2-3.2 2-3.2.8-3.5L11 5l3-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m10 12.5 2.5 2.5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <h3>See the result</h3>
                    <p>Know whether a certificate is valid, revoked, or not found—right away.</p>
                </article>
            </div>
        </section>

        <section class="about-section" id="about">
            <div class="container about-inner">
                <div class="about-heading">
                    <span class="section-kicker">WHY EDUVERIFY NEPAL?</span>
                    <h2>Confidence in every<br>achievement.</h2>
                    <p>Education opens doors. Verifying credentials should be just as straightforward.</p>
                </div>
                <div class="benefit-list">
                    <article class="benefit">
                        <span class="benefit-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 20 6.5v5.3c0 4.9-3.4 8.5-8 9.7-4.6-1.2-8-4.8-8-9.7V6.5L12 3Z" stroke="currentColor" stroke-width="1.6"/><path d="m8.5 12 2.3 2.2 4.8-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <div><h3>Trusted records</h3><p>Verification is based on information submitted by registered institutions.</p></div>
                    </article>
                    <article class="benefit">
                        <span class="benefit-icon benefit-icon-blue" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.6"/><path d="M12 7v5l3.2 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <div><h3>Fast and simple</h3><p>Check a certificate in moments, from wherever you are.</p></div>
                    </article>
                    <article class="benefit">
                        <span class="benefit-icon benefit-icon-gold" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><rect x="4" y="10" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 4v3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </span>
                        <div><h3>Made for peace of mind</h3><p>Clear results help students, employers, and institutions move forward with confidence.</p></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="contact-section" id="contact">
            <div class="container contact-inner">
                <div>
                    <span class="section-kicker">HERE TO HELP</span>
                    <h2>Need help verifying?</h2>
                    <p>If you can’t find a certificate, contact the institution that issued it.</p>
                </div>
                <a class="button button-light" href="#verify">Try a certificate ID <span aria-hidden="true">↑</span></a>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-main">
            <a class="brand footer-brand" href="{{ url('/') }}">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none"><path d="M16 3.5 27 8v7.2c0 6.7-4.7 11.6-11 13.3C9.7 26.8 5 21.9 5 15.2V8l11-4.5Z" fill="currentColor" opacity=".14"/><path d="m10.5 16.2 3.6 3.5 7.5-7.7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 3.5 27 8v7.2c0 6.7-4.7 11.6-11 13.3C9.7 26.8 5 21.9 5 15.2V8l11-4.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                </span>
                <span class="brand-name">EduVerify <span>Nepal</span></span>
            </a>
            <p>Making academic verification easier, one certificate at a time.</p>
            <nav class="footer-links" aria-label="Footer navigation">
                <a href="{{ url('/') }}">Home</a><a href="#about">About</a><a href="#contact">Contact</a>
                @auth
                    <a href="{{ route($dashboardRoute) }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Login</a>
                @endauth
            </nav>
        </div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} EduVerify Nepal</span><span>Built on trust. Made for Nepal.</span></div>
    </footer>
</body>
</html>
