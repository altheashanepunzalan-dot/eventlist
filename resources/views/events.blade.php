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

    .btn-create {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 20px;
        background: var(--accent);
        color: #fff;
        border: none;
        border-radius: 9px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s, transform 0.15s var(--transition);
    }

    .btn-create:hover { background: var(--accent-dark); transform: translateY(-1px); }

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
        justify-self: end;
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
    }

    .mob-nav.open { display: flex; }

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

    .view { display: none; }
    .view.active { display: block; }

    .events-header { padding: calc(var(--nav-h) + 48px) 5% 0; }

    .events-header-inner {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        padding-bottom: 32px;
        border-bottom: 1px solid var(--glass-border);
    }

    .page-eyebrow {
        font-size: 0.72rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #e8714f;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.8rem, 3.5vw, 2.4rem);
        font-weight: 700;
        letter-spacing: -0.03em;
        color: #fff;
        line-height: 1.15;
    }

    .page-title em { font-style: italic; color: #e8714f; }

    .header-meta { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }

    .result-count { font-size: 0.84rem; color: var(--text-muted); }
    .result-count strong { color: var(--text-secondary); font-weight: 500; }

    .controls-row {
        padding: 24px 5%;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .search-wrap {
        position: relative;
        flex: 1;
        min-width: 220px;
        max-width: 380px;
    }

    .search-wrap i {
        position: absolute;
        left: 13px; top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 16px;
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 9px;
        color: #fff;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.86rem;
        padding: 10px 14px 10px 38px;
        outline: none;
        transition: border-color 0.2s, background 0.2s;
    }

    .search-input::placeholder { color: var(--text-muted); }
    .search-input:focus { border-color: rgba(200,75,47,0.5); background: rgba(255,255,255,0.09); }

    .filter-group { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

    .filter-btn {
        padding: 8px 16px;
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        background: none;
        color: var(--text-secondary);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.18s var(--transition);
        white-space: nowrap;
    }

    .filter-btn:hover { border-color: rgba(255,255,255,0.25); color: #fff; }
    .filter-btn.active { background: var(--accent-light); border-color: rgba(200,75,47,0.45); color: #e8714f; }

    .sort-select {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 9px;
        color: var(--text-secondary);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.82rem;
        padding: 9px 14px;
        outline: none;
        cursor: pointer;
        margin-left: auto;
    }

    .sort-select option { background: #1a1715; }

    .events-body { padding: 0 5% 80px; }

    .events-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .event-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        overflow: hidden;
        transition: border-color 0.25s, transform 0.25s var(--transition), background 0.25s;
        cursor: pointer;
        display: flex;
        flex-direction: column;
    }

    .event-card:hover {
        border-color: rgba(255,255,255,0.18);
        background: rgba(255,255,255,0.09);
        transform: translateY(-4px);
    }

    .event-card-img-wrap { position: relative; }

    .event-card-img {
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
        display: block;
    }

    .event-card-img-placeholder {
        width: 100%;
        aspect-ratio: 16/9;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .event-card-body {
        padding: 18px 18px 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .event-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .event-badge {
        font-size: 0.67rem;
        padding: 3px 9px;
        border-radius: 20px;
        font-weight: 600;
        white-space: nowrap;
        letter-spacing: 0.04em;
        flex-shrink: 0;
    }

    .badge-live { background: rgba(34,197,94,0.15); color: #86efac; border: 1px solid rgba(34,197,94,0.2); }
    .badge-open { background: rgba(251,191,36,0.12); color: #fde68a; border: 1px solid rgba(251,191,36,0.2); }
    .badge-full { background: rgba(239,68,68,0.12); color: #fca5a5; border: 1px solid rgba(239,68,68,0.2); }
    .badge-soon { background: rgba(147,197,253,0.12); color: #93c5fd; border: 1px solid rgba(147,197,253,0.2); }

    .event-category-tag { font-size: 0.68rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.08em; }
    .event-title { font-size: 0.97rem; font-weight: 600; color: #fff; line-height: 1.35; letter-spacing: -0.01em; }

    .event-meta-row { display: flex; flex-direction: column; gap: 5px; }
    .event-meta-item { display: flex; align-items: center; gap: 7px; font-size: 0.78rem; color: var(--text-secondary); }
    .event-meta-item i { font-size: 13px; color: var(--text-muted); flex-shrink: 0; }

    .event-card-footer {
        padding: 12px 18px;
        border-top: 1px solid var(--glass-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .event-slots { display: flex; align-items: center; gap: 6px; }
    .slots-bar { width: 60px; height: 4px; background: rgba(255,255,255,0.1); border-radius: 2px; overflow: hidden; }
    .slots-fill { height: 100%; border-radius: 2px; background: var(--accent); transition: width 0.4s var(--transition); }
    .slots-fill.warn { background: #f59e0b; }
    .slots-fill.full { background: #ef4444; }
    .slots-text { font-size: 0.72rem; color: var(--text-muted); }

    .event-price { font-size: 0.84rem; font-weight: 600; color: #fff; }
    .event-price.free { color: #86efac; }

    .empty-state { grid-column: 1 / -1; text-align: center; padding: 80px 20px; }
    .empty-icon { font-size: 3rem; color: var(--text-muted); margin-bottom: 16px; }
    .empty-title { font-family: 'Playfair Display', serif; font-size: 1.4rem; color: var(--text-secondary); margin-bottom: 8px; }
    .empty-sub { font-size: 0.85rem; color: var(--text-muted); }

    .pagination-row { display: flex; align-items: center; justify-content: center; gap: 6px; padding-top: 48px; }

    .page-btn {
        width: 36px; height: 36px;
        display: flex; align-items: center; justify-content: center;
        border: 1px solid var(--glass-border);
        border-radius: 8px;
        background: none;
        color: var(--text-secondary);
        font-size: 0.84rem;
        cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        transition: all 0.15s;
        text-decoration: none;
    }

    .page-btn:hover { border-color: rgba(255,255,255,0.25); color: #fff; }
    .page-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }
    .page-btn:disabled { opacity: 0.3; cursor: default; }

    .show-wrap {
        padding: calc(var(--nav-h) + 48px) 5% 80px;
        max-width: 900px;
        margin: 0 auto;
    }

    .breadcrumb { display: flex; align-items: center; gap: 8px; margin-bottom: 32px; font-size: 0.8rem; color: var(--text-muted); }
    .breadcrumb-btn { background: none; border: none; color: var(--text-muted); font-family: 'DM Sans', sans-serif; font-size: 0.8rem; cursor: pointer; display: flex; align-items: center; gap: 6px; padding: 0; transition: color 0.15s; }
    .breadcrumb-btn:hover { color: var(--text-secondary); }
    .breadcrumb i.sep { font-size: 11px; }
    .breadcrumb-current { color: var(--text-muted); }

    .event-hero {
        width: 100%;
        aspect-ratio: 16/6;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 36px;
        border: 1px solid var(--glass-border);
        overflow: hidden;
    }

    .event-hero img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .event-hero i { font-size: 4rem; color: rgba(255,255,255,0.15); }

    .event-main { display: grid; grid-template-columns: 1fr 300px; gap: 28px; }
    .event-info { display: flex; flex-direction: column; gap: 20px; }
    .event-top-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .event-tags { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .category-pill { font-size: 0.68rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.08em; padding: 3px 10px; border: 1px solid var(--glass-border); border-radius: 20px; }
    .action-row { display: flex; align-items: center; gap: 8px; }

    .btn-edit {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 16px;
        border: 1.5px solid var(--glass-border);
        border-radius: 8px;
        background: var(--glass);
        color: var(--text-secondary);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.82rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.18s var(--transition);
    }

    .btn-edit:hover { border-color: rgba(255,255,255,0.25); color: #fff; background: rgba(255,255,255,0.09); }

    .btn-delete-show {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 16px;
        border: 1.5px solid rgba(239,68,68,0.3);
        border-radius: 8px;
        background: rgba(239,68,68,0.08);
        color: #fca5a5;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.82rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.18s var(--transition);
    }

    .btn-delete-show:hover { background: rgba(239,68,68,0.15); border-color: rgba(239,68,68,0.5); color: #fff; }

    .event-title-display { font-family: 'Playfair Display', serif; font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 700; letter-spacing: -0.03em; color: #fff; line-height: 1.2; }
    .event-organizer { font-size: 0.85rem; color: var(--text-secondary); }
    .event-organizer strong { color: #fff; font-weight: 500; }

    .meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    .meta-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        padding: 14px 16px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .meta-card-icon { width: 34px; height: 34px; border-radius: 9px; background: var(--accent-light); display: flex; align-items: center; justify-content: center; font-size: 15px; color: #e8714f; flex-shrink: 0; }
    .meta-card-label { font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 3px; }
    .meta-card-value { font-size: 0.88rem; color: #fff; font-weight: 500; }

    .sidebar { display: flex; flex-direction: column; gap: 16px; }
    .sidebar-card { background: var(--glass); border: 1px solid var(--glass-border); border-radius: 16px; padding: 20px; }
    .sidebar-card-title { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted); margin-bottom: 16px; font-weight: 600; }

    .price-display { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: #fff; letter-spacing: -0.03em; margin-bottom: 4px; }
    .price-display.free { color: #86efac; }
    .price-sub { font-size: 0.78rem; color: var(--text-muted); }

    .slots-section { margin-top: 16px; }
    .slots-label { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
    .slots-label span { font-size: 0.8rem; color: var(--text-secondary); }
    .slots-label strong { font-size: 0.8rem; color: #fff; }
    .slots-bar-lg { width: 100%; height: 6px; background: rgba(255,255,255,0.1); border-radius: 3px; overflow: hidden; margin-bottom: 8px; }
    .slots-fill-lg { height: 100%; border-radius: 3px; background: var(--accent); }
    .slots-fill-lg.warn { background: #f59e0b; }
    .slots-fill-lg.full { background: #ef4444; }
    .slots-note { font-size: 0.75rem; color: var(--text-muted); }

    .form-wrap {
        padding: calc(var(--nav-h) + 48px) 5% 80px;
        max-width: 720px;
        margin: 0 auto;
    }

    .form-header { margin-bottom: 36px; }
    .form-page-title { font-family: 'Playfair Display', serif; font-size: clamp(1.6rem, 3vw, 2rem); font-weight: 700; letter-spacing: -0.03em; color: #fff; line-height: 1.15; }
    .form-page-title em { font-style: italic; color: #e8714f; }

    .form-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 18px;
        padding: 32px;
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { display: flex; flex-direction: column; gap: 7px; }
    .form-group.full { grid-column: 1 / -1; }

    .form-label { font-size: 0.75rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.08em; }
    .form-label span { color: #e8714f; margin-left: 2px; }

    .form-input,
    .form-select {
        background: rgba(255,255,255,0.05);
        border: 1px solid var(--glass-border);
        border-radius: 10px;
        color: #fff;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.9rem;
        padding: 11px 14px;
        outline: none;
        transition: border-color 0.2s, background 0.2s;
        width: 100%;
    }

    .form-input::placeholder { color: var(--text-muted); }
    .form-input:focus, .form-select:focus { border-color: rgba(200,75,47,0.5); background: rgba(255,255,255,0.08); }
    .form-select { cursor: pointer; }
    .form-select option { background: #1a1715; color: #fff; }
    .form-input.is-invalid, .form-select.is-invalid { border-color: rgba(239,68,68,0.5); }
    .invalid-feedback { font-size: 0.75rem; color: #fca5a5; margin-top: 2px; }

    .image-upload-area {
        border: 1.5px dashed var(--glass-border);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
        min-height: 120px;
        position: relative;
    }

    .image-upload-area:hover { border-color: rgba(200,75,47,0.4); background: rgba(200,75,47,0.04); }
    .image-upload-area input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }

    .image-upload-icon { font-size: 28px; color: var(--text-muted); }
    .image-upload-label { font-size: 0.82rem; color: var(--text-secondary); }
    .image-upload-sub { font-size: 0.72rem; color: var(--text-muted); }

    .image-preview-wrap { position: relative; border-radius: 10px; overflow: hidden; border: 1px solid var(--glass-border); }
    .image-preview-wrap img { width: 100%; aspect-ratio: 16/7; object-fit: cover; display: block; }
    .image-preview-clear {
        position: absolute; top: 8px; right: 8px;
        width: 28px; height: 28px;
        background: rgba(10,8,6,0.7);
        border: 1px solid var(--glass-border);
        border-radius: 6px;
        color: #fff;
        font-size: 13px;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        transition: background 0.15s;
        z-index: 2;
    }

    .image-preview-clear:hover { background: rgba(239,68,68,0.5); }

    .form-divider { height: 1px; background: var(--glass-border); }
    .form-section-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.12em; color: var(--text-muted); font-weight: 600; margin-bottom: -8px; }

    .form-actions { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-top: 4px; flex-wrap: wrap; }
    .right-actions { display: flex; align-items: center; gap: 10px; }

    .btn-cancel {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 11px 20px;
        border: 1.5px solid var(--glass-border);
        border-radius: 9px;
        background: none;
        color: var(--text-secondary);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.15s;
    }

    .btn-cancel:hover { border-color: rgba(255,255,255,0.25); color: #fff; }

    .btn-submit {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 11px 24px;
        background: var(--accent);
        border: none;
        border-radius: 9px;
        color: #fff;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.15s, transform 0.15s var(--transition);
    }

    .btn-submit:hover { background: var(--accent-dark); transform: translateY(-1px); }

    .btn-delete-form {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 11px 20px;
        border: 1.5px solid rgba(239,68,68,0.3);
        border-radius: 9px;
        background: rgba(239,68,68,0.08);
        color: #fca5a5;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.15s;
    }

    .btn-delete-form:hover { background: rgba(239,68,68,0.15); border-color: rgba(239,68,68,0.5); color: #fff; }

    footer {
        border-top: 1px solid var(--glass-border);
        padding: 64px 5% 0;
        position: relative;
        z-index: 1;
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

    .social-btn:hover { border-color: rgba(200,75,47,0.5); color: #e8714f; transform: translateY(-2px); }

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
        overflow-y: auto;
    }

    .modal-overlay.open { opacity: 1; pointer-events: all; }

    .modal-box {
        background: #141210;
        border: 1px solid var(--glass-border);
        border-radius: 18px;
        padding: 36px 32px 28px;
        max-width: 400px;
        width: 100%;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        transform: scale(0.93) translateY(12px);
        transition: transform 0.28s var(--transition);
        position: relative;
        margin: auto;
    }

    .modal-box-lg {
        max-width: 660px;
        padding: 32px;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
    }

    .modal-overlay.open .modal-box { transform: scale(1) translateY(0); }

    .modal-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        margin-bottom: 20px;
    }

    .modal-icon-logout { background: rgba(200,75,47,0.12); border: 1px solid rgba(200,75,47,0.25); color: #e8714f; }
    .modal-icon-delete { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2); color: #fca5a5; }
    .modal-icon-edit { background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); color: rgba(255,255,255,0.7); }

    .modal-title { font-family: 'Playfair Display', serif; font-size: 1.35rem; font-weight: 700; color: #fff; margin-bottom: 8px; letter-spacing: -0.02em; }
    .modal-desc { font-size: 0.87rem; color: var(--text-secondary); line-height: 1.65; margin-bottom: 28px; font-weight: 300; }

    .modal-actions { display: flex; gap: 10px; }

    .modal-cancel {
        flex: 1; padding: 11px 16px;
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
        flex: 1; padding: 11px 16px;
        background: var(--accent);
        border: none; border-radius: 9px;
        color: #fff;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem; font-weight: 500;
        cursor: pointer;
        transition: background 0.15s;
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        width: 100%;
    }

    .modal-confirm:hover { background: var(--accent-dark); }

    .modal-confirm-delete {
        flex: 1; padding: 11px 16px;
        background: #dc2626;
        border: none; border-radius: 9px;
        color: #fff;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem; font-weight: 500;
        cursor: pointer;
        transition: background 0.15s;
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        width: 100%;
    }

    .modal-confirm-delete:hover { background: #b91c1c; }

    .modal-close-x {
        position: absolute; top: 16px; right: 16px;
        width: 32px; height: 32px;
        border-radius: 8px;
        background: none;
        border: 1px solid var(--glass-border);
        color: var(--text-muted);
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 14px;
        transition: all 0.15s;
    }

    .modal-close-x:hover { background: var(--glass); color: #fff; }

    .edit-modal-body { display: flex; flex-direction: column; gap: 20px; margin-top: 6px; }
    .edit-modal-header { display: flex; align-items: center; gap: 12px; margin-bottom: 4px; }
    .edit-modal-title { font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 700; color: #fff; letter-spacing: -0.02em; }

    .toast-stack { position: fixed; bottom: 24px; right: 24px; z-index: 2000; display: flex; flex-direction: column; gap: 10px; pointer-events: none; }

    .toast {
        display: flex; align-items: flex-start; gap: 12px;
        padding: 14px 18px;
        background: #1a1715;
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        min-width: 280px; max-width: 360px;
        pointer-events: all;
        transform: translateX(110%); opacity: 0;
        transition: transform 0.35s var(--transition), opacity 0.35s var(--transition);
        backdrop-filter: blur(16px);
        position: relative; overflow: hidden;
    }

    .toast.show { transform: translateX(0); opacity: 1; }
    .toast.hide { transform: translateX(110%); opacity: 0; }

    .toast-icon-wrap { width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
    .toast-icon-wrap.success { background: rgba(34,197,94,0.15); color: #86efac; }
    .toast-icon-wrap.error { background: rgba(239,68,68,0.15); color: #fca5a5; }
    .toast-icon-wrap.info { background: var(--accent-light); color: #e8714f; }

    .toast-body { flex: 1; min-width: 0; }
    .toast-title { font-size: 0.85rem; font-weight: 600; color: #fff; margin-bottom: 2px; }
    .toast-msg { font-size: 0.78rem; color: var(--text-secondary); line-height: 1.45; }
    .toast-close { background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 13px; padding: 2px; line-height: 1; transition: color 0.15s; align-self: flex-start; flex-shrink: 0; }
    .toast-close:hover { color: #fff; }
    .toast-progress { position: absolute; bottom: 0; left: 0; height: 2px; background: var(--accent); border-radius: 0 0 12px 12px; width: 100%; transform-origin: left; animation: toastBar 4s linear forwards; }

    @keyframes toastBar { from { transform: scaleX(1); } to { transform: scaleX(0); } }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }

    .anim-1 { animation: fadeUp 0.5s var(--transition) 0.05s both; }
    .anim-2 { animation: fadeUp 0.5s var(--transition) 0.12s both; }
    .anim-3 { animation: fadeUp 0.5s var(--transition) 0.2s both; }

    @media (max-width: 1000px) {
        .events-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 900px) {
        nav { grid-template-columns: 1fr auto; }
        .nav-links { display: none; }
        .nav-right { display: none; }
        .hamburger { display: flex; }
        .event-main { grid-template-columns: 1fr; }
        .sidebar { order: -1; }
        .footer-top { grid-template-columns: 1fr 1fr; gap: 36px; }
    }

    @media (max-width: 600px) {
        nav { padding: 0 4%; }
        .events-header, .controls-row, .events-body, .show-wrap, .form-wrap { padding-left: 4%; padding-right: 4%; }
        .events-grid { grid-template-columns: 1fr; }
        .events-header-inner { flex-direction: column; align-items: flex-start; }
        .search-wrap { max-width: 100%; }
        .sort-select { margin-left: 0; width: 100%; }
        .meta-grid { grid-template-columns: 1fr; }
        .form-row { grid-template-columns: 1fr; }
        .form-group.full { grid-column: 1; }
        .form-card { padding: 20px; }
        .form-actions { flex-direction: column; align-items: stretch; }
        .right-actions { flex-direction: column; }
        .toast-stack { right: 12px; left: 12px; }
        .toast { min-width: unset; max-width: 100%; }
        .modal-overlay { padding: 12px; align-items: flex-start; padding-top: 60px; }
        .modal-box { padding: 24px 18px 20px; max-height: calc(100vh - 80px); border-radius: 14px; }
        .modal-box-lg { padding: 20px 16px 18px; max-height: calc(100vh - 80px); }
        .modal-actions { flex-direction: column; }
        .footer-top { grid-template-columns: 1fr; gap: 28px; }
        .footer-mid, .footer-bottom { flex-direction: column; align-items: flex-start; }
        footer { padding: 52px 4% 0; }
    }
</style>

<div class="bg-fixed"></div>

<div class="page-wrap">

    <nav>
        <a href="/users" class="nav-brand">
            <div class="nav-logo"><i class="bi bi-calendar-event-fill"></i></div>
            <span class="nav-wordmark">Gather<span>Ly</span></span>
        </a>
        <ul class="nav-links">
            <li><a href="/landing">Home</a></li>
            <li><a href="/events" class="active">Events</a></li>
            <li><a href="/contacts">Contacts</a></li>
        </ul>
        <div class="nav-right" id="navRight">
            <button class="btn-logout" onclick="openLogoutModal()">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </div>
        <button class="hamburger" onclick="toggleMobNav()" aria-label="Toggle menu">
            <i class="bi bi-list" id="hambIcon"></i>
        </button>
    </nav>

    <div class="mob-nav" id="mobNav">
        <a href="/landing" onclick="closeMobNav()"><i class="bi bi-house"></i>Home</a>
        <a href="/events" onclick="closeMobNav(); switchView('index');"><i class="bi bi-calendar3"></i>Events</a>
        <a href="/contacts" onclick="closeMobNav(); switchView('create');"><i class="bi bi-plus-circle"></i>Contacts</a>
        <div class="mob-nav-divider"></div>
        <button class="mob-logout" onclick="closeMobNav(); openLogoutModal();">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </div>

    <div class="view active" id="view-index">
        <div class="events-header">
            <div class="events-header-inner anim-1">
                <div>
                    <div class="page-eyebrow">All events</div>
                    <h1 class="page-title">Discover what's <em>happening</em></h1>
                </div>
                <div class="header-meta">
                    <span class="result-count"><strong id="resultCount">0</strong> events found</span>
                    <button class="btn-create" onclick="switchView('create')">
                        <i class="bi bi-plus-lg"></i> Create event
                    </button>
                </div>
            </div>
        </div>
        <div class="controls-row anim-2">
            <div class="search-wrap">
                <i class="bi bi-search"></i>
                <input type="text" class="search-input" id="searchInput" placeholder="Search events, venues, organizers…" oninput="filterEvents()">
            </div>
            <div class="filter-group" id="filterGroup">
                <button class="filter-btn active" onclick="setFilter('all', this)">All</button>
                <button class="filter-btn" onclick="setFilter('music', this)">Music</button>
                <button class="filter-btn" onclick="setFilter('tech', this)">Tech</button>
                <button class="filter-btn" onclick="setFilter('arts', this)">Arts</button>
                <button class="filter-btn" onclick="setFilter('food', this)">Food</button>
                <button class="filter-btn" onclick="setFilter('business', this)">Business</button>
                <button class="filter-btn" onclick="setFilter('wellness', this)">Wellness</button>
                <button class="filter-btn" onclick="setFilter('sports', this)">Sports</button>
            </div>
            <select class="sort-select" id="sortSelect" onchange="filterEvents()">
                <option value="date-asc">Date: soonest first</option>
                <option value="date-desc">Date: latest first</option>
                <option value="name-asc">Name: A–Z</option>
                <option value="slots">Most slots left</option>
            </select>
        </div>
        <div class="events-body anim-3">
            <div class="events-grid" id="eventsGrid"></div>
            <div class="pagination-row" id="paginationRow" style="display:none;">
                <button class="page-btn" id="prevBtn" onclick="changePage(-1)"><i class="bi bi-chevron-left"></i></button>
                <div id="pageButtons" style="display:flex;gap:6px;"></div>
                <button class="page-btn" id="nextBtn" onclick="changePage(1)"><i class="bi bi-chevron-right"></i></button>
            </div>
        </div>
        <footer id="contact">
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

    <div class="view" id="view-show">
        <div class="show-wrap">
            <div class="breadcrumb">
                <button class="breadcrumb-btn" onclick="switchView('index')">
                    <i class="bi bi-chevron-left"></i> Events
                </button>
                <i class="bi bi-chevron-right sep"></i>
                <span class="breadcrumb-current" id="show-breadcrumb-title"></span>
            </div>
            <div class="event-hero" id="show-hero">
                <i class="bi bi-calendar-event" id="show-hero-icon"></i>
            </div>
            <div class="event-main">
                <div class="event-info">
                    <div class="event-top-row">
                        <div class="event-tags">
                            <span class="category-pill" id="show-category-label"></span>
                            <span class="event-badge" id="show-status-badge"></span>
                        </div>
                        <div class="action-row">
                            <button class="btn-edit" onclick="openEditModal()">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="btn-delete-show" onclick="openDeleteModal()">
                                <i class="bi bi-trash3"></i> Delete
                            </button>
                        </div>
                    </div>
                    <div>
                        <h1 class="event-title-display" id="show-title"></h1>
                        <p class="event-organizer" style="margin-top:8px;">Organized by <strong id="show-organizer"></strong></p>
                    </div>
                    <div class="meta-grid">
                        <div class="meta-card">
                            <div class="meta-card-icon"><i class="bi bi-calendar3"></i></div>
                            <div>
                                <div class="meta-card-label">Date</div>
                                <div class="meta-card-value" id="show-date"></div>
                            </div>
                        </div>
                        <div class="meta-card">
                            <div class="meta-card-icon"><i class="bi bi-clock"></i></div>
                            <div>
                                <div class="meta-card-label">Time</div>
                                <div class="meta-card-value" id="show-time"></div>
                            </div>
                        </div>
                        <div class="meta-card">
                            <div class="meta-card-icon"><i class="bi bi-geo-alt"></i></div>
                            <div>
                                <div class="meta-card-label">Venue</div>
                                <div class="meta-card-value" id="show-venue"></div>
                            </div>
                        </div>
                        <div class="meta-card">
                            <div class="meta-card-icon"><i class="bi bi-people"></i></div>
                            <div>
                                <div class="meta-card-label">Capacity</div>
                                <div class="meta-card-value" id="show-capacity"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sidebar">
                    <div class="sidebar-card">
                        <div class="sidebar-card-title">Admission</div>
                        <div class="price-display" id="show-price"></div>
                        <div class="price-sub" id="show-price-sub"></div>
                        <div class="slots-section">
                            <div class="slots-label">
                                <span>Registrations</span>
                                <strong id="show-reg-count"></strong>
                            </div>
                            <div class="slots-bar-lg">
                                <div class="slots-fill-lg" id="show-slots-fill"></div>
                            </div>
                            <div class="slots-note" id="show-slots-note"></div>
                        </div>
                    </div>
                    <div class="sidebar-card">
                        <div class="sidebar-card-title">Event Status</div>
                        <div><span class="event-badge" id="show-status-badge-lg" style="font-size:0.78rem;padding:5px 12px;"></span></div>
                        <div style="margin-top:12px;font-size:0.78rem;color:var(--text-muted);line-height:1.6;" id="show-occupancy"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="view" id="view-create">
        <div class="form-wrap">
            <div class="breadcrumb">
                <button class="breadcrumb-btn" onclick="switchView('index')">
                    <i class="bi bi-chevron-left"></i> Events
                </button>
                <i class="bi bi-chevron-right sep"></i>
                <span class="breadcrumb-current">Create event</span>
            </div>
            <div class="form-header anim-1">
                <div class="page-eyebrow">New event</div>
                <h1 class="form-page-title">Create an <em>event</em></h1>
            </div>
            <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data" class="anim-2">
                @csrf
                <div class="form-card">
                    <div class="form-section-label">Basic information</div>
                    <div class="form-group full">
                        <label class="form-label">Event title <span>*</span></label>
                        <input type="text" name="title" class="form-input {{ $errors->has('title') ? 'is-invalid' : '' }}" placeholder="e.g. Manila Tech Summit 2025" value="{{ old('title') }}">
                        @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Category <span>*</span></label>
                            <select name="category" class="form-select {{ $errors->has('category') ? 'is-invalid' : '' }}">
                                <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select category</option>
                                <option value="tech"     {{ old('category') === 'tech'     ? 'selected' : '' }}>Tech & Innovation</option>
                                <option value="music"    {{ old('category') === 'music'    ? 'selected' : '' }}>Music & Concerts</option>
                                <option value="arts"     {{ old('category') === 'arts'     ? 'selected' : '' }}>Arts & Culture</option>
                                <option value="food"     {{ old('category') === 'food'     ? 'selected' : '' }}>Food & Drinks</option>
                                <option value="business" {{ old('category') === 'business' ? 'selected' : '' }}>Business & Networking</option>
                                <option value="wellness" {{ old('category') === 'wellness' ? 'selected' : '' }}>Health & Wellness</option>
                                <option value="sports"   {{ old('category') === 'sports'   ? 'selected' : '' }}>Sports & Fitness</option>
                            </select>
                            @error('category') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status <span>*</span></label>
                            <select name="status" class="form-select {{ $errors->has('status') ? 'is-invalid' : '' }}">
                                <option value="" disabled {{ old('status') ? '' : 'selected' }}>Select status</option>
                                <option value="soon"     {{ old('status') === 'soon'     ? 'selected' : '' }}>Coming soon</option>
                                <option value="open"     {{ old('status') === 'open'     ? 'selected' : '' }}>Registration open</option>
                                <option value="live"     {{ old('status') === 'live'     ? 'selected' : '' }}>Live now</option>
                                <option value="full"     {{ old('status') === 'full'     ? 'selected' : '' }}>Fully booked</option>
                            </select>
                            @error('status') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Event image <span style="color:var(--text-muted);font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></label>
                        <div id="createUploadArea" class="image-upload-area">
                            <i class="bi bi-image image-upload-icon"></i>
                            <span class="image-upload-label">Click or drag an image here</span>
                            <span class="image-upload-sub">JPG, PNG, WebP — max 2 MB</span>
                            <input type="file" name="image" id="createFileInput" accept="image/*" onchange="previewImage(this,'createPreview','createUploadArea')">
                        </div>
                        <div id="createPreview" style="display:none;" class="image-preview-wrap">
                            <img id="createPreviewImg" src="" alt="Preview">
                            <button type="button" class="image-preview-clear" onclick="clearImage('createPreview','createUploadArea','createFileInput')">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        @error('image') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-divider"></div>
                    <div class="form-section-label">Date, time & location</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Date <span>*</span></label>
                            <input type="date" name="date" class="form-input {{ $errors->has('date') ? 'is-invalid' : '' }}" value="{{ old('date') }}">
                            @error('date') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Time <span>*</span></label>
                            <input type="text" name="time" class="form-input {{ $errors->has('time') ? 'is-invalid' : '' }}" placeholder="e.g. 9:00 AM – 5:00 PM" value="{{ old('time') }}">
                            @error('time') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Venue <span>*</span></label>
                        <input type="text" name="venue" class="form-input {{ $errors->has('venue') ? 'is-invalid' : '' }}" placeholder="e.g. SMX Convention Center, Manila" value="{{ old('venue') }}">
                        @error('venue') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-divider"></div>
                    <div class="form-section-label">Organizer & capacity</div>
                    <div class="form-group full">
                        <label class="form-label">Organizer name <span>*</span></label>
                        <input type="text" name="organizer" class="form-input {{ $errors->has('organizer') ? 'is-invalid' : '' }}" placeholder="e.g. DevCon Philippines" value="{{ old('organizer') }}">
                        @error('organizer') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Capacity <span>*</span></label>
                            <input type="number" name="capacity" min="1" class="form-input {{ $errors->has('capacity') ? 'is-invalid' : '' }}" placeholder="e.g. 500" value="{{ old('capacity') }}">
                            @error('capacity') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ticket price (₱) <span>*</span></label>
                            <input type="number" name="price" min="0" step="0.01" class="form-input {{ $errors->has('price') ? 'is-invalid' : '' }}" placeholder="0 for free" value="{{ old('price', 0) }}">
                            @error('price') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="form-divider"></div>
                    <div class="form-actions">
                        <div></div>
                        <div class="right-actions">
                            <button type="button" class="btn-cancel" onclick="switchView('index')">
                                <i class="bi bi-x-lg"></i> Cancel
                            </button>
                            <button type="submit" class="btn-submit">
                                <i class="bi bi-plus-lg"></i> Create event
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>

<div class="modal-overlay" id="logoutModal" onclick="if(event.target===this)closeLogoutModal()">
    <div class="modal-box">
        <button class="modal-close-x" onclick="closeLogoutModal()"><i class="bi bi-x-lg"></i></button>
        <div class="modal-icon modal-icon-logout"><i class="bi bi-box-arrow-right"></i></div>
        <div class="modal-title">Sign out of GatherLy?</div>
        <p class="modal-desc">You'll be returned to the login page. Any unsaved changes will be lost.</p>
        <div class="modal-actions">
            <button class="modal-cancel" onclick="closeLogoutModal()">Stay logged in</button>
            <form method="POST" action="{{ route('logout') }}" style="flex:1;">
                @csrf
                <button type="submit" class="modal-confirm">
                    <i class="bi bi-box-arrow-right"></i> Yes, log out
                </button>
            </form>
        </div>
    </div>
</div>

<div class="modal-overlay" id="deleteModal" onclick="if(event.target===this)closeDeleteModal()">
    <div class="modal-box">
        <button class="modal-close-x" onclick="closeDeleteModal()"><i class="bi bi-x-lg"></i></button>
        <div class="modal-icon modal-icon-delete"><i class="bi bi-trash3"></i></div>
        <div class="modal-title">Delete this event?</div>
        <p class="modal-desc">
            This will permanently remove <strong style="color:#fff;" id="delete-event-name"></strong> and all associated data. This action cannot be undone.
        </p>
        <div class="modal-actions">
            <button class="modal-cancel" onclick="closeDeleteModal()">Keep event</button>
            <form method="POST" id="deleteForm" style="flex:1;">
                @csrf
                @method('DELETE')
                <button type="submit" class="modal-confirm-delete" style="width:100%;">
                    <i class="bi bi-trash3"></i> Yes, delete
                </button>
            </form>
        </div>
    </div>
</div>

<div class="modal-overlay" id="editModal" onclick="if(event.target===this)closeEditModal()">
    <div class="modal-box modal-box-lg">
        <button class="modal-close-x" onclick="closeEditModal()"><i class="bi bi-x-lg"></i></button>
        <div class="edit-modal-header">
            <div class="modal-icon modal-icon-edit" style="margin-bottom:0;width:40px;height:40px;font-size:18px;border-radius:10px;">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <div class="edit-modal-title">Edit event</div>
                <div style="font-size:0.78rem;color:var(--text-muted);margin-top:2px;" id="editModalSubtitle"></div>
            </div>
        </div>
        <form method="POST" id="editForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="edit-modal-body">
                <div class="form-section-label" style="margin-bottom:-4px;">Basic information</div>
                <div class="form-group">
                    <label class="form-label">Event title <span>*</span></label>
                    <input type="text" name="title" id="edit-title" class="form-input" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Category <span>*</span></label>
                        <select name="category" id="edit-category" class="form-select" required>
                            <option value="tech">Tech & Innovation</option>
                            <option value="music">Music & Concerts</option>
                            <option value="arts">Arts & Culture</option>
                            <option value="food">Food & Drinks</option>
                            <option value="business">Business & Networking</option>
                            <option value="wellness">Health & Wellness</option>
                            <option value="sports">Sports & Fitness</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status <span>*</span></label>
                        <select name="status" id="edit-status" class="form-select" required>
                            <option value="soon">Coming soon</option>
                            <option value="open">Registration open</option>
                            <option value="live">Live now</option>
                            <option value="full">Fully booked</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Event image <span style="color:var(--text-muted);font-weight:400;text-transform:none;letter-spacing:0;">(replace or keep current)</span></label>
                    <div id="editUploadArea" class="image-upload-area">
                        <i class="bi bi-image image-upload-icon"></i>
                        <span class="image-upload-label">Click or drag a new image here</span>
                        <span class="image-upload-sub">JPG, PNG, WebP — max 2 MB</span>
                        <input type="file" name="image" accept="image/*" id="editFileInput" onchange="previewImage(this,'editPreview','editUploadArea')">
                    </div>
                    <div id="editPreview" style="display:none;" class="image-preview-wrap">
                        <img id="editPreviewImg" src="" alt="Preview">
                        <button type="button" class="image-preview-clear" onclick="clearImage('editPreview','editUploadArea','editFileInput')">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    <label id="removeImgLabel" style="display:none;margin-top:8px;align-items:center;gap:8px;font-size:0.8rem;color:var(--text-secondary);cursor:pointer;">
                        <input type="checkbox" name="remove_image" value="1" id="removeImgCheck" style="accent-color:var(--accent);width:14px;height:14px;">
                        Remove current image
                    </label>
                </div>
                <div class="form-divider"></div>
                <div class="form-section-label" style="margin-bottom:-4px;">Date, time & location</div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Date <span>*</span></label>
                        <input type="date" name="date" id="edit-date" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Time <span>*</span></label>
                        <input type="text" name="time" id="edit-time" class="form-input" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Venue <span>*</span></label>
                    <input type="text" name="venue" id="edit-venue" class="form-input" required>
                </div>
                <div class="form-divider"></div>
                <div class="form-section-label" style="margin-bottom:-4px;">Organizer & capacity</div>
                <div class="form-group">
                    <label class="form-label">Organizer name <span>*</span></label>
                    <input type="text" name="organizer" id="edit-organizer" class="form-input" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Capacity <span>*</span></label>
                        <input type="number" name="capacity" id="edit-capacity" min="1" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ticket price (₱) <span>*</span></label>
                        <input type="number" name="price" id="edit-price" min="0" step="0.01" class="form-input" required>
                    </div>
                </div>
                <div class="form-divider"></div>
                <div class="form-actions" style="padding-top:0;">
                    <button type="button" class="btn-delete-form" onclick="closeEditModal(); openDeleteModal();">
                        <i class="bi bi-trash3"></i> Delete event
                    </button>
                    <div class="right-actions">
                        <button type="button" class="btn-cancel" onclick="closeEditModal()">
                            <i class="bi bi-x-lg"></i> Cancel
                        </button>
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-check-lg"></i> Save changes
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="toast-stack" id="toastStack"></div>

<script>
var allEvents = @json($eventsJson);
var currentFilter = 'all';
var currentPage = 1;
var pageSize = 9;
var filteredEvents = [];
var activeEventId = null;

var categoryColors = {
    tech: '#0a1a2e',
    music: '#1f1430',
    arts: '#1a0e28',
    food: '#2a1008',
    business: '#1a1510',
    wellness: '#0e2018',
    sports: '#0e1a2a'
};

var categoryIcons = {
    tech: 'bi-cpu',
    music: 'bi-music-note-beamed',
    arts: 'bi-palette',
    food: 'bi-cup-hot',
    business: 'bi-briefcase',
    wellness: 'bi-heart-pulse',
    sports: 'bi-bicycle'
};

var statusBadgeMap = {
    live: '<span class="event-badge badge-live">● Live</span>',
    open: '<span class="event-badge badge-open">Reg. open</span>',
    full: '<span class="event-badge badge-full">Full</span>',
    soon: '<span class="event-badge badge-soon">Coming soon</span>'
};

var statusLabelMap = {
    live: '● Live now',
    open: 'Registration open',
    full: 'Fully booked',
    soon: 'Coming soon'
};

var statusBadgeClassMap = {
    live: 'badge-live',
    open: 'badge-open',
    full: 'badge-full',
    soon: 'badge-soon'
};

function formatDate(d) {
    return new Date(d).toLocaleDateString('en-US', {
        weekday: 'short', month: 'short', day: 'numeric', year: 'numeric'
    });
}

function getEventById(id) {
    return allEvents.find(function(e) { return e.id === id; });
}

function switchView(name) {
    document.querySelectorAll('.view').forEach(function(v) { v.classList.remove('active'); });
    document.getElementById('view-' + name).classList.add('active');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function renderCard(event) {
    var color = categoryColors[event.category] || '#1a1715';
    var icon  = categoryIcons[event.category]  || 'bi-calendar-event';
    var registered = Number(event.registered || 0);
    var capacity   = Number(event.capacity   || 0);
    var pct  = capacity > 0 ? Math.round((registered / capacity) * 100) : 0;
    var cls  = pct >= 100 ? 'full' : pct >= 80 ? 'warn' : '';
    var left = Math.max(0, capacity - registered);
    var slotsText = event.status === 'full' ? 'Fully booked' : left + ' slots left';
    var priceHtml = parseFloat(event.price) === 0
        ? '<span class="event-price free">Free</span>'
        : '<span class="event-price">₱' + parseFloat(event.price).toLocaleString() + '</span>';

    var imgHtml = event.image_url
        ? '<div class="event-card-img-wrap"><img class="event-card-img" src="' + event.image_url + '" alt="' + event.title + '" loading="lazy"></div>'
        : '<div class="event-card-img-wrap"><div class="event-card-img-placeholder" style="background:' + color + ';"><i class="bi ' + icon + '" style="font-size:2.5rem;color:rgba(255,255,255,0.18);"></i></div></div>';

    return '<div class="event-card" onclick="openShow(' + event.id + ')">'
        + imgHtml
        + '<div class="event-card-body">'
        + '<div class="event-card-top"><span class="event-category-tag">' + event.categoryLabel + '</span>' + (statusBadgeMap[event.status] || '') + '</div>'
        + '<div class="event-title">' + event.title + '</div>'
        + '<div class="event-meta-row">'
        + '<div class="event-meta-item"><i class="bi bi-calendar3"></i>' + formatDate(event.date) + '</div>'
        + '<div class="event-meta-item"><i class="bi bi-clock"></i>' + event.time + '</div>'
        + '<div class="event-meta-item"><i class="bi bi-geo-alt"></i>' + event.venue + '</div>'
        + '<div class="event-meta-item"><i class="bi bi-person-circle"></i>by ' + event.organizer + '</div>'
        + '</div></div>'
        + '<div class="event-card-footer"><div class="event-slots"><div class="slots-bar"><div class="slots-fill ' + cls + '" style="width:' + Math.min(pct, 100) + '%"></div></div><span class="slots-text">' + slotsText + '</span></div>' + priceHtml + '</div>'
        + '</div>';
}

function filterEvents() {
    var q    = (document.getElementById('searchInput').value || '').toLowerCase().trim();
    var sort = document.getElementById('sortSelect').value;
    filteredEvents = allEvents.filter(function(e) {
        var matchCat = currentFilter === 'all' || e.category === currentFilter;
        var matchQ   = !q || e.title.toLowerCase().includes(q) || e.venue.toLowerCase().includes(q) || e.organizer.toLowerCase().includes(q) || String(e.categoryLabel).toLowerCase().includes(q);
        return matchCat && matchQ;
    });
    filteredEvents.sort(function(a, b) {
        if (sort === 'date-asc')  return new Date(a.date) - new Date(b.date);
        if (sort === 'date-desc') return new Date(b.date) - new Date(a.date);
        if (sort === 'name-asc')  return a.title.localeCompare(b.title);
        if (sort === 'slots')     return (b.capacity - b.registered) - (a.capacity - a.registered);
        return 0;
    });
    document.getElementById('resultCount').textContent = filteredEvents.length;
    currentPage = 1;
    renderPage();
}

function renderPage() {
    var grid  = document.getElementById('eventsGrid');
    var start = (currentPage - 1) * pageSize;
    var slice = filteredEvents.slice(start, start + pageSize);
    var totalPages = Math.max(1, Math.ceil(filteredEvents.length / pageSize));
    grid.innerHTML = slice.length === 0
        ? '<div class="empty-state"><div class="empty-icon"><i class="bi bi-calendar-x"></i></div><div class="empty-title">No events found</div><p class="empty-sub">Try a different search or category filter.</p></div>'
        : slice.map(renderCard).join('');
    var pRow = document.getElementById('paginationRow');
    pRow.style.display = totalPages <= 1 ? 'none' : 'flex';
    var btns = document.getElementById('pageButtons');
    btns.innerHTML = '';
    for (var i = 1; i <= totalPages; i++) {
        var btn = document.createElement('button');
        btn.className = 'page-btn' + (i === currentPage ? ' active' : '');
        btn.textContent = i;
        (function(n) { btn.onclick = function() { goPage(n); }; })(i);
        btns.appendChild(btn);
    }
    document.getElementById('prevBtn').disabled = currentPage === 1;
    document.getElementById('nextBtn').disabled = currentPage >= totalPages;
}

function setFilter(cat, btn) {
    currentFilter = cat;
    document.querySelectorAll('.filter-btn').forEach(function(b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    filterEvents();
}

function changePage(dir) {
    var total = Math.ceil(filteredEvents.length / pageSize);
    currentPage = Math.max(1, Math.min(total, currentPage + dir));
    renderPage();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function goPage(n) {
    currentPage = n;
    renderPage();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function openShow(id) {
    activeEventId = id;
    var e = getEventById(id);
    if (!e) return;
    var registered = Number(e.registered || 0);
    var capacity   = Number(e.capacity   || 0);
    var pct    = capacity > 0 ? Math.round((registered / capacity) * 100) : 0;
    var barCls = pct >= 100 ? 'full' : pct >= 80 ? 'warn' : '';
    var left   = Math.max(0, capacity - registered);
    var isFree = parseFloat(e.price) === 0;
    var isFull = registered >= capacity;
    document.getElementById('show-breadcrumb-title').textContent = e.title;
    var hero = document.getElementById('show-hero');
    var heroIcon = document.getElementById('show-hero-icon');
    var existingImg = hero.querySelector('img');
    if (existingImg) existingImg.remove();
    if (e.image_url) {
        heroIcon.style.display = 'none';
        var img = document.createElement('img');
        img.src = e.image_url;
        img.alt = e.title;
        hero.appendChild(img);
        hero.style.background = '';
    } else {
        heroIcon.style.display = '';
        hero.style.background = categoryColors[e.category] || '#1a1715';
        heroIcon.className = 'bi ' + (categoryIcons[e.category] || 'bi-calendar-event');
    }
    document.getElementById('show-category-label').textContent = e.categoryLabel;
    var badge = document.getElementById('show-status-badge');
    badge.className = 'event-badge ' + (statusBadgeClassMap[e.status] || '');
    badge.textContent = statusLabelMap[e.status] || e.status;
    document.getElementById('show-title').textContent     = e.title;
    document.getElementById('show-organizer').textContent = e.organizer;
    document.getElementById('show-date').textContent      = formatDate(e.date);
    document.getElementById('show-time').textContent      = e.time;
    document.getElementById('show-venue').textContent     = e.venue;
    document.getElementById('show-capacity').textContent  = capacity.toLocaleString() + ' attendees';
    var priceEl = document.getElementById('show-price');
    priceEl.textContent = isFree ? 'Free' : '₱' + parseFloat(e.price).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    priceEl.className = 'price-display' + (isFree ? ' free' : '');
    document.getElementById('show-price-sub').textContent  = isFree ? 'No registration fee' : 'Per person';
    document.getElementById('show-reg-count').textContent  = registered.toLocaleString() + ' / ' + capacity.toLocaleString();
    var fill = document.getElementById('show-slots-fill');
    fill.className = 'slots-fill-lg' + (barCls ? ' ' + barCls : '');
    fill.style.width = Math.min(pct, 100) + '%';
    document.getElementById('show-slots-note').textContent = isFull ? 'Fully booked' : left.toLocaleString() + ' slots remaining';
    var badgeLg = document.getElementById('show-status-badge-lg');
    badgeLg.className = 'event-badge ' + (statusBadgeClassMap[e.status] || '');
    badgeLg.textContent = statusLabelMap[e.status] || e.status;
    document.getElementById('show-occupancy').textContent = 'Occupancy at ' + pct + '%';
    document.getElementById('delete-event-name').textContent = e.title;
    document.getElementById('deleteForm').action = '/events/' + e.id;
    switchView('show');
}

function openEditModal() {
    var e = getEventById(activeEventId);
    if (!e) return;
    document.getElementById('editModalSubtitle').textContent = e.title.length > 50 ? e.title.substring(0, 50) + '…' : e.title;
    document.getElementById('editForm').action = '/events/' + e.id;
    document.getElementById('edit-title').value     = e.title;
    document.getElementById('edit-category').value  = e.category;
    document.getElementById('edit-status').value    = e.status;
    document.getElementById('edit-date').value      = e.date ? e.date.substring(0, 10) : '';
    document.getElementById('edit-time').value      = e.time;
    document.getElementById('edit-venue').value     = e.venue;
    document.getElementById('edit-organizer').value = e.organizer;
    document.getElementById('edit-capacity').value  = e.capacity;
    document.getElementById('edit-price').value     = e.price;
    document.getElementById('delete-event-name').textContent = e.title;
    document.getElementById('deleteForm').action = '/events/' + e.id;
    var editPreview    = document.getElementById('editPreview');
    var editUploadArea = document.getElementById('editUploadArea');
    var editPreviewImg = document.getElementById('editPreviewImg');
    var removeLabel    = document.getElementById('removeImgLabel');
    var removeCheck    = document.getElementById('removeImgCheck');
    var editFileInput  = document.getElementById('editFileInput');
    editFileInput.value = '';
    removeCheck.checked = false;
    if (e.image_url) {
        editPreviewImg.src = e.image_url;
        editPreview.style.display = 'block';
        editUploadArea.style.display = 'none';
        removeLabel.style.display = 'flex';
    } else {
        editPreview.style.display = 'none';
        editUploadArea.style.display = 'flex';
        removeLabel.style.display = 'none';
    }
    document.getElementById('editModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeEditModal() {
    document.getElementById('editModal').classList.remove('open');
    document.body.style.overflow = '';
}

function openDeleteModal() {
    var e = getEventById(activeEventId);
    if (e) {
        document.getElementById('delete-event-name').textContent = e.title;
        document.getElementById('deleteForm').action = '/events/' + e.id;
    }
    document.getElementById('deleteModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
    document.body.style.overflow = '';
}

function openLogoutModal() {
    document.getElementById('logoutModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeLogoutModal() {
    document.getElementById('logoutModal').classList.remove('open');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') { closeLogoutModal(); closeDeleteModal(); closeEditModal(); }
});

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

function previewImage(input, previewId, uploadAreaId) {
    var file = input.files[0];
    if (!file) return;
    var reader = new FileReader();
    reader.onload = function(ev) {
        var preview    = document.getElementById(previewId);
        var uploadArea = document.getElementById(uploadAreaId);
        var img        = document.getElementById(previewId + 'Img');
        if (!img) img = preview.querySelector('img');
        img.src = ev.target.result;
        preview.style.display = 'block';
        uploadArea.style.display = 'none';
        var removeLabel = document.getElementById('removeImgLabel');
        if (removeLabel) removeLabel.style.display = 'none';
    };
    reader.readAsDataURL(file);
}

function clearImage(previewId, uploadAreaId, fileInputId) {
    var preview    = document.getElementById(previewId);
    var uploadArea = document.getElementById(uploadAreaId);
    var img        = document.getElementById(previewId + 'Img');
    if (img) img.src = '';
    if (fileInputId) {
        var fi = document.getElementById(fileInputId);
        if (fi) fi.value = '';
    } else {
        var inp = uploadArea.querySelector('input[type=file]');
        if (inp) inp.value = '';
    }
    preview.style.display = 'none';
    uploadArea.style.display = 'flex';
    var removeLabel = document.getElementById('removeImgLabel');
    if (removeLabel) removeLabel.style.display = 'flex';
}

function showToast(type, title, message, duration) {
    duration = duration || 4000;
    var stack = document.getElementById('toastStack');
    var id = 'toast-' + Date.now();
    var icons = { success: 'bi-check-circle-fill', error: 'bi-x-circle-fill', info: 'bi-info-circle-fill' };
    var toast = document.createElement('div');
    toast.className = 'toast';
    toast.id = id;
    toast.innerHTML = '<div class="toast-icon-wrap ' + type + '"><i class="bi ' + (icons[type] || icons.info) + '"></i></div>'
        + '<div class="toast-body"><div class="toast-title">' + title + '</div><div class="toast-msg">' + message + '</div></div>'
        + '<button class="toast-close" onclick="dismissToast(\'' + id + '\')"><i class="bi bi-x-lg"></i></button>'
        + '<div class="toast-progress" style="animation-duration:' + duration + 'ms;"></div>';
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

document.addEventListener('DOMContentLoaded', function() {
    filterEvents();

    @if(session('login_success'))
    setTimeout(function() { showToast('success', 'Welcome back!', @json(session('login_success')), 5000); }, 300);
    @endif

    @if(session('success'))
    setTimeout(function() { showToast('success', 'Success', @json(session('success')), 4500); }, 300);
    @endif

    @if($errors->any() && old('_method') !== 'PUT')
    switchView('create');
    @endif
});
</script>

@endsection