<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#174d3c">
    <title>@yield('title', 'Dashboard') | EduVerify Nepal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
@php
    $role = auth()->user()->role;
    $navigation = match ($role) {
        'SYSTEM_ADMIN' => [
            ['label' => 'Overview', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard'],
            ['label' => 'Institutes', 'route' => 'admin.institutes.index', 'pattern' => 'admin.institutes.*'],
            ['label' => 'Users', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*'],
            ['label' => 'Verification activity', 'route' => 'admin.activity', 'pattern' => 'admin.activity'],
            ['label' => 'Audit logs', 'route' => 'admin.audit-logs', 'pattern' => 'admin.audit-logs'],
            ['label' => 'Reports', 'route' => 'admin.reports', 'pattern' => 'admin.reports*'],
            ['label' => 'Settings', 'route' => 'admin.settings', 'pattern' => 'admin.settings*'],
        ],
        'INSTITUTE_STAFF' => [
            ['label' => 'Overview', 'route' => 'institute.dashboard', 'pattern' => 'institute.dashboard'],
            ['label' => 'Students', 'route' => 'institute.students.index', 'pattern' => 'institute.students.*'],
            ['label' => 'Certificates', 'route' => 'institute.certificates.index', 'pattern' => 'institute.certificates.*'],
            ['label' => 'Verification history', 'route' => 'institute.verifications', 'pattern' => 'institute.verifications'],
            ['label' => 'Institute settings', 'route' => 'institute.settings', 'pattern' => 'institute.settings*'],
        ],
        default => [
            ['label' => 'Overview', 'route' => 'student.dashboard', 'pattern' => 'student.dashboard'],
            ['label' => 'My certificates', 'route' => 'student.certificates', 'pattern' => 'student.certificates*'],
            ['label' => 'Profile settings', 'route' => 'student.profile', 'pattern' => 'student.profile*'],
        ],
    };
@endphp
<div class="dashboard-app">
    <aside class="dashboard-sidebar" id="dashboard-sidebar">
        <a class="dashboard-brand" href="{{ route($navigation[0]['route']) }}">
            <span class="dashboard-brand-mark" aria-hidden="true">✓</span>
            <span>EduVerify <b>Nepal</b></span>
        </a>
        <div class="dashboard-workspace">
            <span class="workspace-label">WORKSPACE</span>
            <span class="workspace-role">{{ str_replace('_', ' ', $role) }}</span>
        </div>
        <nav class="dashboard-nav" aria-label="Dashboard navigation">
            @foreach ($navigation as $item)
                <a class="dashboard-nav-link {{ request()->routeIs($item['pattern']) ? 'is-active' : '' }}"
                   href="{{ route($item['route']) }}">
                    <span class="nav-indicator" aria-hidden="true"></span>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
        <div class="dashboard-sidebar-bottom">
            <div class="sidebar-user">
                <span class="user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="sidebar-user-copy">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ auth()->user()->email }}</small>
                </span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="dashboard-logout" type="submit">Sign out <span aria-hidden="true">↗</span></button>
            </form>
        </div>
    </aside>
    <div class="dashboard-overlay" aria-hidden="true"></div>

    <div class="dashboard-main">
        <header class="dashboard-topbar">
            <button type="button" class="dashboard-menu-toggle" id="dashboard-menu-toggle"
                    aria-label="Open dashboard menu" aria-controls="dashboard-sidebar" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <div class="topbar-title">
                <span class="topbar-date">{{ now()->format('l, d F Y') }}</span>
                <strong>{{ auth()->user()->name }}</strong>
            </div>
            <a class="topbar-home" href="{{ url('/') }}">Public site <span aria-hidden="true">↗</span></a>
        </header>

        <main class="dashboard-content">
            <div class="dashboard-heading">
                <div>
                    <p class="dashboard-eyebrow">{{ str_replace('_', ' ', $role) }} WORKSPACE</p>
                    <h1>@yield('page-title', 'Dashboard')</h1>
                    <p class="dashboard-subtitle">@yield('page-description')</p>
                </div>
                <div class="dashboard-heading-action">@yield('page-action')</div>
            </div>

            @if (session('success'))
                <div class="alert alert-success dashboard-alert" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger dashboard-alert" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger dashboard-alert" role="alert">
                    <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>
        <footer class="dashboard-footer">EduVerify Nepal <span>Secure academic credential management</span></footer>
    </div>
</div>
</body>
</html>
