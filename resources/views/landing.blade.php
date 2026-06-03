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
        background: linear-gradient(180deg,rgba(10,8,6,0.55) 0%,rgba(10,8,6,0.72) 40%,rgba(10,8,6,0.93) 80%,rgba(10,8,6,1) 100%);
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
        transition: background 0.3s var(--transition);
    }

    .nav-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        justify-self: start;
    }

    .nav-logo {
        width: 34px; height: 34px;
        background: var(--accent);
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #fff;
        flex-shrink: 0;
        transition: transform 0.2s var(--transition);
    }

    .nav-brand:hover .nav-logo { transform: scale(1.08) rotate(-4deg); }

    .nav-wordmark {
        font-family: 'Playfair Display', serif;
        font-size: 1.15rem;
        font-weight: 700;
        color: #fff;
        letter-spacing: -0.02em;
    }

    .nav-wordmark span { color: var(--accent); }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 8px;
        list-style: none;
        justify-self: center;
    }

    .nav-links a {
        font-size: 0.85rem;
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 400;
        padding: 6px 14px;
        border-radius: 8px;
        transition: color 0.15s, background 0.15s;
        position: relative;
    }

    .nav-links a::after {
        content: '';
        position: absolute;
        bottom: 2px; left: 50%; right: 50%;
        height: 1.5px;
        background: var(--accent);
        transition: left 0.2s var(--transition), right 0.2s var(--transition);
        border-radius: 2px;
    }

    .nav-links a:hover { color: #fff; }
    .nav-links a:hover::after { left: 14px; right: 14px; }
    .nav-links a.active { color: #fff; }
    .nav-links a.active::after { left: 14px; right: 14px; }

    .nav-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        justify-self: end;
    }

    .btn-logout {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 18px;
        border: 1.5px solid rgba(200,75,47,0.4);
        border-radius: 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.84rem;
        font-weight: 500;
        color: #e8714f;
        background: var(--accent-light);
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s var(--transition);
    }

    .btn-logout:hover {
        background: rgba(200,75,47,0.2);
        border-color: rgba(200,75,47,0.7);
        color: #fff;
        transform: translateY(-1px);
    }

    .hamburger {
        display: none;
        background: none;
        border: none;
        color: #fff;
        font-size: 22px;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        width: 38px; height: 38px;
        border-radius: 8px;
        transition: background 0.15s;
    }

    .hamburger:hover { background: var(--glass); }

    .mob-nav {
        display: none;
        position: fixed;
        top: var(--nav-h);
        left: 0; right: 0;
        background: rgba(10,8,6,0.97);
        backdrop-filter: blur(24px);
        z-index: 199;
        flex-direction: column;
        padding: 16px 5% 24px;
        border-bottom: 1px solid var(--glass-border);
        gap: 4px;
        transform: translateY(-12px);
        opacity: 0;
        transition: opacity 0.2s var(--transition), transform 0.2s var(--transition);
    }

    .mob-nav.open {
        display: flex;
        opacity: 1;
        transform: translateY(0);
    }

    .mob-nav a {
        padding: 12px 16px;
        color: var(--text-secondary);
        text-decoration: none;
        font-size: 0.9rem;
        border-radius: 8px;
        transition: background 0.15s, color 0.15s;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .mob-nav a:hover { background: var(--glass); color: #fff; }
    .mob-nav a i { font-size: 17px; opacity: 0.7; }
    .mob-nav-divider { height: 1px; background: var(--glass-border); margin: 8px 0; }

    .mob-logout {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        color: #e8714f;
        background: var(--accent-light);
        border: 1px solid rgba(200,75,47,0.3);
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        margin-top: 4px;
        transition: background 0.15s;
        font-family: 'DM Sans', sans-serif;
        width: 100%;
        text-align: left;
    }

    .mob-logout:hover { background: rgba(200,75,47,0.2); }

    section { position: relative; }

    .hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 120px 5% 80px;
    }

    .hero-inner { max-width: 780px; width: 100%; }

    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 14px 5px 10px;
        background: var(--accent-light);
        border: 1px solid rgba(200,75,47,0.3);
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 500;
        color: #e8714f;
        margin-bottom: 24px;
        letter-spacing: 0.02em;
        opacity: 0;
        animation: fadeUp 0.6s var(--transition) 0.1s forwards;
    }

    .hero-eyebrow i { font-size: 14px; }

    .hero-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.6rem, 6vw, 4.2rem);
        font-weight: 700;
        line-height: 1.1;
        letter-spacing: -0.03em;
        color: #fff;
        margin-bottom: 22px;
        opacity: 0;
        animation: fadeUp 0.7s var(--transition) 0.2s forwards;
    }

    .hero-title em { font-style: italic; color: #e8714f; }

    .hero-subtitle {
        font-size: clamp(0.95rem, 2vw, 1.1rem);
        color: var(--text-secondary);
        line-height: 1.75;
        max-width: 560px;
        margin-bottom: 38px;
        font-weight: 300;
        opacity: 0;
        animation: fadeUp 0.7s var(--transition) 0.3s forwards;
    }

    .hero-actions {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        opacity: 0;
        animation: fadeUp 0.7s var(--transition) 0.4s forwards;
    }

    .hero-stats {
        display: flex;
        align-items: center;
        gap: 36px;
        margin-top: 64px;
        padding-top: 36px;
        border-top: 1px solid var(--glass-border);
        flex-wrap: wrap;
        opacity: 0;
        animation: fadeUp 0.7s var(--transition) 0.55s forwards;
    }

    .hero-stat-val {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        color: #fff;
        line-height: 1;
        letter-spacing: -0.03em;
    }

    .hero-stat-lbl { font-size: 0.78rem; color: var(--text-muted); margin-top: 4px; }
    .stat-divider { width: 1px; height: 40px; background: var(--glass-border); }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .reveal {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.6s var(--transition), transform 0.6s var(--transition);
    }

    .reveal.visible { opacity: 1; transform: translateY(0); }
    .reveal-delay-1 { transition-delay: 0.1s; }
    .reveal-delay-2 { transition-delay: 0.2s; }
    .reveal-delay-3 { transition-delay: 0.3s; }
    .reveal-delay-4 { transition-delay: 0.4s; }
    .reveal-delay-5 { transition-delay: 0.5s; }
    .reveal-delay-6 { transition-delay: 0.6s; }

    .section-pad { padding: 96px 5%; }

    .section-label {
        font-size: 0.72rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #e8714f;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.8rem, 3.5vw, 2.6rem);
        font-weight: 700;
        letter-spacing: -0.03em;
        color: #fff;
        line-height: 1.15;
        margin-bottom: 16px;
    }

    .section-sub {
        font-size: 0.95rem;
        color: var(--text-secondary);
        line-height: 1.75;
        max-width: 520px;
        font-weight: 300;
    }

    .features-bg { background: rgba(10,8,6,0.5); }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 56px;
    }

    .feat-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 14px;
        padding: 28px 26px 26px;
        transition: background 0.25s, border-color 0.25s, transform 0.25s var(--transition);
    }

    .feat-card:hover {
        background: rgba(255,255,255,0.09);
        border-color: rgba(255,255,255,0.18);
        transform: translateY(-4px);
    }

    .feat-icon {
        width: 44px; height: 44px;
        background: var(--accent-light);
        border: 1px solid rgba(200,75,47,0.25);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #e8714f;
        margin-bottom: 18px;
        transition: transform 0.2s var(--transition);
    }

    .feat-card:hover .feat-icon { transform: scale(1.1) rotate(-6deg); }
    .feat-title { font-size: 0.95rem; font-weight: 600; color: #fff; margin-bottom: 8px; letter-spacing: -0.01em; }
    .feat-desc { font-size: 0.83rem; color: var(--text-secondary); line-height: 1.65; font-weight: 300; }

    .how-wrap {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
        margin-top: 56px;
    }

    .steps-list { display: flex; flex-direction: column; gap: 0; }

    .step-item {
        display: flex;
        gap: 20px;
        position: relative;
        padding-bottom: 32px;
    }

    .step-item:last-child { padding-bottom: 0; }

    .step-item:not(:last-child)::before {
        content: '';
        position: absolute;
        left: 19px; top: 40px; bottom: 0;
        width: 1px;
        background: var(--glass-border);
    }

    .step-num {
        width: 40px; height: 40px;
        min-width: 40px;
        border-radius: 50%;
        border: 1.5px solid rgba(200,75,47,0.4);
        background: var(--accent-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.82rem;
        font-weight: 600;
        color: #e8714f;
        z-index: 1;
        transition: background 0.2s, border-color 0.2s, transform 0.2s var(--transition);
    }

    .step-item:hover .step-num {
        background: rgba(200,75,47,0.22);
        border-color: rgba(200,75,47,0.7);
        transform: scale(1.08);
    }

    .step-body { padding-top: 8px; }
    .step-title { font-size: 0.95rem; font-weight: 600; color: #fff; margin-bottom: 6px; }
    .step-desc { font-size: 0.83rem; color: var(--text-secondary); line-height: 1.65; font-weight: 300; }

    .visual-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        overflow: hidden;
    }

    .vc-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--glass-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .vc-dots { display: flex; gap: 6px; }
    .vc-dot { width: 10px; height: 10px; border-radius: 50%; }
    .vc-dot:nth-child(1) { background: #ef4444; }
    .vc-dot:nth-child(2) { background: #f59e0b; }
    .vc-dot:nth-child(3) { background: #22c55e; }
    .vc-label { font-size: 0.74rem; color: var(--text-muted); font-family: monospace; }
    .vc-body { padding: 20px; }

    .event-preview { display: flex; flex-direction: column; gap: 10px; }

    .ep-card {
        background: rgba(255,255,255,0.05);
        border: 1px solid var(--glass-border);
        border-radius: 10px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: background 0.2s, transform 0.2s var(--transition);
        text-decoration: none;
    }

    .ep-card:hover { background: rgba(255,255,255,0.09); transform: translateX(4px); }

    .ep-date {
        min-width: 44px;
        text-align: center;
        background: var(--accent-light);
        border-radius: 8px;
        padding: 6px 4px;
    }

    .ep-month { font-size: 0.62rem; text-transform: uppercase; letter-spacing: 0.1em; color: #e8714f; }
    .ep-day { font-size: 1.2rem; font-weight: 700; color: #e8714f; line-height: 1.1; }
    .ep-info { flex: 1; min-width: 0; }
    .ep-name { font-size: 0.84rem; font-weight: 500; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .ep-meta { font-size: 0.74rem; color: var(--text-muted); margin-top: 2px; }

    .ep-badge {
        font-size: 0.68rem;
        padding: 3px 8px;
        border-radius: 20px;
        font-weight: 500;
        white-space: nowrap;
    }

    .ep-badge.live { background: rgba(34,197,94,0.15); color: #86efac; }
    .ep-badge.open { background: rgba(251,191,36,0.15); color: #fde68a; }
    .ep-badge.soon { background: rgba(147,197,253,0.15); color: #93c5fd; }
    .ep-badge.full { background: rgba(239,68,68,0.15); color: #fca5a5; }

    .ep-empty {
        text-align: center;
        padding: 24px 16px;
        color: var(--text-muted);
        font-size: 0.82rem;
    }

    .categories-section { padding: 96px 5%; }

    .cat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-top: 52px;
    }

    .cat-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        padding: 24px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.25s var(--transition);
        text-decoration: none;
        display: block;
    }

    .cat-card:hover {
        background: rgba(255,255,255,0.1);
        border-color: rgba(255,255,255,0.2);
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.3);
    }

    .cat-icon { font-size: 28px; margin-bottom: 12px; color: #e8714f; display: block; transition: transform 0.2s var(--transition); }
    .cat-card:hover .cat-icon { transform: scale(1.15); }
    .cat-name { font-size: 0.88rem; font-weight: 500; color: #fff; margin-bottom: 4px; }
    .cat-count { font-size: 0.74rem; color: var(--text-muted); }

    .reviews-section { padding: 96px 5%; background: rgba(0,0,0,0.2); }

    .reviews-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 52px;
        flex-wrap: wrap;
    }

    .overall-score { text-align: right; }

    .score-num {
        font-family: 'Playfair Display', serif;
        font-size: 3.5rem;
        font-weight: 700;
        color: #fff;
        line-height: 1;
        letter-spacing: -0.04em;
    }

    .score-stars { display: flex; gap: 4px; align-items: center; justify-content: flex-end; margin: 6px 0 4px; }
    .score-stars i { font-size: 16px; color: #fbbf24; }
    .score-total { font-size: 0.78rem; color: var(--text-muted); }

    .reviews-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .review-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 14px;
        padding: 26px 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        transition: background 0.2s, transform 0.25s var(--transition);
    }

    .review-card:hover { background: rgba(255,255,255,0.09); transform: translateY(-3px); }

    .review-card.featured {
        border-color: rgba(200,75,47,0.35);
        background: rgba(200,75,47,0.07);
    }

    .rc-stars { display: flex; gap: 3px; }
    .rc-stars i { font-size: 14px; color: #fbbf24; }

    .rc-quote {
        font-size: 0.87rem;
        color: rgba(255,255,255,0.82);
        line-height: 1.7;
        font-style: italic;
        font-family: 'Playfair Display', serif;
        flex: 1;
    }

    .rc-author { display: flex; align-items: center; gap: 12px; }

    .rc-avatar-img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
        border: 2px solid rgba(255,255,255,0.15);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .rc-name { font-size: 0.84rem; font-weight: 500; color: #fff; }
    .rc-role { font-size: 0.74rem; color: var(--text-muted); margin-top: 1px; }

    .rc-verified {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 0.7rem;
        color: #86efac;
    }

    .rc-verified i { font-size: 12px; }

    .cta-section { padding: 96px 5%; text-align: center; }
    .cta-inner { max-width: 620px; margin: 0 auto; }

    .cta-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        letter-spacing: -0.03em;
        color: #fff;
        line-height: 1.15;
        margin-bottom: 18px;
    }

    .cta-title em { font-style: italic; color: #e8714f; }

    .cta-sub {
        font-size: 0.95rem;
        color: var(--text-secondary);
        line-height: 1.75;
        margin-bottom: 36px;
        font-weight: 300;
    }

    .cta-actions { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }

    .cta-note {
        margin-top: 18px;
        font-size: 0.78rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .cta-note i { font-size: 13px; color: #86efac; }

    .btn-ghost {
        padding: 8px 18px;
        border: 1.5px solid var(--glass-border);
        border-radius: 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.84rem;
        color: rgba(255,255,255,0.7);
        background: none;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s var(--transition);
        display: inline-flex;
        align-items: center;
    }

    .btn-ghost:hover { border-color: rgba(255,255,255,0.35); color: #fff; }

    .btn-primary {
        padding: 8px 20px;
        background: var(--accent);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.84rem;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s, transform 0.15s var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-primary:hover { background: var(--accent-dark); transform: translateY(-1px); }
    .btn-primary:active { transform: translateY(0); }
    .btn-primary-lg { padding: 14px 32px; font-size: 0.95rem; border-radius: 10px; gap: 8px; }
    .btn-ghost-lg { padding: 14px 28px; font-size: 0.95rem; border-radius: 10px; }

    footer {
        border-top: 1px solid var(--glass-border);
        padding: 64px 5% 0;
    }

    .footer-top {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr;
        gap: 48px;
        padding-bottom: 52px;
    }

    .footer-brand-desc {
        font-size: 0.83rem;
        color: var(--text-secondary);
        line-height: 1.7;
        margin-top: 14px;
        font-weight: 300;
        max-width: 260px;
    }

    .footer-social-row { display: flex; gap: 8px; margin-top: 20px; }

    .social-btn {
        width: 34px; height: 34px;
        border-radius: 8px;
        border: 1px solid var(--glass-border);
        background: none;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        font-size: 15px;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s var(--transition);
    }

    .social-btn:hover {
        border-color: rgba(200,75,47,0.5);
        color: #e8714f;
        transform: translateY(-2px);
    }

    .footer-col-title {
        font-size: 0.78rem;
        font-weight: 600;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 18px;
    }

    .footer-links { list-style: none; display: flex; flex-direction: column; gap: 10px; }

    .footer-links a {
        font-size: 0.83rem;
        color: var(--text-secondary);
        text-decoration: none;
        transition: color 0.15s, padding-left 0.15s;
        font-weight: 300;
        display: inline-block;
    }

    .footer-links a:hover { color: #fff; padding-left: 4px; }

    .footer-mid {
        border-top: 1px solid var(--glass-border);
        padding: 28px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .footer-badges { display: flex; gap: 10px; flex-wrap: wrap; }

    .footer-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        font-size: 0.73rem;
        color: var(--text-muted);
    }

    .footer-badge i { font-size: 12px; color: #86efac; }

    .footer-bottom {
        border-top: 1px solid var(--glass-border);
        padding: 20px 0 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .footer-copy { font-size: 0.78rem; color: var(--text-muted); }
    .footer-legal { display: flex; gap: 20px; }

    .footer-legal a {
        font-size: 0.75rem;
        color: var(--text-muted);
        text-decoration: none;
        transition: color 0.15s;
    }

    .footer-legal a:hover { color: var(--text-secondary); }

    .divider-line { height: 1px; background: var(--glass-border); margin: 0 5%; }

    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.7);
        backdrop-filter: blur(6px);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s var(--transition);
    }

    .modal-overlay.open { opacity: 1; pointer-events: all; }

    .modal-box {
        background: #141210;
        border: 1px solid var(--glass-border);
        border-radius: 18px;
        padding: 36px 32px 28px;
        max-width: 400px;
        width: 100%;
        transform: scale(0.93) translateY(12px);
        transition: transform 0.28s var(--transition);
        position: relative;
    }

    .modal-overlay.open .modal-box { transform: scale(1) translateY(0); }

    .modal-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        background: rgba(200,75,47,0.12);
        border: 1px solid rgba(200,75,47,0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #e8714f;
        margin-bottom: 20px;
    }

    .modal-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.35rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 8px;
        letter-spacing: -0.02em;
    }

    .modal-desc {
        font-size: 0.87rem;
        color: var(--text-secondary);
        line-height: 1.65;
        margin-bottom: 28px;
        font-weight: 300;
    }

    .modal-actions { display: flex; gap: 10px; }

    .modal-cancel {
        flex: 1;
        padding: 11px 16px;
        border: 1.5px solid var(--glass-border);
        border-radius: 9px;
        background: none;
        color: rgba(255,255,255,0.65);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.15s;
    }

    .modal-cancel:hover { border-color: rgba(255,255,255,0.3); color: #fff; }

    .modal-confirm {
        flex: 1;
        padding: 11px 16px;
        background: var(--accent);
        border: none;
        border-radius: 9px;
        color: #fff;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.15s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .modal-confirm:hover { background: var(--accent-dark); }

    .modal-close-x {
        position: absolute;
        top: 16px; right: 16px;
        width: 32px; height: 32px;
        border-radius: 8px;
        background: none;
        border: 1px solid var(--glass-border);
        color: var(--text-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.15s;
    }

    .modal-close-x:hover { background: var(--glass); color: #fff; }

    .toast-stack {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 2000;
        display: flex;
        flex-direction: column;
        gap: 10px;
        pointer-events: none;
    }

    .toast {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 18px;
        background: #1a1715;
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        min-width: 280px;
        max-width: 360px;
        pointer-events: all;
        transform: translateX(110%);
        opacity: 0;
        transition: transform 0.35s var(--transition), opacity 0.35s var(--transition);
        backdrop-filter: blur(16px);
        position: relative;
        overflow: hidden;
    }

    .toast.show { transform: translateX(0); opacity: 1; }
    .toast.hide { transform: translateX(110%); opacity: 0; }

    .toast-icon-wrap {
        width: 34px; height: 34px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .toast-icon-wrap.success { background: rgba(34,197,94,0.15); color: #86efac; }
    .toast-icon-wrap.error { background: rgba(239,68,68,0.15); color: #fca5a5; }
    .toast-icon-wrap.info { background: var(--accent-light); color: #e8714f; }

    .toast-body { flex: 1; min-width: 0; }
    .toast-title { font-size: 0.85rem; font-weight: 600; color: #fff; margin-bottom: 2px; }
    .toast-msg { font-size: 0.78rem; color: var(--text-secondary); line-height: 1.45; }

    .toast-close {
        background: none; border: none; color: var(--text-muted);
        cursor: pointer; font-size: 13px; padding: 2px;
        line-height: 1; transition: color 0.15s;
        align-self: flex-start;
        flex-shrink: 0;
    }

    .toast-close:hover { color: #fff; }

    .toast-progress {
        position: absolute;
        bottom: 0; left: 0;
        height: 2px;
        background: var(--accent);
        border-radius: 0 0 12px 12px;
        width: 100%;
        transform-origin: left;
        animation: toastBar 4s linear forwards;
    }

    @keyframes toastBar {
        from { transform: scaleX(1); }
        to { transform: scaleX(0); }
    }

    @media (max-width: 900px) {
        nav { grid-template-columns: 1fr auto; }
        .nav-links { display: none; }
        .nav-right { display: none; }
        .hamburger { display: flex; }
        .features-grid { grid-template-columns: repeat(2, 1fr); }
        .how-wrap { grid-template-columns: 1fr; gap: 48px; }
        .cat-grid { grid-template-columns: repeat(2, 1fr); }
        .reviews-grid { grid-template-columns: 1fr 1fr; }
        .footer-top { grid-template-columns: 1fr 1fr; gap: 36px; }
    }

    @media (max-width: 600px) {
        nav { grid-template-columns: 1fr auto; padding: 0 4%; }
        .hero { padding: 110px 4% 64px; }
        .features-grid { grid-template-columns: 1fr; }
        .cat-grid { grid-template-columns: repeat(2, 1fr); }
        .section-pad { padding: 72px 4%; }
        .reviews-section { padding: 72px 4%; }
        .categories-section { padding: 72px 4%; }
        .cta-section { padding: 72px 4%; }
        .footer-top { grid-template-columns: 1fr; gap: 28px; }
        .footer-mid, .footer-bottom { flex-direction: column; align-items: flex-start; }
        .hero-stats { gap: 20px; }
        .reviews-header { flex-direction: column; align-items: flex-start; }
        .overall-score { text-align: left; }
        .score-stars { justify-content: flex-start; }
        .reviews-grid { grid-template-columns: 1fr; }
        .toast-stack { right: 12px; left: 12px; }
        .toast { min-width: unset; max-width: 100%; }
        .modal-box { padding: 28px 20px 22px; }
        .modal-actions { flex-direction: column; }
        footer { padding-top: 52px; }
        .divider-line { margin: 0 4%; }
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
            <li><a href="/landing" class="active">Home</a></li>
            <li><a href="/events">Events</a></li>
            <li><a href="/contacts">Contacts</a></li>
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
        <a href="/landing" onclick="closeMobNav()"><i class="bi bi-house"></i> Home</a>
        <a href="/events" onclick="closeMobNav()"><i class="bi bi-calendar3"></i> Events</a>
        <a href="/contacts" onclick="closeMobNav()"><i class="bi bi-envelope"></i> Contacts</a>
        <div class="mob-nav-divider"></div>
        <button class="mob-logout" onclick="closeMobNav(); openLogoutModal();">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </div>

    <section class="hero" id="hero">
        <div class="hero-inner">
            <div class="hero-eyebrow">
                <i class="bi bi-stars"></i>
                The smarter way to discover &amp; manage events
            </div>
            <h1 class="hero-title">
                Every great moment<br>
                starts with <em>gathering</em><br>
                the right people.
            </h1>
            <p class="hero-subtitle">
                GatherLy is your all-in-one event platform — discover concerts, conferences, workshops, and community meetups, or create and manage your own with ease.
            </p>
            <div class="hero-actions">
                <a href="/events" class="btn-primary btn-primary-lg">
                    <i class="bi bi-calendar-plus"></i> Browse events
                </a>
                <a href="#how-it-works" class="btn-ghost btn-ghost-lg">
                    See how it works
                </a>
            </div>
            <div class="hero-stats">
                <div>
                    <div class="hero-stat-val">{{ $totalEvents }}+</div>
                    <div class="hero-stat-lbl">Events hosted</div>
                </div>
                <div class="stat-divider"></div>
                <div>
                    <div class="hero-stat-val">500+</div>
                    <div class="hero-stat-lbl">Registered Attendees</div>
                </div>
                <div class="stat-divider"></div>
                <div>
                    <div class="hero-stat-val">98%</div>
                    <div class="hero-stat-lbl">Organizer satisfaction</div>
                </div>
                <div class="stat-divider"></div>
                <div>
                    <div class="hero-stat-val">10+</div>
                    <div class="hero-stat-lbl">Cities And Municipalities Covered</div>
                </div>
            </div>
        </div>
    </section>

    <div class="divider-line"></div>

    <section class="section-pad features-bg" id="features">
        <div class="reveal"><div class="section-label">Why GatherLy</div></div>
        <h2 class="section-title reveal reveal-delay-1">Everything you need<br>to run unforgettable events.</h2>
        <p class="section-sub reveal reveal-delay-2">From intimate workshops to large-scale conferences — our platform gives organizers and attendees everything they need in one place.</p>
        <div class="features-grid">
            <div class="feat-card reveal reveal-delay-1">
                <div class="feat-icon"><i class="bi bi-search-heart"></i></div>
                <div class="feat-title">Smart event discovery</div>
                <p class="feat-desc">Find events tailored to your interests, location, and availability with intelligent filters and personalized recommendations.</p>
            </div>
            <div class="feat-card reveal reveal-delay-2">
                <div class="feat-icon"><i class="bi bi-ticket-perforated"></i></div>
                <div class="feat-title">Instant ticketing</div>
                <p class="feat-desc">Register for events in seconds. Receive digital tickets, reminders, and real-time updates all in one dashboard.</p>
            </div>
            <div class="feat-card reveal reveal-delay-3">
                <div class="feat-icon"><i class="bi bi-bar-chart-line"></i></div>
                <div class="feat-title">Organizer analytics</div>
                <p class="feat-desc">Track registrations, attendance rates, and engagement metrics with a real-time dashboard built for event organizers.</p>
            </div>
            <div class="feat-card reveal reveal-delay-4">
                <div class="feat-icon"><i class="bi bi-people"></i></div>
                <div class="feat-title">Team collaboration</div>
                <p class="feat-desc">Manage co-organizers, volunteers, and staff with role-based permissions and an integrated communication hub.</p>
            </div>
            <div class="feat-card reveal reveal-delay-5">
                <div class="feat-icon"><i class="bi bi-broadcast"></i></div>
                <div class="feat-title">Hybrid event support</div>
                <p class="feat-desc">Host in-person, virtual, or hybrid events with built-in live-streaming links, check-in tools, and capacity management.</p>
            </div>
            <div class="feat-card reveal reveal-delay-6">
                <div class="feat-icon"><i class="bi bi-shield-check"></i></div>
                <div class="feat-title">Secure &amp; reliable</div>
                <p class="feat-desc">Enterprise-grade security, encrypted attendee data, and 99.9% uptime — so your event never misses a beat.</p>
            </div>
        </div>
    </section>

    <div class="divider-line"></div>

    <section class="section-pad" id="how-it-works">
        <div class="how-wrap">
            <div>
                <div class="reveal"><div class="section-label">How it works</div></div>
                <h2 class="section-title reveal reveal-delay-1">From idea to<br>sold-out event<br>in minutes.</h2>
                <p class="section-sub reveal reveal-delay-2" style="margin-bottom:0;">GatherLy streamlines every step — so you spend less time managing logistics and more time creating memorable experiences.</p>
                <div class="steps-list" style="margin-top:40px;">
                    <div class="step-item reveal reveal-delay-1">
                        <div class="step-num">01</div>
                        <div class="step-body">
                            <div class="step-title">Create your event listing</div>
                            <p class="step-desc">Add your event name, date, venue, description, and ticket capacity in a clean, guided form — no technical knowledge needed.</p>
                        </div>
                    </div>
                    <div class="step-item reveal reveal-delay-2">
                        <div class="step-num">02</div>
                        <div class="step-body">
                            <div class="step-title">Publish &amp; promote</div>
                            <p class="step-desc">Go live instantly. Your event appears across GatherLy's discovery feed and is shareable via link, QR code, or social media.</p>
                        </div>
                    </div>
                    <div class="step-item reveal reveal-delay-3">
                        <div class="step-num">03</div>
                        <div class="step-body">
                            <div class="step-title">Manage registrations</div>
                            <p class="step-desc">Watch sign-ups roll in through your dashboard. Approve attendees, send announcements, and track capacity in real time.</p>
                        </div>
                    </div>
                    <div class="step-item reveal reveal-delay-4">
                        <div class="step-num">04</div>
                        <div class="step-body">
                            <div class="step-title">Host &amp; collect insights</div>
                            <p class="step-desc">Run your event with confidence. After it wraps, access attendance reports, feedback scores, and engagement data.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="visual-card reveal reveal-delay-3">
                <div class="vc-header">
                    <div class="vc-dots">
                        <div class="vc-dot"></div>
                        <div class="vc-dot"></div>
                        <div class="vc-dot"></div>
                    </div>
                    <span class="vc-label">gatherly.app / events</span>
                </div>
                <div class="vc-body">
                    <div style="font-size:0.74rem;color:var(--text-muted);margin-bottom:12px;text-transform:uppercase;letter-spacing:0.08em;">Upcoming events</div>
                    <div class="event-preview">
                        @forelse($upcomingEvents as $ev)
                            @php
                                $evDate = \Carbon\Carbon::parse($ev['date']);
                                $badgeClass = match($ev['status']) {
                                    'live'  => 'live',
                                    'open'  => 'open',
                                    'full'  => 'full',
                                    default => 'soon',
                                };
                                $badgeLabel = match($ev['status']) {
                                    'live'  => '● Live',
                                    'open'  => 'Reg. open',
                                    'full'  => 'Full',
                                    default => 'Coming soon',
                                };
                            @endphp
                            <a href="/events" class="ep-card">
                                <div class="ep-date">
                                    <div class="ep-month">{{ $evDate->format('M') }}</div>
                                    <div class="ep-day">{{ $evDate->format('d') }}</div>
                                </div>
                                <div class="ep-info">
                                    <div class="ep-name">{{ $ev['title'] }}</div>
                                    <div class="ep-meta">
                                        <i class="bi bi-clock"></i> {{ $ev['time'] }}
                                        &nbsp;·&nbsp;
                                        <i class="bi bi-geo-alt"></i> {{ $ev['venue'] }}
                                    </div>
                                </div>
                                <span class="ep-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                            </a>
                        @empty
                            <div class="ep-empty">
                                <i class="bi bi-calendar-x" style="font-size:1.5rem;display:block;margin-bottom:8px;opacity:0.4;"></i>
                                No upcoming events yet.<br>
                                <a href="/events" style="color:#e8714f;text-decoration:none;margin-top:6px;display:inline-block;">
                                    Create the first one →
                                </a>
                            </div>
                        @endforelse
                    </div>
                    <div style="margin-top:16px;text-align:center;">
                        <a href="/events" style="font-size:0.78rem;color:#e8714f;text-decoration:none;display:inline-flex;align-items:center;gap:4px;">
                            View all events <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <div class="divider-line"></div>

    <section class="categories-section" id="categories">
        <div style="text-align:center;">
            <div class="reveal"><div class="section-label" style="text-align:center;">Browse by category</div></div>
            <h2 class="section-title reveal reveal-delay-1">Find your kind of event.</h2>
            <p class="section-sub reveal reveal-delay-2" style="margin:0 auto;">Whatever you're into — there's a GatherLy event for it.</p>
        </div>
        <div class="cat-grid">
            <a href="/events?category=music" class="cat-card reveal reveal-delay-1">
                <i class="bi bi-music-note-beamed cat-icon"></i>
                <div class="cat-name">Music &amp; Concerts</div>
                <div class="cat-count">{{ $categoryCounts['music'] }} {{ $categoryCounts['music'] === 1 ? 'event' : 'events' }}</div>
            </a>
            <a href="/events?category=tech" class="cat-card reveal reveal-delay-2">
                <i class="bi bi-cpu cat-icon"></i>
                <div class="cat-name">Tech &amp; Innovation</div>
                <div class="cat-count">{{ $categoryCounts['tech'] }} {{ $categoryCounts['tech'] === 1 ? 'event' : 'events' }}</div>
            </a>
            <a href="/events?category=arts" class="cat-card reveal reveal-delay-3">
                <i class="bi bi-palette cat-icon"></i>
                <div class="cat-name">Arts &amp; Culture</div>
                <div class="cat-count">{{ $categoryCounts['arts'] }} {{ $categoryCounts['arts'] === 1 ? 'event' : 'events' }}</div>
            </a>
            <a href="/events?category=food" class="cat-card reveal reveal-delay-4">
                <i class="bi bi-cup-hot cat-icon"></i>
                <div class="cat-name">Food &amp; Drinks</div>
                <div class="cat-count">{{ $categoryCounts['food'] }} {{ $categoryCounts['food'] === 1 ? 'event' : 'events' }}</div>
            </a>
            <a href="/events?category=business" class="cat-card reveal reveal-delay-1">
                <i class="bi bi-briefcase cat-icon"></i>
                <div class="cat-name">Business &amp; Networking</div>
                <div class="cat-count">{{ $categoryCounts['business'] }} {{ $categoryCounts['business'] === 1 ? 'event' : 'events' }}</div>
            </a>
            <a href="/events?category=wellness" class="cat-card reveal reveal-delay-2">
                <i class="bi bi-heart-pulse cat-icon"></i>
                <div class="cat-name">Health &amp; Wellness</div>
                <div class="cat-count">{{ $categoryCounts['wellness'] }} {{ $categoryCounts['wellness'] === 1 ? 'event' : 'events' }}</div>
            </a>
            <a href="/events?category=sports" class="cat-card reveal reveal-delay-3">
                <i class="bi bi-bicycle cat-icon"></i>
                <div class="cat-name">Sports &amp; Fitness</div>
                <div class="cat-count">{{ $categoryCounts['sports'] }} {{ $categoryCounts['sports'] === 1 ? 'event' : 'events' }}</div>
            </a>
            <a href="/events" class="cat-card reveal reveal-delay-4">
                <i class="bi bi-grid cat-icon"></i>
                <div class="cat-name">All Categories</div>
                <div class="cat-count">{{ $totalEvents }} {{ $totalEvents === 1 ? 'event' : 'events' }}</div>
            </a>
        </div>
    </section>

    <div class="divider-line"></div>

    <section class="reviews-section" id="reviews">
        <div class="reviews-header">
            <div>
                <div class="reveal"><div class="section-label">Trusted by thousands</div></div>
                <h2 class="section-title reveal reveal-delay-1">What organizers &amp;<br>attendees are saying.</h2>
            </div>
            <div class="overall-score reveal reveal-delay-2">
                <div class="score-num">4.9</div>
                <div class="score-stars">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <div class="score-total">Based on 3,840 reviews</div>
            </div>
        </div>
        <div class="reviews-grid">
            <div class="review-card featured reveal reveal-delay-1">
                <div class="rc-stars">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p class="rc-quote">"The platform made organizing our school event in San Pedro Laguna much easier. Registration and attendance tracking were smooth, and everything felt well-organized from start to finish."</p>
                <div class="rc-author">
                    <img class="rc-avatar-img" src="/images/zyra.jpg" alt="Zyra Casero">
                    <div>
                        <div class="rc-name">Zyra Casero</div>
                        <div class="rc-role">Event Attendee · San Pedro, Laguna</div>
                    </div>
                    <div class="rc-verified"><i class="bi bi-patch-check-fill"></i> Verified</div>
                </div>
            </div>
            <div class="review-card reveal reveal-delay-2">
                <div class="rc-stars">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p class="rc-quote">"We use this for our community events in Biñan. It helps us manage attendees easily and makes event coordination more organized compared to manual registration."</p>
                <div class="rc-author">
                    <img class="rc-avatar-img" src="/images/jen.jpg" alt="Jenalyn Robles">
                    <div>
                        <div class="rc-name">Jenalyn Robles</div>
                        <div class="rc-role">Community Organizer · Biñan, Laguna</div>
                    </div>
                    <div class="rc-verified"><i class="bi bi-patch-check-fill"></i> Verified</div>
                </div>
            </div>
            <div class="review-card reveal reveal-delay-3">
                <div class="rc-stars">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                </div>
                <p class="rc-quote">"As a student organizer in GMA Cavite, this platform made it much easier to handle event registrations compared to spreadsheets and forms."</p>
                <div class="rc-author">
                    <img class="rc-avatar-img" src="/images/diego.jpg" alt="Louise Diego Anover">
                    <div>
                        <div class="rc-name">Louise Diego Añover</div>
                        <div class="rc-role">Student Organizer · GMA, Cavite</div>
                    </div>
                    <div class="rc-verified"><i class="bi bi-patch-check-fill"></i> Verified</div>
                </div>
            </div>
            <div class="review-card reveal reveal-delay-4">
                <div class="rc-stars">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p class="rc-quote">"We hosted a small tech meetup in Biñan Laguna, and everything from event setup to attendee tracking was simple and efficient."</p>
                <div class="rc-author">
                    <img class="rc-avatar-img" src="/images/phiona.jpg" alt="Phiona Pedida">
                    <div>
                        <div class="rc-name">Phiona Pedida</div>
                        <div class="rc-role">Tech Organizer · Biñan, Laguna</div>
                    </div>
                    <div class="rc-verified"><i class="bi bi-patch-check-fill"></i> Verified</div>
                </div>
            </div>
            <div class="review-card reveal reveal-delay-5">
                <div class="rc-stars">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p class="rc-quote">"For our school organization in Carmona, the check-in system was very efficient. It helped reduce long lines during the event."</p>
                <div class="rc-author">
                    <img class="rc-avatar-img" src="/images/mark.jpg" alt="Jaymark Notado">
                    <div>
                        <div class="rc-name">Jaymark Notado</div>
                        <div class="rc-role">Student Leader · Carmona, Cavite</div>
                    </div>
                    <div class="rc-verified"><i class="bi bi-patch-check-fill"></i> Verified</div>
                </div>
            </div>
            <div class="review-card reveal reveal-delay-6">
                <div class="rc-stars">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                </div>
                <p class="rc-quote">"I like how easy it is to discover nearby events in Biñan. The interface is clean and updates are always accurate."</p>
                <div class="rc-author">
                    <img class="rc-avatar-img" src="/images/isha.jpg" alt="Khrisha Vanguardia">
                    <div>
                        <div class="rc-name">Khrisha Vanguardia</div>
                        <div class="rc-role">Event Attendee · Biñan, Laguna</div>
                    </div>
                    <div class="rc-verified"><i class="bi bi-patch-check-fill"></i> Verified</div>
                </div>
            </div>
        </div>
    </section>

    <div class="divider-line"></div>

    <section class="cta-section">
        <div class="cta-inner">
            <div class="reveal"><div class="section-label" style="text-align:center;">Get started today</div></div>
            <h2 class="cta-title reveal reveal-delay-1">Your next great event<br>is one click <em>away.</em></h2>
            <p class="cta-sub reveal reveal-delay-2">Join thousands of organizers and attendees who trust GatherLy to make every gathering count. Free to start — no credit card required.</p>
            <div class="cta-actions reveal reveal-delay-3">
                <a href="/events" class="btn-primary btn-primary-lg">
                    <i class="bi bi-compass"></i> Explore Events
                </a>
                <a href="/contacts" class="btn-ghost btn-ghost-lg">
                    <i class="bi bi-envelope"></i> Contact Us
                </a>
            </div>
            <div class="cta-note reveal reveal-delay-4">
                <i class="bi bi-check-circle-fill"></i>
                Free forever for attendees &nbsp;·&nbsp;
                <i class="bi bi-check-circle-fill"></i>
                Organizer plan from ₱0/month
            </div>
        </div>
    </section>

    <footer id="contact">
        <div class="footer-top">
            <div>
                <a href="/landing" class="nav-brand">
                    <div class="nav-logo"><i class="bi bi-calendar-event-fill"></i></div>
                    <span class="nav-wordmark">Gather<span>Ly</span></span>
                </a>
                <p class="footer-brand-desc">The modern event platform for organizers, attendees, and communities across the Philippines and beyond.</p>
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
                    <li><a href="/contact">Contact</a></li>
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
        <button class="modal-close-x" onclick="closeLogoutModal()" aria-label="Close"><i class="bi bi-x-lg"></i></button>
        <div class="modal-icon"><i class="bi bi-box-arrow-right"></i></div>
        <div class="modal-title">Sign out of GatherLy?</div>
        <p class="modal-desc">You'll be returned to the login page. Any unsaved changes will be lost.</p>
        <div class="modal-actions">
            <button class="modal-cancel" onclick="closeLogoutModal()">Stay logged in</button>
            <form method="POST" action="/logout" style="flex:1;">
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
        var id = 'toast-' + Date.now();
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

    document.querySelectorAll('a[href^="#"]').forEach(function(a) {
        a.addEventListener('click', function(e) {
            var target = document.querySelector(a.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
                closeMobNav();
            }
        });
    });

    var revealObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.reveal').forEach(function(el) {
        revealObserver.observe(el);
    });

    var navLinks = document.querySelectorAll('.nav-links a');
    var sections = document.querySelectorAll('section[id], footer[id]');

    window.addEventListener('scroll', function() {
        var current = '';
        sections.forEach(function(s) {
            if (window.scrollY >= s.offsetTop - 100) current = s.id;
        });
        navLinks.forEach(function(a) {
            a.classList.remove('active');
            if (a.getAttribute('href') === '#' + current) a.classList.add('active');
        });
    }, { passive: true });

    @if(session('login_success'))
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            showToast('success', '{{ session("login_success") }}', 'Glad to have you back on GatherLy!', 5000);
        }, 100);
    });
    @endif

    @if(session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            showToast('success', 'Success', '{{ session("success") }}', 4500);
        }, 100);
    });
    @endif
</script>

@endsection