@extends('layouts.main')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<style>
    :root {
        --ink: #0f0f0f;
        --paper: #faf8f4;
        --accent: #c84b2f;
        --accent-dark: #a33a20;
        --muted: #7a7065;
        --border: #e2ddd6;
        --card: #ffffff;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    .auth-wrapper {
        min-height: 100vh;
        background-color: var(--paper);
        display: flex;
        font-family: 'DM Sans', sans-serif;
        position: relative;
        overflow: hidden;
    }

    .auth-wrapper::before {
        content: '';
        position: fixed;
        top: -120px;
        right: -120px;
        width: 480px;
        height: 480px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200,75,47,0.08) 0%, transparent 70%);
        pointer-events: none;
    }

    .auth-wrapper::after {
        content: '';
        position: fixed;
        bottom: -100px;
        left: -100px;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200,75,47,0.05) 0%, transparent 70%);
        pointer-events: none;
    }

    .auth-left {
    flex: 1;
    background:
        linear-gradient(rgba(15,15,15,0.75), rgba(15,15,15,0.75)),
        url('/images/wallpaper.webp');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 56px 52px;
    position: relative;
    overflow: hidden;
    min-height: 100vh;
}

    .auth-left-bg {
        position: absolute;
        inset: 0;
        background:
            repeating-linear-gradient(
                45deg,
                transparent,
                transparent 40px,
                rgba(255,255,255,0.015) 40px,
                rgba(255,255,255,0.015) 41px
            );
    }

    .auth-left-accent {
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: linear-gradient(180deg, var(--accent) 0%, transparent 100%);
    }

    .brand-mark {
        position: relative;
        z-index: 1;
    }

    .brand-icon {
        width: 44px;
        height: 44px;
        background: var(--accent);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .brand-icon i {
        color: white;
        font-size: 20px;
    }

    .brand-name {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        color: #fff;
        letter-spacing: -0.02em;
    }

    .brand-name span {
        color: var(--accent);
    }

    .left-content {
        position: relative;
        z-index: 1;
    }

    .left-headline {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 3.5vw, 3rem);
        color: #fff;
        line-height: 1.15;
        letter-spacing: -0.03em;
        margin-bottom: 20px;
    }

    .left-headline em {
        font-style: italic;
        color: var(--accent);
    }

    .left-sub {
        font-size: 0.95rem;
        color: rgba(255,255,255,0.45);
        line-height: 1.7;
        max-width: 320px;
    }

    .event-ticker {
        position: relative;
        z-index: 1;
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 28px;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .ticker-label {
        font-size: 0.7rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.3);
        margin-bottom: 4px;
    }

    .ticker-item {
        display: flex;
        align-items: center;
        gap: 14px;
        animation: fadeSlide 0.6s ease both;
    }

    .ticker-item:nth-child(2) { animation-delay: 0.1s; }
    .ticker-item:nth-child(3) { animation-delay: 0.2s; }
    .ticker-item:nth-child(4) { animation-delay: 0.3s; }

    @keyframes fadeSlide {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .ticker-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--accent);
        flex-shrink: 0;
    }

    .ticker-text {
        font-size: 0.82rem;
        color: rgba(255,255,255,0.55);
        line-height: 1.4;
    }

    .ticker-text strong {
        color: rgba(255,255,255,0.85);
        font-weight: 500;
    }

    .auth-right {
        width: 480px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px 40px;
        position: relative;
        z-index: 1;
    }

    .login-card {
        width: 100%;
        max-width: 400px;
        animation: cardIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @keyframes cardIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .card-header-text {
        margin-bottom: 36px;
    }

    .card-eyebrow {
        font-size: 0.7rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: var(--accent);
        font-weight: 500;
        margin-bottom: 10px;
    }

    .card-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        color: var(--ink);
        letter-spacing: -0.03em;
        line-height: 1.1;
        margin-bottom: 8px;
    }

    .card-subtitle {
        font-size: 0.88rem;
        color: var(--muted);
    }

    .card-subtitle a {
        color: var(--accent);
        text-decoration: none;
        font-weight: 500;
    }

    .card-subtitle a:hover {
        text-decoration: underline;
    }

    .alert-error {
        background: #fef2f0;
        border: 1px solid rgba(200,75,47,0.25);
        border-left: 3px solid var(--accent);
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .alert-error i {
        color: var(--accent);
        font-size: 15px;
        margin-top: 1px;
        flex-shrink: 0;
    }

    .alert-error ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .alert-error ul li {
        font-size: 0.83rem;
        color: var(--accent-dark);
        line-height: 1.5;
    }

    .alert-success {
        background: #f0faf4;
        border: 1px solid rgba(34,120,70,0.2);
        border-left: 3px solid #227846;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.83rem;
        color: #1a5c35;
    }

    .alert-success i {
        font-size: 15px;
        flex-shrink: 0;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--ink);
        margin-bottom: 8px;
        letter-spacing: 0.01em;
    }

    .input-wrap {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 15px;
        pointer-events: none;
        transition: color 0.2s;
    }

    .form-control {
        width: 100%;
        padding: 12px 14px 12px 42px;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.9rem;
        color: var(--ink);
        background: var(--card);
        transition: border-color 0.2s, box-shadow 0.2s;
        outline: none;
        appearance: none;
    }

    .form-control::placeholder {
        color: #b8b0a6;
    }

    .form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(200,75,47,0.1);
    }

    .form-control:focus + .input-icon,
    .input-wrap:focus-within .input-icon {
        color: var(--accent);
    }

    .form-control.is-invalid {
        border-color: var(--accent);
    }

    .invalid-feedback {
        font-size: 0.78rem;
        color: var(--accent);
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .toggle-password {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: var(--muted);
        font-size: 16px;
        padding: 0;
        transition: color 0.2s;
        display: flex;
        align-items: center;
    }

    .toggle-password:hover {
        color: var(--ink);
    }

    .form-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
        margin-top: -4px;
    }

    .remember-label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 0.83rem;
        color: var(--muted);
        user-select: none;
    }

    .remember-label input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: var(--accent);
        cursor: pointer;
        border-radius: 4px;
    }

    .forgot-link {
        font-size: 0.83rem;
        color: var(--accent);
        text-decoration: none;
        font-weight: 500;
    }

    .forgot-link:hover {
        text-decoration: underline;
    }

    .btn-login {
        width: 100%;
        padding: 13px;
        background: var(--accent);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.92rem;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        letter-spacing: 0.01em;
    }

    .btn-login:hover {
        background: var(--accent-dark);
        box-shadow: 0 4px 20px rgba(200,75,47,0.3);
        transform: translateY(-1px);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .divider {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 28px 0;
        color: var(--border);
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--border);
    }

    .divider span {
        font-size: 0.75rem;
        color: #c0b8ae;
        white-space: nowrap;
        letter-spacing: 0.05em;
    }

    .guest-note {
        text-align: center;
        font-size: 0.82rem;
        color: var(--muted);
        line-height: 1.6;
    }

    .guest-note a {
        color: var(--accent);
        font-weight: 500;
        text-decoration: none;
    }

    .guest-note a:hover {
        text-decoration: underline;
    }

    @media (max-width: 900px) {
        .auth-left {
            display: none;
        }

        .auth-right {
            width: 100%;
            padding: 40px 24px;
        }
    }

    @media (max-width: 420px) {
        .auth-right {
            padding: 32px 20px;
            align-items: flex-start;
            padding-top: 60px;
        }

        .card-title {
            font-size: 1.75rem;
        }
    }
