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

    .perks-list {
        position: relative;
        z-index: 1;
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 28px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .perks-label {
        font-size: 0.7rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.3);
        margin-bottom: 4px;
    }

    .perk-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        animation: fadeSlide 0.6s ease both;
    }

    .perk-item:nth-child(2) { animation-delay: 0.1s; }
    .perk-item:nth-child(3) { animation-delay: 0.2s; }
    .perk-item:nth-child(4) { animation-delay: 0.3s; }

    @keyframes fadeSlide {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .perk-icon {
        width: 28px;
        height: 28px;
        background: rgba(200,75,47,0.15);
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .perk-icon i {
        color: var(--accent);
        font-size: 13px;
    }

    .perk-text {
        font-size: 0.82rem;
        color: rgba(255,255,255,0.55);
        line-height: 1.5;
        padding-top: 4px;
    }

    .perk-text strong {
        color: rgba(255,255,255,0.85);
        font-weight: 500;
        display: block;
        margin-bottom: 1px;
    }

    .auth-right {
        width: 520px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px 40px;
        position: relative;
        z-index: 1;
        overflow-y: auto;
    }

    .register-card {
        width: 100%;
        max-width: 420px;
        padding: 8px 0;
        animation: cardIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @keyframes cardIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .card-header-text {
        margin-bottom: 32px;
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

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-group {
        margin-bottom: 18px;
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

    .gender-group {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .gender-option {
        position: relative;
    }

    .gender-option input[type="radio"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .gender-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 12px 8px;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        font-size: 0.78rem;
        color: var(--muted);
        background: var(--card);
        user-select: none;
    }

    .gender-label i {
        font-size: 18px;
        transition: color 0.2s;
    }

    .gender-option input[type="radio"]:checked + .gender-label {
        border-color: var(--accent);
        background: #fef2f0;
        color: var(--accent);
        box-shadow: 0 0 0 3px rgba(200,75,47,0.1);
    }

    .gender-option input[type="radio"]:checked + .gender-label i {
        color: var(--accent);
    }

    .gender-label:hover {
        border-color: #c0b0a8;
    }

    .password-strength {
        margin-top: 8px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .strength-bars {
        display: flex;
        gap: 4px;
    }

    .strength-bar {
        flex: 1;
        height: 3px;
        border-radius: 2px;
        background: var(--border);
        transition: background 0.3s;
    }

    .strength-bar.weak   { background: #e05c3a; }
    .strength-bar.fair   { background: #e0953a; }
    .strength-bar.good   { background: #3a9e6a; }
    .strength-bar.strong { background: #1e7a4f; }

    .strength-text {
        font-size: 0.75rem;
        color: var(--muted);
    }

    .btn-register {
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
        margin-top: 8px;
    }

    .btn-register:hover {
        background: var(--accent-dark);
        box-shadow: 0 4px 20px rgba(200,75,47,0.3);
        transform: translateY(-1px);
    }

    .btn-register:active {
        transform: translateY(0);
    }

    .terms-note {
        text-align: center;
        font-size: 0.78rem;
        color: var(--muted);
        margin-top: 16px;
        line-height: 1.6;
    }

    .terms-note a {
        color: var(--accent);
        text-decoration: none;
        font-weight: 500;
    }

    .terms-note a:hover {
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

    @media (max-width: 560px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .auth-right {
            padding: 40px 20px;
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
                Join thousands of<br><em>event</em> enthusiasts.
            </h2>
            <p class="left-sub">
                Create your free account and never miss an event that matters to you.
            </p>
        </div>

        <div class="perks-list">
            <p class="perks-label">What you get</p>
            <div class="perk-item">
                <div class="perk-icon"><i class="bi bi-ticket-perforated-fill"></i></div>
                <div class="perk-text">
                    <strong>Easy Booking</strong>
                    Reserve your spot in seconds
                </div>
            </div>
            <div class="perk-item">
                <div class="perk-icon"><i class="bi bi-bell-fill"></i></div>
                <div class="perk-text">
                    <strong>Smart Reminders</strong>
                    Never miss an event again
                </div>
            </div>
            <div class="perk-item">
                <div class="perk-icon"><i class="bi bi-stars"></i></div>
                <div class="perk-text">
                    <strong>Personalized Feed</strong>
                    Events curated just for you
                </div>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="register-card">
            <div class="card-header-text">
                <p class="card-eyebrow">Get started free</p>
                <h1 class="card-title">Create your<br>account</h1>
                <p class="card-subtitle">
                    Already have one? <a href="{{ route('login') }}">Sign in instead</a>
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

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="name">Full Name</label>
                    <div class="input-wrap">
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Juan dela Cruz"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            autofocus
                        >
                        <i class="bi bi-person input-icon"></i>
                    </div>
                    @error('name')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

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
                    <label class="form-label">Gender</label>
                    <div class="gender-group">
                        <div class="gender-option">
                            <input
                                type="radio"
                                id="gender_male"
                                name="gender"
                                value="male"
                                {{ old('gender') === 'male' ? 'checked' : '' }}
                            >
                            <label class="gender-label" for="gender_male">
                                <i class="bi bi-gender-male"></i>
                                Male
                            </label>
                        </div>
                        <div class="gender-option">
                            <input
                                type="radio"
                                id="gender_female"
                                name="gender"
                                value="female"
                                {{ old('gender') === 'female' ? 'checked' : '' }}
                            >
                            <label class="gender-label" for="gender_female">
                                <i class="bi bi-gender-female"></i>
                                Female
                            </label>
                        </div>
                        <div class="gender-option">
                            <input
                                type="radio"
                                id="gender_other"
                                name="gender"
                                value="other"
                                {{ old('gender') === 'other' ? 'checked' : '' }}
                            >
                            <label class="gender-label" for="gender_other">
                                <i class="bi bi-gender-ambiguous"></i>
                                Other
                            </label>
                        </div>
                    </div>
                    @error('gender')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Min. 8 characters"
                                autocomplete="new-password"
                                oninput="checkStrength(this.value)"
                            >
                            <i class="bi bi-lock input-icon"></i>
                            <button type="button" class="toggle-password" onclick="togglePassword('password', 'toggle-pw')">
                                <i class="bi bi-eye" id="toggle-pw"></i>
                            </button>
                        </div>
                        @error('password')
                        <div class="invalid-feedback">
                            <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        </div>
                        @enderror
                        <div class="password-strength" id="strength-wrap" style="display:none;">
                            <div class="strength-bars">
                                <div class="strength-bar" id="bar1"></div>
                                <div class="strength-bar" id="bar2"></div>
                                <div class="strength-bar" id="bar3"></div>
                                <div class="strength-bar" id="bar4"></div>
                            </div>
                            <span class="strength-text" id="strength-text"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Confirm Password</label>
                        <div class="input-wrap">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Re-enter password"
                                autocomplete="new-password"
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword('password_confirmation', 'toggle-confirm')">
                                <i class="bi bi-eye" id="toggle-confirm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    <i class="bi bi-person-plus-fill"></i>
                    Create Account
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePassword(fieldId, iconId) {
        const input = document.getElementById(fieldId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }

    function checkStrength(val) {
        const wrap = document.getElementById('strength-wrap');
        const text = document.getElementById('strength-text');
        const bars = [
            document.getElementById('bar1'),
            document.getElementById('bar2'),
            document.getElementById('bar3'),
            document.getElementById('bar4'),
        ];

        bars.forEach(b => b.className = 'strength-bar');

        if (val.length === 0) {
            wrap.style.display = 'none';
            return;
        }

        wrap.style.display = 'flex';

        let score = 0;
        if (val.length >= 8)               score++;
        if (/[A-Z]/.test(val))             score++;
        if (/[0-9]/.test(val))             score++;
        if (/[^A-Za-z0-9]/.test(val))      score++;

        const levels = [
            { label: 'Weak',   cls: 'weak',   fill: 1 },
            { label: 'Fair',   cls: 'fair',   fill: 2 },
            { label: 'Good',   cls: 'good',   fill: 3 },
            { label: 'Strong', cls: 'strong', fill: 4 },
        ];

        const level = levels[score - 1] || levels[0];
        for (let i = 0; i < level.fill; i++) {
            bars[i].classList.add(level.cls);
        }
        text.textContent = level.label;
    }
</script>

@endsection