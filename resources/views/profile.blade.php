@extends('layouts.main')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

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
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body { font-family: 'DM Sans', sans-serif; background: #0a0806; color: #fff; }

    .bg-photo {
        position: fixed; inset: 0;
        background-image: url('/images/wallpaper.webp');
        background-size: cover; background-position: center; z-index: 0;
    }
    .bg-photo::after {
        content: ''; position: absolute; inset: 0;
        background: rgba(10,8,6,0.72);
    }

    .shell { display: flex; min-height: 100vh; position: relative; }

    .sidebar {
        width: 220px; flex-shrink: 0;
        background: rgba(10,8,6,0.85); backdrop-filter: blur(12px);
        border-right: 1px solid rgba(255,255,255,0.07);
        display: flex; flex-direction: column;
        position: fixed; top: 0; left: 0; height: 100vh; z-index: 50;
        transition: width 0.25s; overflow: hidden;
    }
    .sidebar.collapsed { width: 56px; }

    .sb-brand {
        display: flex; align-items: center; gap: 10px;
        padding: 20px 16px 18px; border-bottom: 1px solid rgba(255,255,255,0.08); white-space: nowrap;
    }
    .sb-logo {
        width: 32px; height: 32px; min-width: 32px;
        background: var(--accent); border-radius: 8px;
        display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px;
    }
    .sb-name { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 600; color: #fff; letter-spacing: -0.02em; }
    .sb-name span { color: var(--accent); }

    .sb-section { padding: 16px 10px 8px; }
    .sb-label { font-size: 0.62rem; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(255,255,255,0.28); padding: 0 6px; margin-bottom: 6px; white-space: nowrap; overflow: hidden; transition: opacity 0.2s; }
    .sidebar.collapsed .sb-label { opacity: 0; }

    .sb-item {
        display: flex; align-items: center; gap: 10px; padding: 9px 10px; border-radius: 8px;
        cursor: pointer; color: rgba(255,255,255,0.5); font-size: 0.84rem;
        transition: background 0.15s, color 0.15s; white-space: nowrap; overflow: hidden; text-decoration: none;
    }
    .sb-item i { font-size: 17px; flex-shrink: 0; }
    .sb-item:hover { background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.85); }
    .sb-item.active { background: rgba(200,75,47,0.22); color: #e8714f; }

    .sb-toggle {
        margin: auto 10px 14px; display: flex; align-items: center; gap: 10px; padding: 9px 10px;
        border-radius: 8px; cursor: pointer; color: rgba(255,255,255,0.35); font-size: 0.82rem;
        transition: background 0.15s, color 0.15s; white-space: nowrap; overflow: hidden;
        border: none; background: none; width: calc(100% - 20px);
    }
    .sb-toggle i { font-size: 17px; flex-shrink: 0; }
    .sb-toggle:hover { background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.6); }
    .sidebar.collapsed .sb-toggle span,
    .sidebar.collapsed .sb-item span,
    .sidebar.collapsed .sb-name { display: none; }

    .main { flex: 1; margin-left: 220px; transition: margin-left 0.25s; position: relative; z-index: 1; display: flex; flex-direction: column; }
    .main.expanded { margin-left: 56px; }

    .topbar {
        background: rgba(255,255,255,0.08); backdrop-filter: blur(16px);
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding: 14px 24px; display: flex; align-items: center; justify-content: space-between;
        position: sticky; top: 0; z-index: 40;
    }
    .topbar h1 { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: #fff; letter-spacing: -0.02em; }
    .topbar p { font-size: 0.78rem; color: rgba(255,255,255,0.55); margin-top: 1px; }

    .content { padding: 28px 24px; flex: 1; }

    .profile-grid {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 20px;
        max-width: 1000px;
    }

    .card {
        background: rgba(255,255,255,0.08); backdrop-filter: blur(16px);
        border: 1px solid rgba(255,255,255,0.12); border-radius: 14px;
        overflow: hidden;
    }

    .card-header {
        padding: 16px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.08);
        font-size: 0.82rem; font-weight: 600; color: rgba(255,255,255,0.7);
        text-transform: uppercase; letter-spacing: 0.08em;
        display: flex; align-items: center; gap: 8px;
    }
    .card-header i { color: var(--accent); font-size: 15px; }

    .card-body { padding: 22px 20px; }

    .avatar-wrap {
        display: flex; flex-direction: column; align-items: center; gap: 14px;
        padding: 28px 20px 20px;
    }

    .avatar-photo-wrap {
        position: relative;
        width: 90px; height: 90px;
        cursor: pointer;
    }
    .avatar-photo-wrap:hover .avatar-overlay { opacity: 1; }

    .avatar-photo {
        width: 90px; height: 90px; border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(200,75,47,0.5);
        box-shadow: 0 0 0 4px rgba(200,75,47,0.12);
        display: block;
        transition: filter 0.2s;
    }
    .avatar-photo-wrap:hover .avatar-photo { filter: brightness(0.7); }

    .avatar-overlay {
        position: absolute; inset: 0; border-radius: 50%;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: 2px; opacity: 0; transition: opacity 0.2s;
        pointer-events: none;
    }
    .avatar-overlay i { font-size: 18px; color: #fff; }
    .avatar-overlay span { font-size: 0.65rem; color: rgba(255,255,255,0.85); font-weight: 500; letter-spacing: 0.03em; }

    .avatar-name {
        font-family: 'Playfair Display', serif;
        font-size: 1.1rem; font-weight: 700; color: #fff;
        text-align: center; letter-spacing: -0.02em;
    }
    .avatar-email { font-size: 0.78rem; color: var(--text-muted); text-align: center; }

    .avatar-actions { display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; }

    .btn-avatar-upload {
        padding: 7px 14px; border-radius: 8px;
        background: var(--accent-light); border: 1px solid rgba(200,75,47,0.35);
        color: #e8714f; font-family: 'DM Sans', sans-serif;
        font-size: 0.78rem; font-weight: 500; cursor: pointer;
        display: flex; align-items: center; gap: 5px;
        transition: background 0.15s, border-color 0.15s;
    }
    .btn-avatar-upload:hover { background: rgba(200,75,47,0.22); border-color: rgba(200,75,47,0.6); }

    .btn-avatar-reset {
        padding: 7px 14px; border-radius: 8px;
        background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.15);
        color: rgba(255,255,255,0.5); font-family: 'DM Sans', sans-serif;
        font-size: 0.78rem; font-weight: 500; cursor: pointer;
        display: flex; align-items: center; gap: 5px;
        transition: background 0.15s, color 0.15s, border-color 0.15s;
    }
    .btn-avatar-reset:hover { background: rgba(255,255,255,0.1); color: #fff; border-color: rgba(255,255,255,0.3); }

    .info-list { display: flex; flex-direction: column; gap: 0; }

    .info-item {
        display: flex; align-items: flex-start; gap: 12px;
        padding: 13px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .info-item:last-child { border-bottom: none; }

    .info-icon {
        width: 32px; height: 32px; border-radius: 8px;
        background: var(--accent-light); border: 1px solid rgba(200,75,47,0.2);
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; color: #e8714f; flex-shrink: 0; margin-top: 1px;
    }

    .info-label { font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 2px; }
    .info-value { font-size: 0.88rem; color: #fff; font-weight: 500; line-height: 1.4; }
    .info-value.empty { color: var(--text-muted); font-style: italic; font-weight: 300; }

    .badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 10px; border-radius: 20px; font-size: 0.74rem; font-weight: 500;
    }
    .badge-admin    { background: rgba(254,249,195,0.15); color: #fde68a; }
    .badge-user     { background: rgba(243,244,246,0.1);  color: rgba(255,255,255,0.6); }
    .badge-active   { background: rgba(220,252,231,0.15); color: #86efac; }
    .badge-inactive { background: rgba(254,226,226,0.15); color: #fca5a5; }

    .tabs { display: flex; gap: 4px; padding: 16px 20px 0; border-bottom: 1px solid rgba(255,255,255,0.08); }
    .tab-btn {
        padding: 8px 16px; border-radius: 8px 8px 0 0;
        font-family: 'DM Sans', sans-serif; font-size: 0.82rem; font-weight: 500;
        color: rgba(255,255,255,0.45); background: none; border: none; cursor: pointer;
        transition: color 0.15s, background 0.15s; border-bottom: 2px solid transparent;
        margin-bottom: -1px;
    }
    .tab-btn.active { color: #e8714f; border-bottom-color: var(--accent); background: rgba(200,75,47,0.08); }
    .tab-btn:hover:not(.active) { color: rgba(255,255,255,0.7); background: rgba(255,255,255,0.04); }

    .tab-pane { display: none; padding: 24px 20px; }
    .tab-pane.active { display: block; }

    .form-group { margin-bottom: 18px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-label { display: block; font-size: 0.75rem; font-weight: 600; color: rgba(255,255,255,0.6); margin-bottom: 7px; text-transform: uppercase; letter-spacing: 0.07em; }
    .form-label span { color: var(--accent); margin-left: 2px; }

    .input-wrap { position: relative; }
    .input-wrap i.ico { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,0.3); font-size: 14px; pointer-events: none; }
    .input-wrap.textarea-wrap i.ico { top: 14px; transform: none; }

    .form-control {
        width: 100%; padding: 10px 12px 10px 38px;
        border: 1.5px solid rgba(255,255,255,0.15); border-radius: 9px;
        font-family: 'DM Sans', sans-serif; font-size: 0.86rem; color: #fff;
        background: rgba(255,255,255,0.07); outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control::placeholder { color: rgba(255,255,255,0.25); }
    .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(200,75,47,0.15); }
    .form-control.is-invalid { border-color: #f87171; }
    textarea.form-control { resize: vertical; min-height: 90px; padding-top: 10px; line-height: 1.5; }

    .pw-toggle {
        position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
        background: none; border: none; cursor: pointer;
        color: rgba(255,255,255,0.3); font-size: 15px;
        display: flex; align-items: center; transition: color 0.15s;
    }
    .pw-toggle:hover { color: rgba(255,255,255,0.7); }

    .field-error { font-size: 0.75rem; color: #f87171; margin-top: 5px; }

    .form-divider { height: 1px; background: rgba(255,255,255,0.08); margin: 20px 0; }

    .form-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 4px; }

    .btn-cancel {
        padding: 10px 18px; border: 1.5px solid rgba(255,255,255,0.15); border-radius: 8px;
        font-family: 'DM Sans', sans-serif; font-size: 0.84rem; color: rgba(255,255,255,0.5);
        background: none; cursor: pointer; transition: all 0.15s;
    }
    .btn-cancel:hover { border-color: rgba(255,255,255,0.4); color: #fff; }

    .btn-save {
        padding: 10px 22px; background: var(--accent); color: #fff; border: none; border-radius: 8px;
        font-family: 'DM Sans', sans-serif; font-size: 0.84rem; font-weight: 500; cursor: pointer;
        display: flex; align-items: center; gap: 6px; transition: background 0.2s;
    }
    .btn-save:hover { background: var(--accent-dark); }

    .password-strength { margin-top: 6px; }
    .strength-bar { height: 4px; border-radius: 2px; background: rgba(255,255,255,0.1); overflow: hidden; margin-bottom: 4px; }
    .strength-fill { height: 100%; border-radius: 2px; transition: width 0.3s, background 0.3s; width: 0%; }
    .strength-text { font-size: 0.72rem; color: var(--text-muted); }

    .toast-wrap { position: fixed; bottom: 20px; right: 20px; display: flex; flex-direction: column; gap: 8px; z-index: 999; }
    .toast {
        padding: 12px 18px; border-radius: 10px; font-size: 0.82rem;
        display: flex; align-items: center; gap: 8px;
        animation: toastIn 0.25s ease; box-shadow: 0 4px 20px rgba(0,0,0,0.4);
        color: #fff; backdrop-filter: blur(10px);
    }
    .toast.success { background: rgba(22,101,52,0.9); }
    .toast.error   { background: rgba(153,27,27,0.9); }
    @keyframes toastIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: none; } }

    .mobile-bar {
        display: none; background: rgba(10,8,6,0.85); backdrop-filter: blur(12px);
        padding: 12px 16px; align-items: center; justify-content: space-between;
        position: sticky; top: 0; z-index: 50; border-bottom: 1px solid rgba(255,255,255,0.07);
    }
    .btn-menu { background: none; border: none; color: #fff; font-size: 20px; cursor: pointer; display: flex; align-items: center; }
    .mob-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 90; }
    .mob-overlay.open { display: block; }
    .mob-drawer {
        position: fixed; top: 0; left: -240px; width: 220px; height: 100%;
        background: rgba(10,8,6,0.95); backdrop-filter: blur(12px);
        z-index: 91; transition: left 0.25s; overflow-y: auto; display: flex; flex-direction: column;
    }
    .mob-drawer.open { left: 0; }

    .overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); z-index: 100; display: none; align-items: center; justify-content: center; padding: 16px; }
    .overlay.open { display: flex; }
    .modal-reset {
        background: rgba(20,16,12,0.95); backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.12); border-radius: 14px;
        width: 100%; max-width: 360px; padding: 32px 28px;
        text-align: center; animation: modalIn 0.22s cubic-bezier(0.22,1,0.36,1);
    }
    @keyframes modalIn { from { opacity: 0; transform: scale(0.95) translateY(12px); } to { opacity: 1; transform: none; } }
    .reset-icon {
        width: 56px; height: 56px; border-radius: 50%;
        background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 18px; font-size: 24px; color: rgba(255,255,255,0.6);
    }
    .reset-title { font-family: 'Playfair Display', serif; font-size: 1.15rem; font-weight: 700; color: #fff; margin-bottom: 8px; letter-spacing: -0.02em; }
    .reset-sub { font-size: 0.82rem; color: rgba(255,255,255,0.45); line-height: 1.6; margin-bottom: 24px; }
    .reset-preview { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255,255,255,0.12); margin: 0 auto 20px; display: block; }
    .reset-footer { display: flex; gap: 10px; justify-content: center; }
    .btn-reset-cancel {
        padding: 10px 20px; border: 1.5px solid rgba(255,255,255,0.15); border-radius: 8px;
        font-family: 'DM Sans', sans-serif; font-size: 0.84rem; color: rgba(255,255,255,0.5);
        background: none; cursor: pointer; transition: all 0.15s; flex: 1;
    }
    .btn-reset-cancel:hover { border-color: rgba(255,255,255,0.4); color: #fff; }
    .btn-reset-confirm {
        padding: 10px 20px; background: rgba(255,255,255,0.1); border: 1.5px solid rgba(255,255,255,0.2);
        color: #fff; border-radius: 8px; font-family: 'DM Sans', sans-serif;
        font-size: 0.84rem; font-weight: 500; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 6px;
        transition: background 0.2s, border-color 0.2s; flex: 1;
    }
    .btn-reset-confirm:hover { background: rgba(255,255,255,0.16); border-color: rgba(255,255,255,0.35); }

    .avatar-spinner {
        position: absolute; inset: 0; border-radius: 50%;
        background: rgba(10,8,6,0.7);
        display: none; align-items: center; justify-content: center;
    }
    .avatar-spinner.show { display: flex; }
    .spinner-ring {
        width: 28px; height: 28px; border-radius: 50%;
        border: 3px solid rgba(255,255,255,0.15);
        border-top-color: #e8714f;
        animation: spin 0.7s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    @media (max-width: 900px) {
        .profile-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .sidebar { display: none; }
        .main { margin-left: 0 !important; }
        .mobile-bar { display: flex; }
        .form-row { grid-template-columns: 1fr; }
    }
    @media (max-width: 480px) {
        .content { padding: 16px; }
    }
</style>

<div class="bg-photo"></div>
<div class="mob-overlay" id="mobOverlay" onclick="closeMob()"></div>
<div class="mob-drawer" id="mobDrawer">
    <div class="sb-brand" style="padding:18px 14px 14px;">
        <div class="sb-logo"><i class="bi bi-calendar-event-fill"></i></div>
        <div class="sb-name">Gather<span>Ly</span></div>
    </div>
    <div class="sb-section">
        <a href="/landing" class="sb-item"><i class="bi bi-house-fill"></i><span>Home</span></a>
        <a href="/profile" class="sb-item active"><i class="bi bi-person-circle"></i><span>Profile</span></a>
        <a href="/users" class="sb-item"><i class="bi bi-grid"></i><span>Dashboard</span></a>
    </div>
</div>

<div class="shell">
    <div class="sidebar" id="sidebar">
        <div class="sb-brand">
            <div class="sb-logo"><i class="bi bi-calendar-event-fill"></i></div>
            <div class="sb-name">Gather<span>Ly</span></div>
        </div>
        <div class="sb-section">
            <a href="/landing" class="sb-item"><i class="bi bi-house-fill"></i><span>Home</span></a>
            <a href="/profile" class="sb-item active"><i class="bi bi-person-circle"></i><span>Profile</span></a>
            <a href="/users" class="sb-item"><i class="bi bi-grid"></i><span>Dashboard</span></a>
        </div>
        <button class="sb-toggle" onclick="toggleSidebar()">
            <i class="bi bi-layout-sidebar-reverse" id="sbIcon"></i>
            <span>Collapse</span>
        </button>
    </div>

    <div class="main" id="mainContent">
        <div class="mobile-bar">
            <div style="display:flex;align-items:center;gap:10px;">
                <div class="sb-logo" style="width:28px;height:28px;font-size:13px;border-radius:7px;"><i class="bi bi-calendar-event-fill"></i></div>
                <span class="sb-name" style="font-size:0.95rem;">Gather<span style="color:var(--accent)">Ly</span></span>
            </div>
            <button class="btn-menu" onclick="openMob()"><i class="bi bi-list"></i></button>
        </div>

        <div class="topbar">
            <div>
                <h1>My Profile</h1>
                <p>Manage your personal information and password</p>
            </div>
        </div>

        <div class="content">
            <div class="profile-grid">

                <div style="display:flex;flex-direction:column;gap:20px;">

                    <div class="card">
                        <div class="avatar-wrap">
                            <div class="avatar-photo-wrap"
                                 onclick="document.getElementById('avatarInput').click()"
                                 title="Click to change photo">

                                <img src="{{ $user->avatar ? route('avatar.serve', ['filename' => basename($user->avatar)]) : asset('images/blank.jpg') }}"
                                     alt="Profile photo"
                                     class="avatar-photo"
                                     id="avatarImg">

                                <div class="avatar-overlay">
                                    <i class="bi bi-camera-fill"></i>
                                    <span>Change</span>
                                </div>

                                <div class="avatar-spinner" id="avatarSpinner">
                                    <div class="spinner-ring"></div>
                                </div>
                            </div>

                            <input type="file" id="avatarInput" accept="image/*"
                                   style="display:none" onchange="handleAvatarPick(this)">

                            <form id="avatarUploadForm"
                                  method="POST"
                                  action="{{ route('profile.avatar') }}"
                                  enctype="multipart/form-data"
                                  style="display:none">
                                @csrf
                                <input type="file" name="avatar" id="avatarHiddenInput">
                            </form>

                            <form id="avatarResetForm"
                                  method="POST"
                                  action="{{ route('profile.avatar.reset') }}"
                                  style="display:none">
                                @csrf
                                @method('DELETE')
                            </form>

                            <div>
                                <div class="avatar-name">{{ $user->name }}</div>
                                <div class="avatar-email">{{ $user->email }}</div>
                            </div>

                            <div class="avatar-actions">
                                <button type="button" class="btn-avatar-upload"
                                        onclick="document.getElementById('avatarInput').click()">
                                    <i class="bi bi-camera-fill"></i> Change Photo
                                </button>
                                @if($user->avatar)
                                    <button type="button" class="btn-avatar-reset"
                                            onclick="confirmResetAvatar()">
                                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                                    </button>
                                @endif
                            </div>

                            <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:center;">
                                @if($user->role === 'admin')
                                    <span class="badge badge-admin"><i class="bi bi-shield-check"></i> Admin</span>
                                @else
                                    <span class="badge badge-user"><i class="bi bi-person"></i> User</span>
                                @endif
                                @if(($user->status ?? 'active') === 'active')
                                    <span class="badge badge-active"><i class="bi bi-check-circle"></i> Active</span>
                                @else
                                    <span class="badge badge-inactive"><i class="bi bi-x-circle"></i> Inactive</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header"><i class="bi bi-info-circle"></i> Account Info</div>
                        <div class="info-list">
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-telephone"></i></div>
                                <div>
                                    <div class="info-label">Phone</div>
                                    <div class="info-value {{ $user->phone ? '' : 'empty' }}">
                                        {{ $user->phone ?? 'Not provided' }}
                                    </div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
                                <div>
                                    <div class="info-label">Address</div>
                                    <div class="info-value {{ $user->address ? '' : 'empty' }}">
                                        {{ $user->address ?? 'Not provided' }}
                                    </div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-chat-square-text"></i></div>
                                <div>
                                    <div class="info-label">Bio</div>
                                    <div class="info-value {{ $user->bio ? '' : 'empty' }}">
                                        {{ $user->bio ?? 'Not provided' }}
                                    </div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-calendar3"></i></div>
                                <div>
                                    <div class="info-label">Member Since</div>
                                    <div class="info-value">{{ $user->created_at->format('M d, Y') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="tabs">
                        <button class="tab-btn active" onclick="switchTab('info', this)">
                            <i class="bi bi-person"></i> Personal Info
                        </button>
                        <button class="tab-btn" onclick="switchTab('password', this)">
                            <i class="bi bi-lock"></i> Change Password
                        </button>
                    </div>

                    <div class="tab-pane active" id="tab-info">
                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Full Name <span>*</span></label>
                                    <div class="input-wrap">
                                        <i class="bi bi-person ico"></i>
                                        <input type="text" name="name"
                                               class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                               placeholder="Juan dela Cruz"
                                               value="{{ old('name', $user->name) }}">
                                    </div>
                                    @error('name') <div class="field-error">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Email Address <span>*</span></label>
                                    <div class="input-wrap">
                                        <i class="bi bi-envelope ico"></i>
                                        <input type="email" name="email"
                                               class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                               placeholder="you@example.com"
                                               value="{{ old('email', $user->email) }}">
                                    </div>
                                    @error('email') <div class="field-error">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Phone Number</label>
                                    <div class="input-wrap">
                                        <i class="bi bi-telephone ico"></i>
                                        <input type="text" name="phone"
                                               class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                                               placeholder="+63 912 345 6789"
                                               value="{{ old('phone', $user->phone) }}">
                                    </div>
                                    @error('phone') <div class="field-error">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Address</label>
                                    <div class="input-wrap">
                                        <i class="bi bi-geo-alt ico"></i>
                                        <input type="text" name="address"
                                               class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}"
                                               placeholder="City, Province"
                                               value="{{ old('address', $user->address) }}">
                                    </div>
                                    @error('address') <div class="field-error">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Bio</label>
                                <div class="input-wrap textarea-wrap">
                                    <i class="bi bi-chat-square-text ico"></i>
                                    <textarea name="bio"
                                              class="form-control {{ $errors->has('bio') ? 'is-invalid' : '' }}"
                                              placeholder="Tell us a little about yourself…">{{ old('bio', $user->bio) }}</textarea>
                                </div>
                                @error('bio') <div class="field-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-divider"></div>

                            <div class="form-actions">
                                <button type="reset" class="btn-cancel">Reset</button>
                                <button type="submit" class="btn-save">
                                    <i class="bi bi-floppy"></i> Save Changes
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane" id="tab-password">
                        <form method="POST" action="{{ route('profile.password') }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label class="form-label">Current Password <span>*</span></label>
                                <div class="input-wrap">
                                    <i class="bi bi-lock ico"></i>
                                    <input type="password" name="current_password" id="currentPw"
                                           class="form-control {{ $errors->has('current_password') ? 'is-invalid' : '' }}"
                                           placeholder="Enter your current password"
                                           style="padding-right:38px;">
                                    <button type="button" class="pw-toggle" onclick="togglePw('currentPw','currentPwI')">
                                        <i class="bi bi-eye" id="currentPwI"></i>
                                    </button>
                                </div>
                                @error('current_password') <div class="field-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-divider"></div>

                            <div class="form-group">
                                <label class="form-label">New Password <span>*</span></label>
                                <div class="input-wrap">
                                    <i class="bi bi-lock ico"></i>
                                    <input type="password" name="new_password" id="newPw"
                                           class="form-control {{ $errors->has('new_password') ? 'is-invalid' : '' }}"
                                           placeholder="Min. 8 characters"
                                           style="padding-right:38px;"
                                           oninput="checkStrength(this.value)">
                                    <button type="button" class="pw-toggle" onclick="togglePw('newPw','newPwI')">
                                        <i class="bi bi-eye" id="newPwI"></i>
                                    </button>
                                </div>
                                <div class="password-strength">
                                    <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                                    <div class="strength-text" id="strengthText"></div>
                                </div>
                                @error('new_password') <div class="field-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Confirm New Password <span>*</span></label>
                                <div class="input-wrap">
                                    <i class="bi bi-lock ico"></i>
                                    <input type="password" name="new_password_confirmation" id="confirmPw"
                                           class="form-control"
                                           placeholder="Re-enter new password"
                                           style="padding-right:38px;">
                                    <button type="button" class="pw-toggle" onclick="togglePw('confirmPw','confirmPwI')">
                                        <i class="bi bi-eye" id="confirmPwI"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-divider"></div>

                            <div class="form-actions">
                                <button type="reset" class="btn-cancel" onclick="resetStrength()">Reset</button>
                                <button type="submit" class="btn-save">
                                    <i class="bi bi-shield-lock"></i> Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="overlay" id="resetOverlay">
    <div class="modal-reset">
        <div class="reset-icon"><i class="bi bi-arrow-counterclockwise"></i></div>
        <div class="reset-title">Reset Profile Photo</div>
        <img src="{{ $user->avatar ? Storage::url($user->avatar) : asset('images/blank.jpg') }}"
             alt="Current photo" class="reset-preview" id="resetPreviewImg">
        <div class="reset-sub">Your current photo will be removed and replaced with the default image. This cannot be undone.</div>
        <div class="reset-footer">
            <button type="button" class="btn-reset-cancel" onclick="closeResetModal()">Cancel</button>
            <button type="button" class="btn-reset-confirm" onclick="doReset()">
                <i class="bi bi-arrow-counterclockwise"></i> Reset Photo
            </button>
        </div>
    </div>
</div>

<div class="toast-wrap" id="toastWrap"></div>

<script>
    @if(session('toast_success'))
        showToast(@json(session('toast_success')), 'success');
    @endif
    @if(session('toast_error'))
        showToast(@json(session('toast_error')), 'error');
    @endif
    @if(session('open_password') || $errors->has('current_password') || $errors->has('new_password'))
        document.addEventListener('DOMContentLoaded', function() {
            switchTab('password', document.querySelectorAll('.tab-btn')[1]);
        });
    @endif

    function switchTab(name, btn) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('tab-' + name).classList.add('active');
        btn.classList.add('active');
    }

    function togglePw(inputId, iconId) {
        const inp = document.getElementById(inputId);
        const ico = document.getElementById(iconId);
        inp.type = inp.type === 'password' ? 'text' : 'password';
        ico.className = inp.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    }

    function checkStrength(val) {
        const fill = document.getElementById('strengthFill');
        const text = document.getElementById('strengthText');
        if (!val) { fill.style.width = '0%'; text.textContent = ''; return; }
        let score = 0;
        if (val.length >= 8)  score++;
        if (val.length >= 12) score++;
        if (/[a-z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        const levels = [
            { w: '20%', c: '#ef4444', t: 'Very weak' },
            { w: '40%', c: '#f97316', t: 'Weak' },
            { w: '60%', c: '#eab308', t: 'Fair' },
            { w: '80%', c: '#84cc16', t: 'Strong' },
            { w: '100%', c: '#22c55e', t: 'Very strong' },
        ];
        const l = levels[Math.min(score - 1, 4)] || levels[0];
        fill.style.width = l.w;
        fill.style.background = l.c;
        text.textContent = l.t;
        text.style.color = l.c;
    }

    function resetStrength() {
        document.getElementById('strengthFill').style.width = '0%';
        document.getElementById('strengthText').textContent = '';
    }

    function handleAvatarPick(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];

        if (file.size > 2 * 1024 * 1024) {
            showToast('Image must be under 2 MB.', 'error');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarImg').src = e.target.result;
        };
        reader.readAsDataURL(file);

        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('avatarHiddenInput').files = dt.files;

        document.getElementById('avatarSpinner').classList.add('show');
        document.getElementById('avatarUploadForm').submit();
    }

    function confirmResetAvatar() {
        document.getElementById('resetOverlay').classList.add('open');
    }

    function closeResetModal() {
        document.getElementById('resetOverlay').classList.remove('open');
    }

    function doReset() {
        document.getElementById('avatarResetForm').submit();
    }

    document.getElementById('resetOverlay').addEventListener('click', function(e) {
        if (e.target === this) closeResetModal();
    });

    function showToast(msg, type = 'info') {
        const wrap = document.getElementById('toastWrap');
        const t = document.createElement('div');
        t.className = 'toast ' + type;
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-x-circle-fill';
        t.innerHTML = `<i class="bi ${icon}"></i> ${msg}`;
        wrap.appendChild(t);
        setTimeout(() => t.remove(), 3500);
    }

    function toggleSidebar() {
        const sb   = document.getElementById('sidebar');
        const main = document.getElementById('mainContent');
        const ico  = document.getElementById('sbIcon');
        sb.classList.toggle('collapsed');
        main.classList.toggle('expanded');
        ico.className = sb.classList.contains('collapsed')
            ? 'bi bi-layout-sidebar'
            : 'bi bi-layout-sidebar-reverse';
    }

    function openMob() {
        document.getElementById('mobDrawer').classList.add('open');
        document.getElementById('mobOverlay').classList.add('open');
    }
    function closeMob() {
        document.getElementById('mobDrawer').classList.remove('open');
        document.getElementById('mobOverlay').classList.remove('open');
    }
</script>
@endsection