</style>

<div class="auth-wrapper">
    <div class="auth-left">
        <div class="auth-left-bg"></div>
        <div class="auth-left-accent"></div>

        <div class="brand-mark">
            <div class="brand-icon">
                <i class="bi bi-calendar-event-fill"></i>
            </div>
            <div class="brand-name">Gather<span>Ly</span></div>
        </div>

        <div class="left-content">
            <h2 class="left-headline">
                Every great moment<br>starts with an <em>event.</em>
            </h2>
            <p class="left-sub">
                Discover, manage, and experience events that matter — all in one place.
            </p>
        </div>

        <div class="event-ticker">
    
            <div class="ticker-item">
              
                
            </div>
            <div class="ticker-item">
            
                
            </div>
            <div class="ticker-item">
               
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="login-card">
            <div class="card-header-text">
                <p class="card-eyebrow">Welcome back</p>
                <h1 class="card-title">Sign in to<br>your account</h1>
                <p class="card-subtitle">
                    No account yet? <a href="{{ route('register') }}">Create one free</a>
                </p>
            </div>

            @if ($errors->any())
            <div class="alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if (session('success'))
            <div class="alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <div class="input-wrap">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="you@example.com"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            autofocus
                        >
                        <i class="bi bi-envelope input-icon"></i>
                    </div>
                    @error('email')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                        >
                        <i class="bi bi-lock input-icon"></i>
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <i class="bi bi-eye" id="toggle-icon"></i>
                        </button>
                    </div>
                    @error('password')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-options">

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Sign In
                </button>
            </form>

        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('toggle-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
</script>

@endsection