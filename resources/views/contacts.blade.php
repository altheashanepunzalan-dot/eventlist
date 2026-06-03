@extends('layouts.main')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --accent: #c84b2f;
        --accent-dark: #a33a20;
        --accent-light: rgba(200,75,47,0.12);
        --glass: rgba(255,255,255,0.06);
        --glass-border: rgba(255,255,255,0.1);
        --text-primary: #ffffff;
        --text-secondary: rgba(255,255,255,0.6);
        --text-muted: rgba(255,255,255,0.38);
        --nav-h: 68px;
        --transition: cubic-bezier(0.4, 0, 0.2, 1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }

    body {
        font-family: 'DM Sans', sans-serif;
        background: #0a0806;
        color: var(--text-primary);
        overflow-x: hidden;
    }

    .bg-fixed {
        position: fixed;
        inset: 0;
        background-image: url('/images/wall2.webp');
        background-size: cover;
        background-position: center;
        z-index: 0;
    }

    .bg-fixed::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg,rgba(10,8,6,0.65) 0%,rgba(10,8,6,0.82) 40%,rgba(10,8,6,0.96) 80%,rgba(10,8,6,1) 100%);
    }

    .page-wrap { position: relative; z-index: 1; }

    nav {
        position: fixed;
        top: 0; left: 0; right: 0;
        z-index: 200;
        height: var(--nav-h);
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        padding: 0 5%;
        background: rgba(10,8,6,0.6);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border-bottom: 1px solid var(--glass-border);
    }

    .nav-brand {
        display: flex; align-items: center; gap: 10px;
        text-decoration: none; justify-self: start;
    }

    .nav-logo {
        width: 34px; height: 34px;
        background: var(--accent); border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; color: #fff; flex-shrink: 0;
        transition: transform 0.2s var(--transition);
    }

    .nav-brand:hover .nav-logo { transform: scale(1.08) rotate(-4deg); }

    .nav-wordmark {
        font-family: 'Playfair Display', serif;
        font-size: 1.15rem; font-weight: 700;
        color: #fff; letter-spacing: -0.02em;
    }

    .nav-wordmark span { color: var(--accent); }

    .nav-links {
        display: flex; align-items: center; gap: 8px;
        list-style: none; justify-self: center;
    }

    .nav-links a {
        font-size: 0.85rem; color: var(--text-secondary);
        text-decoration: none; font-weight: 400;
        padding: 6px 14px; border-radius: 8px;
        transition: color 0.15s, background 0.15s;
        position: relative;
    }

    .nav-links a::after {
        content: ''; position: absolute;
        bottom: 2px; left: 50%; right: 50%;
        height: 1.5px; background: var(--accent);
        transition: left 0.2s var(--transition), right 0.2s var(--transition);
        border-radius: 2px;
    }

    .nav-links a:hover { color: #fff; }
    .nav-links a:hover::after { left: 14px; right: 14px; }
    .nav-links a.active { color: #fff; }
    .nav-links a.active::after { left: 14px; right: 14px; }

    .nav-right {
        display: flex; align-items: center;
        justify-content: flex-end; gap: 10px; justify-self: end;
    }

    .btn-logout {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 8px 18px;
        border: 1.5px solid rgba(200,75,47,0.4); border-radius: 8px;
        font-family: 'DM Sans', sans-serif; font-size: 0.84rem; font-weight: 500;
        color: #e8714f; background: var(--accent-light);
        cursor: pointer; text-decoration: none;
        transition: all 0.2s var(--transition);
    }

    .btn-logout:hover {
        background: rgba(200,75,47,0.2);
        border-color: rgba(200,75,47,0.7);
        color: #fff; transform: translateY(-1px);
    }

    .hamburger {
        display: none; background: none; border: none;
        color: #fff; font-size: 22px; cursor: pointer;
        align-items: center; justify-content: center;
        width: 38px; height: 38px; border-radius: 8px;
        transition: background 0.15s; justify-self: end;
    }

    .hamburger:hover { background: var(--glass); }

    .mob-nav {
        display: none; position: fixed;
        top: var(--nav-h); left: 0; right: 0;
        background: rgba(10,8,6,0.97);
        backdrop-filter: blur(24px); z-index: 199;
        flex-direction: column; padding: 16px 5% 24px;
        border-bottom: 1px solid var(--glass-border); gap: 4px;
    }

    .mob-nav.open { display: flex; }

    .mob-nav a {
        padding: 12px 16px; color: var(--text-secondary);
        text-decoration: none; font-size: 0.9rem; border-radius: 8px;
        transition: background 0.15s, color 0.15s;
        display: flex; align-items: center; gap: 10px;
    }

    .mob-nav a:hover { background: var(--glass); color: #fff; }
    .mob-nav a i { font-size: 17px; opacity: 0.7; }
    .mob-nav-divider { height: 1px; background: var(--glass-border); margin: 8px 0; }

    .mob-logout {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 16px; color: #e8714f;
        background: var(--accent-light);
        border: 1px solid rgba(200,75,47,0.3); border-radius: 8px;
        font-size: 0.9rem; font-weight: 500; cursor: pointer;
        margin-top: 4px; transition: background 0.15s;
        font-family: 'DM Sans', sans-serif; width: 100%; text-align: left;
    }

    .mob-logout:hover { background: rgba(200,75,47,0.2); }

    .contacts-page {
        padding: calc(var(--nav-h) + 56px) 5% 80px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .page-header { margin-bottom: 52px; }

    .page-eyebrow {
        font-size: 0.72rem; letter-spacing: 0.14em;
        text-transform: uppercase; color: #e8714f;
        font-weight: 600; margin-bottom: 10px;
        opacity: 0; animation: fadeUp 0.6s var(--transition) 0.1s forwards;
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700; letter-spacing: -0.03em;
        color: #fff; line-height: 1.1; margin-bottom: 14px;
        opacity: 0; animation: fadeUp 0.7s var(--transition) 0.2s forwards;
    }

    .page-title em { font-style: italic; color: #e8714f; }

    .page-sub {
        font-size: 0.95rem; color: var(--text-secondary);
        line-height: 1.75; max-width: 520px; font-weight: 300;
        opacity: 0; animation: fadeUp 0.7s var(--transition) 0.3s forwards;
    }

    .contacts-grid {
        display: grid;
        grid-template-columns: 1fr 1.1fr;
        gap: 28px;
        margin-bottom: 28px;
        opacity: 0; animation: fadeUp 0.7s var(--transition) 0.4s forwards;
    }

    .form-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 18px;
        padding: 32px;
        display: flex; flex-direction: column; gap: 0;
    }

    .form-card-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.15rem; font-weight: 700;
        color: #fff; letter-spacing: -0.02em; margin-bottom: 6px;
    }

    .form-card-sub {
        font-size: 0.82rem; color: var(--text-muted);
        line-height: 1.6; margin-bottom: 28px; font-weight: 300;
    }

    .form-group { display: flex; flex-direction: column; gap: 7px; margin-bottom: 18px; }
    .form-group:last-of-type { margin-bottom: 0; }

    .form-label {
        font-size: 0.73rem; font-weight: 600;
        color: var(--text-secondary); text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .form-label span { color: #e8714f; margin-left: 2px; }

    .form-input,
    .form-select,
    .form-textarea {
        background: rgba(255,255,255,0.05);
        border: 1px solid var(--glass-border);
        border-radius: 10px; color: #fff;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.9rem; padding: 11px 14px;
        outline: none; width: 100%;
        transition: border-color 0.2s, background 0.2s;
    }

    .form-input::placeholder,
    .form-textarea::placeholder { color: var(--text-muted); }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        border-color: rgba(200,75,47,0.5);
        background: rgba(255,255,255,0.08);
    }

    .form-input.is-invalid,
    .form-select.is-invalid,
    .form-textarea.is-invalid { border-color: rgba(239,68,68,0.5); }

    .invalid-feedback { font-size: 0.75rem; color: #fca5a5; margin-top: 2px; }

    .form-textarea { resize: vertical; min-height: 120px; line-height: 1.6; }

    .form-select { cursor: pointer; }
    .form-select option { background: #1a1715; color: #fff; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

    .btn-submit {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        padding: 13px 28px; background: var(--accent);
        border: none; border-radius: 10px; color: #fff;
        font-family: 'DM Sans', sans-serif; font-size: 0.9rem; font-weight: 500;
        cursor: pointer; width: 100%; margin-top: 22px;
        transition: background 0.2s, transform 0.15s var(--transition);
    }

    .btn-submit:hover { background: var(--accent-dark); transform: translateY(-1px); }
    .btn-submit:active { transform: translateY(0); }
    .btn-submit.loading { opacity: 0.7; pointer-events: none; }

    .info-col { display: flex; flex-direction: column; gap: 16px; }

    .info-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 14px; padding: 20px 22px;
        display: flex; align-items: flex-start; gap: 16px;
        transition: background 0.2s, border-color 0.2s, transform 0.2s var(--transition);
    }

    .info-card:hover {
        background: rgba(255,255,255,0.09);
        border-color: rgba(255,255,255,0.16);
        transform: translateY(-2px);
    }

    .info-icon {
        width: 42px; height: 42px; min-width: 42px;
        background: var(--accent-light);
        border: 1px solid rgba(200,75,47,0.25);
        border-radius: 11px; display: flex;
        align-items: center; justify-content: center;
        font-size: 18px; color: #e8714f;
        transition: transform 0.2s var(--transition);
    }

    .info-card:hover .info-icon { transform: scale(1.1) rotate(-5deg); }

    .info-body { flex: 1; min-width: 0; }

    .info-label {
        font-size: 0.68rem; text-transform: uppercase;
        letter-spacing: 0.1em; color: var(--text-muted);
        font-weight: 600; margin-bottom: 4px;
    }

    .info-value {
        font-size: 0.9rem; color: #fff; font-weight: 500;
        line-height: 1.5;
    }

    .info-value a {
        color: #fff; text-decoration: none;
        transition: color 0.15s;
    }

    .info-value a:hover { color: #e8714f; }

    .info-sub {
        font-size: 0.76rem; color: var(--text-muted);
        margin-top: 2px; font-weight: 300;
    }

    .map-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 14px; overflow: hidden;
        flex: 1; min-height: 220px;
    }

    .map-header {
        padding: 14px 18px;
        border-bottom: 1px solid var(--glass-border);
        display: flex; align-items: center;
        justify-content: space-between;
    }

    .map-dots { display: flex; gap: 6px; }
    .map-dot { width: 10px; height: 10px; border-radius: 50%; }
    .map-dot:nth-child(1) { background: #ef4444; }
    .map-dot:nth-child(2) { background: #f59e0b; }
    .map-dot:nth-child(3) { background: #22c55e; }
    .map-label { font-size: 0.72rem; color: var(--text-muted); font-family: monospace; }

    .map-iframe-wrap { position: relative; width: 100%; height: 240px; }

    .map-iframe-wrap iframe {
        width: 100%; height: 100%;
        border: none; display: block;
        filter: invert(90%) hue-rotate(180deg) saturate(0.7) brightness(0.85);
    }

    .map-iframe-wrap::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 32px;
        background: linear-gradient(to top, rgba(10,8,6,0.5), transparent);
        pointer-events: none;
    }

    .social-strip {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 14px; padding: 20px 24px;
        display: flex; align-items: center;
        justify-content: space-between; gap: 16px;
        flex-wrap: wrap;
        opacity: 0; animation: fadeUp 0.7s var(--transition) 0.5s forwards;
    }

    .social-strip-text { font-size: 0.86rem; color: var(--text-secondary); font-weight: 300; }
    .social-strip-text strong { color: #fff; font-weight: 500; }

    .social-row { display: flex; gap: 10px; }

    .social-btn {
        width: 38px; height: 38px; border-radius: 9px;
        border: 1px solid var(--glass-border); background: none;
        display: flex; align-items: center; justify-content: center;
        color: var(--text-secondary); font-size: 16px;
        cursor: pointer; text-decoration: none;
        transition: all 0.2s var(--transition);
    }

    .social-btn:hover {
        border-color: rgba(200,75,47,0.5); color: #e8714f;
        transform: translateY(-2px);
        background: var(--accent-light);
    }

    .modal-overlay {
        position: fixed; inset: 0;
        background: rgba(0,0,0,0.7);
        backdrop-filter: blur(6px); z-index: 1000;
        display: flex; align-items: center; justify-content: center;
        padding: 20px; opacity: 0; pointer-events: none;
        transition: opacity 0.25s var(--transition);
    }

    .modal-overlay.open { opacity: 1; pointer-events: all; }

    .modal-box {
        background: #141210;
        border: 1px solid var(--glass-border);
        border-radius: 18px; padding: 36px 32px 28px;
        max-width: 400px; width: 100%;
        transform: scale(0.93) translateY(12px);
        transition: transform 0.28s var(--transition);
        position: relative;
    }

    .modal-overlay.open .modal-box { transform: scale(1) translateY(0); }

    .modal-icon {
        width: 52px; height: 52px; border-radius: 14px;
        background: rgba(200,75,47,0.12);
        border: 1px solid rgba(200,75,47,0.25);
        display: flex; align-items: center; justify-content: center;
        font-size: 22px; color: #e8714f; margin-bottom: 20px;
    }

    .modal-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.35rem; font-weight: 700;
        color: #fff; margin-bottom: 8px; letter-spacing: -0.02em;
    }

    .modal-desc {
        font-size: 0.87rem; color: var(--text-secondary);
        line-height: 1.65; margin-bottom: 28px; font-weight: 300;
    }

    .modal-actions { display: flex; gap: 10px; }

    .modal-cancel {
        flex: 1; padding: 11px 16px;
        border: 1.5px solid var(--glass-border); border-radius: 9px;
        background: none; color: rgba(255,255,255,0.65);
        font-family: 'DM Sans', sans-serif; font-size: 0.88rem;
        cursor: pointer; transition: all 0.15s;
    }

    .modal-cancel:hover { border-color: rgba(255,255,255,0.3); color: #fff; }

    .modal-confirm {
        flex: 1; padding: 11px 16px;
        background: var(--accent); border: none; border-radius: 9px;
        color: #fff; font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem; font-weight: 500; cursor: pointer;
        transition: background 0.15s;
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        width: 100%;
    }

    .modal-confirm:hover { background: var(--accent-dark); }

    .modal-close-x {
        position: absolute; top: 16px; right: 16px;
        width: 32px; height: 32px; border-radius: 8px;
        background: none; border: 1px solid var(--glass-border);
        color: var(--text-muted); display: flex;
        align-items: center; justify-content: center;
        cursor: pointer; font-size: 14px; transition: all 0.15s;
    }

    .modal-close-x:hover { background: var(--glass); color: #fff; }

    .form-success {
        display: none; flex-direction: column;
        align-items: center; justify-content: center;
        text-align: center; padding: 40px 20px; gap: 16px;
    }

    .success-icon {
        width: 64px; height: 64px; border-radius: 16px;
        background: rgba(34,197,94,0.12);
        border: 1px solid rgba(34,197,94,0.25);
        display: flex; align-items: center; justify-content: center;
        font-size: 26px; color: #86efac;
    }

    .success-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.3rem; font-weight: 700;
        color: #fff; letter-spacing: -0.02em;
    }

    .success-sub { font-size: 0.84rem; color: var(--text-secondary); font-weight: 300; line-height: 1.6; }

    .btn-reset {
        padding: 10px 24px;
        border: 1.5px solid var(--glass-border); border-radius: 9px;
        background: none; color: rgba(255,255,255,0.65);
        font-family: 'DM Sans', sans-serif; font-size: 0.86rem;
        cursor: pointer; transition: all 0.15s; margin-top: 6px;
    }

    .btn-reset:hover { border-color: rgba(255,255,255,0.3); color: #fff; }

    .toast-stack {
        position: fixed; bottom: 24px; right: 24px;
        z-index: 2000; display: flex; flex-direction: column;
        gap: 10px; pointer-events: none;
    }

    .toast {
        display: flex; align-items: flex-start; gap: 12px;
        padding: 14px 18px; background: #1a1715;
        border: 1px solid var(--glass-border); border-radius: 12px;
        min-width: 280px; max-width: 360px; pointer-events: all;
        transform: translateX(110%); opacity: 0;
        transition: transform 0.35s var(--transition), opacity 0.35s var(--transition);
        backdrop-filter: blur(16px); position: relative; overflow: hidden;
    }

    .toast.show { transform: translateX(0); opacity: 1; }
    .toast.hide { transform: translateX(110%); opacity: 0; }

    .toast-icon-wrap {
        width: 34px; height: 34px; border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; flex-shrink: 0;
    }

    .toast-icon-wrap.success { background: rgba(34,197,94,0.15); color: #86efac; }
    .toast-icon-wrap.error   { background: rgba(239,68,68,0.15);  color: #fca5a5; }
    .toast-icon-wrap.info    { background: var(--accent-light);    color: #e8714f; }

    .toast-body { flex: 1; min-width: 0; }
    .toast-title { font-size: 0.85rem; font-weight: 600; color: #fff; margin-bottom: 2px; }
    .toast-msg   { font-size: 0.78rem; color: var(--text-secondary); line-height: 1.45; }

    .toast-close {
        background: none; border: none; color: var(--text-muted);
        cursor: pointer; font-size: 13px; padding: 2px;
        line-height: 1; transition: color 0.15s; align-self: flex-start; flex-shrink: 0;
    }

    .toast-close:hover { color: #fff; }

    .toast-progress {
        position: absolute; bottom: 0; left: 0; height: 2px;
        background: var(--accent); border-radius: 0 0 12px 12px;
        width: 100%; transform-origin: left;
        animation: toastBar 4s linear forwards;
    }

    @keyframes toastBar { from { transform: scaleX(1); } to { transform: scaleX(0); } }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    footer {
        border-top: 1px solid var(--glass-border);
        padding: 64px 5% 0; position: relative; z-index: 1;
    }

    .footer-top {
        display: grid; grid-template-columns: 2fr 1fr 1fr 1fr;
        gap: 48px; padding-bottom: 52px;
    }

    .footer-brand-desc {
        font-size: 0.83rem; color: var(--text-secondary);
        line-height: 1.7; margin-top: 14px; font-weight: 300; max-width: 260px;
    }

    .footer-social-row { display: flex; gap: 8px; margin-top: 20px; }

    .footer-col-title {
        font-size: 0.78rem; font-weight: 600; color: #fff;
        text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 18px;
    }

    .footer-links { list-style: none; display: flex; flex-direction: column; gap: 10px; }

    .footer-links a {
        font-size: 0.83rem; color: var(--text-secondary); text-decoration: none;
        transition: color 0.15s, padding-left 0.15s; font-weight: 300; display: inline-block;
    }

    .footer-links a:hover { color: #fff; padding-left: 4px; }

    .footer-mid {
        border-top: 1px solid var(--glass-border); padding: 28px 0;
        display: flex; align-items: center; justify-content: space-between;
        gap: 16px; flex-wrap: wrap;
    }

    .footer-badges { display: flex; gap: 10px; flex-wrap: wrap; }

    .footer-badge {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 5px 12px; border: 1px solid var(--glass-border);
        border-radius: 20px; font-size: 0.73rem; color: var(--text-muted);
    }

    .footer-badge i { font-size: 12px; color: #86efac; }

    .footer-bottom {
        border-top: 1px solid var(--glass-border);
        padding: 20px 0 32px;
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap; gap: 10px;
    }

    .footer-copy { font-size: 0.78rem; color: var(--text-muted); }
    .footer-legal { display: flex; gap: 20px; }

    .footer-legal a {
        font-size: 0.75rem; color: var(--text-muted);
        text-decoration: none; transition: color 0.15s;
    }

    .footer-legal a:hover { color: var(--text-secondary); }

    @media (max-width: 900px) {
        nav { grid-template-columns: 1fr auto; }
        .nav-links { display: none; }
        .nav-right { display: none; }
        .hamburger { display: flex; }
        .contacts-grid { grid-template-columns: 1fr; }
        .footer-top { grid-template-columns: 1fr 1fr; gap: 36px; }
    }

    @media (max-width: 600px) {
        nav { padding: 0 4%; }
        .contacts-page { padding: calc(var(--nav-h) + 40px) 4% 64px; }
        .form-row { grid-template-columns: 1fr; }
        .form-card { padding: 22px; }
        .social-strip { flex-direction: column; align-items: flex-start; gap: 14px; }
        .map-iframe-wrap { height: 200px; }
        .footer-top { grid-template-columns: 1fr; gap: 28px; }
        .footer-mid, .footer-bottom { flex-direction: column; align-items: flex-start; }
        footer { padding: 52px 4% 0; }
        .toast-stack { right: 12px; left: 12px; }
        .toast { min-width: unset; max-width: 100%; }
        .modal-box { padding: 28px 20px 22px; }
        .modal-actions { flex-direction: column; }
    }
</style>

<div class="bg-fixed"></div>

<div class="page-wrap">

    <nav id="mainNav">
        <a href="/users" class="nav-brand">
            <div class="nav-logo"><i class="bi bi-calendar-event-fill"></i></div>
            <span class="nav-wordmark">Gather<span>Ly</span></span>
        </a>

        <ul class="nav-links">
            <li><a href="/landing">Home</a></li>
            <li><a href="/events">Events</a></li>
            <li><a href="/contacts" class="active">Contacts</a></li>
        </ul>

        <div class="nav-right">
            <button class="btn-logout" onclick="openLogoutModal()">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </div>

        <button class="hamburger" onclick="toggleMobNav()" aria-label="Toggle menu">
            <i class="bi bi-list" id="hambIcon"></i>
        </button>
    </nav>

    <div class="mob-nav" id="mobNav">
        <a href="/landing"  onclick="closeMobNav()"><i class="bi bi-house"></i> Home</a>
        <a href="/events"   onclick="closeMobNav()"><i class="bi bi-calendar3"></i> Events</a>
        <a href="/contacts" onclick="closeMobNav()"><i class="bi bi-envelope"></i> Contacts</a>
        <div class="mob-nav-divider"></div>
        <button class="mob-logout" onclick="closeMobNav(); openLogoutModal();">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </div>

    <div class="contacts-page">

        <div class="page-header">
            <div class="page-eyebrow"><i class="bi bi-envelope"></i> &nbsp;Get in touch</div>
            <h1 class="page-title">We'd love to<br><em>hear from you.</em></h1>
            <p class="page-sub">Have a question, partnership idea, or just want to say hello? Fill out the form and our team will get back to you within 24 hours.</p>
        </div>

        <div class="contacts-grid">

            <div class="form-card">
                <div class="form-card-title">Send us a message</div>
                <div class="form-card-sub">All fields marked with <span style="color:#e8714f;">*</span> are required.</div>

                <div class="form-success" id="formSuccess">
                    <div class="success-icon"><i class="bi bi-check-lg"></i></div>
                    <div class="success-title">Message sent!</div>
                    <p class="success-sub">Thanks for reaching out. We'll get back to you within 24 hours.</p>
                    <button class="btn-reset" onclick="resetForm()">
                        <i class="bi bi-arrow-counterclockwise"></i> Send another
                    </button>
                </div>

                <form id="contactForm" method="POST" action="{{ route('contacts.store') }}" novalidate>
                    @csrf

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">First name <span>*</span></label>
                            <input type="text" name="first_name"
                                   class="form-input {{ $errors->has('first_name') ? 'is-invalid' : '' }}"
                                   placeholder="Juan"
                                   value="{{ old('first_name') }}">
                            @error('first_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Last name <span>*</span></label>
                            <input type="text" name="last_name"
                                   class="form-input {{ $errors->has('last_name') ? 'is-invalid' : '' }}"
                                   placeholder="dela Cruz"
                                   value="{{ old('last_name') }}">
                            @error('last_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email address <span>*</span></label>
                        <input type="email" name="email"
                               class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                               placeholder="juan@example.com"
                               value="{{ old('email') }}">
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone number <span style="color:var(--text-muted);font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></label>
                        <input type="tel" name="phone"
                               class="form-input {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                               placeholder="+63 912 345 6789"
                               value="{{ old('phone') }}">
                        @error('phone')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Subject <span>*</span></label>
                        <select name="subject" class="form-select {{ $errors->has('subject') ? 'is-invalid' : '' }}">
                            <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Select a topic</option>
                            <option value="general"     {{ old('subject') === 'general'     ? 'selected' : '' }}>General inquiry</option>
                            <option value="events"      {{ old('subject') === 'events'      ? 'selected' : '' }}>Event support</option>
                            <option value="partnership" {{ old('subject') === 'partnership' ? 'selected' : '' }}>Partnership / Sponsorship</option>
                            <option value="billing"     {{ old('subject') === 'billing'     ? 'selected' : '' }}>Billing & account</option>
                            <option value="bug"         {{ old('subject') === 'bug'         ? 'selected' : '' }}>Bug report</option>
                            <option value="other"       {{ old('subject') === 'other'       ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('subject')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Message <span>*</span></label>
                        <textarea name="message" rows="5"
                                  class="form-textarea {{ $errors->has('message') ? 'is-invalid' : '' }}"
                                  placeholder="Tell us how we can help you…">{{ old('message') }}</textarea>
                        @error('message')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="bi bi-send"></i> Send message
                    </button>
                </form>
            </div>

            <div class="info-col">

                <div class="info-card">
                    <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
                    <div class="info-body">
                        <div class="info-label">Our office</div>
                        <div class="info-value">Quezon City, Metro Manila<br>Philippines</div>
                        <div class="info-sub">Visits by appointment only</div>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon"><i class="bi bi-envelope"></i></div>
                    <div class="info-body">
                        <div class="info-label">Email us</div>
                        <div class="info-value"><a href="mailto:hello@gatherly.app">hello@gatherly.app</a></div>
                        <div class="info-sub">We reply within 24 hours</div>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon"><i class="bi bi-clock"></i></div>
                    <div class="info-body">
                        <div class="info-label">Support hours</div>
                        <div class="info-value">Mon – Fri &nbsp;·&nbsp; 9 AM – 6 PM</div>
                        <div class="info-sub">Philippine Standard Time (UTC+8)</div>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon"><i class="bi bi-telephone"></i></div>
                    <div class="info-body">
                        <div class="info-label">Phone</div>
                        <div class="info-value"><a href="tel:+63281234567">+63 (2) 8123-4567</a></div>
                        <div class="info-sub">Business hours only</div>
                    </div>
                </div>

                <div class="map-card">
                    <div class="map-header">
                        <div class="map-dots">
                            <div class="map-dot"></div>
                            <div class="map-dot"></div>
                            <div class="map-dot"></div>
                        </div>
                        <span class="map-label">Quezon City, Philippines</span>
                    </div>
                    <div class="map-iframe-wrap">
                        <iframe
                            src="https://www.openstreetmap.org/export/embed.html?bbox=121.0200%2C14.6100%2C121.1200%2C14.7200&layer=mapnik&marker=14.6760%2C121.0437"
                            allowfullscreen
                            loading="lazy"
                            title="GatherLy Office Location — Quezon City"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>

            </div>
        </div>

    
    <footer>
        <div class="footer-top">
            <div>
                <a href="/landing" class="nav-brand">
                    <div class="nav-logo"><i class="bi bi-calendar-event-fill"></i></div>
                    <span class="nav-wordmark">Gather<span>Ly</span></span>
                </a>
                <p class="footer-brand-desc">
                    The modern event platform for organizers, attendees, and communities across the Philippines and beyond.
                </p>
                <div class="footer-social-row">
                    <a href="#" class="social-btn" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-btn" aria-label="Twitter / X"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-btn" aria-label="Telegram"><i class="bi bi-telegram"></i></a>
                </div>
            </div>
            <div>
                <div class="footer-col-title">Platform</div>
                <ul class="footer-links">
                    <li><a href="/events">Browse events</a></li>
                    <li><a href="/events/create">Create event</a></li>
                    <li><a href="/dashboard">Organizer dashboard</a></li>
                    <li><a href="/pricing">Pricing</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Company</div>
                <ul class="footer-links">
                    <li><a href="/about">About us</a></li>
                    <li><a href="/blog">Blog</a></li>
                    <li><a href="/careers">Careers</a></li>
                    <li><a href="/contacts">Contact</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Support</div>
                <ul class="footer-links">
                    <li><a href="/help">Help center</a></li>
                    <li><a href="/privacy">Privacy policy</a></li>
                    <li><a href="/terms">Terms of service</a></li>
                    <li><a href="/status">System status</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-mid">
            <div class="footer-badges">
                <span class="footer-badge"><i class="bi bi-shield-check"></i> SSL Secured</span>
                <span class="footer-badge"><i class="bi bi-check-circle-fill"></i> 99.9% Uptime</span>
                <span class="footer-badge"><i class="bi bi-lock"></i> GDPR Compliant</span>
            </div>
            <div style="font-size:0.8rem;color:var(--text-muted);display:flex;align-items:center;gap:8px;">
                <i class="bi bi-envelope" style="font-size:14px;color:#e8714f;"></i>
                hello@gatherly.app
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-copy">© 2025 GatherLy. All rights reserved.</span>
            <div class="footer-legal">
                <a href="/privacy">Privacy</a>
                <a href="/terms">Terms</a>
                <a href="/cookies">Cookies</a>
            </div>
        </div>
    </footer>

</div>

<div class="modal-overlay" id="logoutModal" onclick="handleModalOverlayClick(event)">
    <div class="modal-box">
        <button class="modal-close-x" onclick="closeLogoutModal()" aria-label="Close">
            <i class="bi bi-x-lg"></i>
        </button>
        <div class="modal-icon"><i class="bi bi-box-arrow-right"></i></div>
        <div class="modal-title">Sign out of GatherLy?</div>
        <p class="modal-desc">You'll be returned to the login page. Any unsaved changes will be lost.</p>
        <div class="modal-actions">
            <button class="modal-cancel" onclick="closeLogoutModal()">Stay logged in</button>
            <form method="POST" action="{{ route('logout') }}" style="flex:1;">
                @csrf
                <button type="submit" class="modal-confirm" style="width:100%;">
                    <i class="bi bi-box-arrow-right"></i> Yes, log out
                </button>
            </form>
        </div>
    </div>
</div>

<div class="toast-stack" id="toastStack"></div>

<script>
    function toggleMobNav() {
        var nav = document.getElementById('mobNav');
        var ico = document.getElementById('hambIcon');
        nav.classList.toggle('open');
        ico.className = nav.classList.contains('open') ? 'bi bi-x-lg' : 'bi bi-list';
    }

    function closeMobNav() {
        document.getElementById('mobNav').classList.remove('open');
        document.getElementById('hambIcon').className = 'bi bi-list';
    }

    function openLogoutModal() {
        document.getElementById('logoutModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeLogoutModal() {
        document.getElementById('logoutModal').classList.remove('open');
        document.body.style.overflow = '';
    }

    function handleModalOverlayClick(e) {
        if (e.target === document.getElementById('logoutModal')) closeLogoutModal();
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeLogoutModal();
    });

    function showToast(type, title, message, duration) {
        duration = duration || 4000;
        var stack = document.getElementById('toastStack');
        var id    = 'toast-' + Date.now();
        var icons = { success: 'bi-check-circle-fill', error: 'bi-x-circle-fill', info: 'bi-info-circle-fill' };
        var toast = document.createElement('div');
        toast.className = 'toast';
        toast.id = id;
        toast.innerHTML =
            '<div class="toast-icon-wrap ' + type + '"><i class="bi ' + (icons[type] || icons.info) + '"></i></div>' +
            '<div class="toast-body"><div class="toast-title">' + title + '</div><div class="toast-msg">' + message + '</div></div>' +
            '<button class="toast-close" onclick="dismissToast(\'' + id + '\')"><i class="bi bi-x-lg"></i></button>' +
            '<div class="toast-progress" style="animation-duration:' + duration + 'ms;"></div>';
        stack.appendChild(toast);
        requestAnimationFrame(function() { requestAnimationFrame(function() { toast.classList.add('show'); }); });
        setTimeout(function() { dismissToast(id); }, duration);
    }

    function dismissToast(id) {
        var t = document.getElementById(id);
        if (!t) return;
        t.classList.remove('show');
        t.classList.add('hide');
        setTimeout(function() { if (t.parentNode) t.parentNode.removeChild(t); }, 400);
    }

    function showFormSuccess() {
        document.getElementById('contactForm').style.display = 'none';
        var s = document.getElementById('formSuccess');
        s.style.display = 'flex';
    }

    function resetForm() {
        document.getElementById('contactForm').reset();
        document.getElementById('contactForm').style.display = 'block';
        document.getElementById('formSuccess').style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function() {

        @if(session('contact_success'))
        showFormSuccess();
        showToast('success', 'Message sent!', 'We\'ll get back to you within 24 hours.', 5000);
        @endif

        @if(session('success'))
        showToast('success', 'Success', @json(session('success')), 4500);
        @endif

        @if($errors->any())
        showToast('error', 'Please check the form', 'Some fields need your attention.', 5000);
        @endif

        @if(session('login_success'))
        showToast('success', @json(session('login_success')), 'Glad to have you back on GatherLy!', 5000);
        @endif
    });
</script>

@endsection