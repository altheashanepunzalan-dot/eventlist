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

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body { font-family: 'DM Sans', sans-serif; background: var(--paper); }

    .shell { display: flex; min-height: 100vh; font-family: 'DM Sans', sans-serif; position: relative; }

    .bg-photo {
        position: fixed; inset: 0;
        background-image: url('/images/wallpaper.webp');
        background-size: cover; background-position: center; z-index: 0;
    }
    .bg-photo::after { content: ''; position: absolute; inset: 0; background: rgba(10,8,6,0.72); }

    .sidebar {
        width: 220px; flex-shrink: 0;
        background: rgba(10,8,6,0.85); backdrop-filter: blur(12px);
        border-right: 1px solid rgba(255,255,255,0.07);
        display: flex; flex-direction: column;
        transition: width 0.25s; overflow: hidden;
        position: fixed; top: 0; left: 0; height: 100vh; z-index: 50;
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
    .sidebar.collapsed .sb-toggle span, .sidebar.collapsed .sb-item span, .sidebar.collapsed .sb-name { display: none; }

    .main { flex: 1; display: flex; flex-direction: column; min-width: 0; margin-left: 220px; transition: margin-left 0.25s; position: relative; z-index: 1; }
    .main.expanded { margin-left: 56px; }

    .topbar {
        background: rgba(255,255,255,0.08); backdrop-filter: blur(16px);
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding: 14px 24px; display: flex; align-items: center; justify-content: space-between;
        gap: 12px; flex-wrap: wrap; position: sticky; top: 0; z-index: 40;
    }
    .topbar-left h1 { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: #fff; letter-spacing: -0.02em; }
    .topbar-left p { font-size: 0.78rem; color: rgba(255,255,255,0.55); margin-top: 1px; }
    .topbar-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

    .search-wrap { position: relative; }
    .search-wrap i { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,0.4); font-size: 15px; }
    .search-input {
        padding: 8px 12px 8px 34px; border: 1.5px solid rgba(255,255,255,0.15); border-radius: 8px;
        font-family: 'DM Sans', sans-serif; font-size: 0.83rem; color: #fff;
        background: rgba(255,255,255,0.1); outline: none; width: 210px; transition: border-color 0.2s;
    }
    .search-input::placeholder { color: rgba(255,255,255,0.35); }
    .search-input:focus { border-color: var(--accent); }

    .btn-add {
        padding: 8px 16px; background: var(--accent); color: #fff; border: none; border-radius: 8px;
        font-family: 'DM Sans', sans-serif; font-size: 0.84rem; font-weight: 500; cursor: pointer;
        display: flex; align-items: center; gap: 6px; transition: background 0.2s;
    }
    .btn-add:hover { background: var(--accent-dark); }

    .content { padding: 24px; flex: 1; }

    .stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 14px; margin-bottom: 24px; }
    .stat-card {
        background: rgba(255,255,255,0.1); backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.15); border-radius: 10px; padding: 14px 16px;
    }
    .stat-label { font-size: 0.72rem; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 6px; }
    .stat-val { font-size: 1.5rem; font-weight: 700; color: #fff; letter-spacing: -0.03em; }
    .stat-sub { font-size: 0.72rem; color: rgba(255,255,255,0.4); margin-top: 2px; }

    .table-wrap {
        background: rgba(255,255,255,0.08); backdrop-filter: blur(16px);
        border: 1px solid rgba(255,255,255,0.12); border-radius: 12px; overflow: hidden;
    }
    .table-head {
        padding: 14px 20px; border-bottom: 1px solid rgba(255,255,255,0.1);
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
    }
    .table-head-title { font-size: 0.9rem; font-weight: 600; color: #fff; }
    .filter-wrap { display: flex; gap: 8px; flex-wrap: wrap; }
    .filter-btn {
        padding: 5px 12px; border: 1.5px solid rgba(255,255,255,0.15); border-radius: 6px;
        font-family: 'DM Sans', sans-serif; font-size: 0.75rem; color: rgba(255,255,255,0.5);
        cursor: pointer; background: transparent; transition: border-color 0.15s, color 0.15s; white-space: nowrap;
        text-decoration: none; display: inline-block;
    }
    .filter-btn.active { border-color: var(--accent); color: #e8714f; background: rgba(200,75,47,0.12); }

    .tbl-scroll { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 0.84rem; }
    thead th {
        text-align: left; padding: 10px 16px; font-size: 0.72rem; font-weight: 600;
        color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 0.08em;
        background: rgba(0,0,0,0.15); border-bottom: 1px solid rgba(255,255,255,0.08); white-space: nowrap;
    }
    tbody tr { border-bottom: 1px solid rgba(255,255,255,0.05); transition: background 0.12s; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: rgba(255,255,255,0.05); }
    tbody td { padding: 12px 16px; color: #fff; vertical-align: middle; }

    .avatar {
        width: 34px; height: 34px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.72rem; font-weight: 600; flex-shrink: 0;
        overflow: hidden;
    }
    .avatar img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }
    .avatar-initials {
        width: 34px; height: 34px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.72rem; font-weight: 600; flex-shrink: 0;
    }
    .cell-user { display: flex; align-items: center; gap: 10px; }
    .cell-name { font-weight: 500; font-size: 0.84rem; color: #fff; white-space: nowrap; }
    .cell-email { font-size: 0.76rem; color: rgba(255,255,255,0.45); white-space: nowrap; }

    .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 0.74rem; font-weight: 500; white-space: nowrap; }
    .badge-male     { background: rgba(219,234,254,0.15); color: #93c5fd; }
    .badge-female   { background: rgba(252,231,243,0.15); color: #f9a8d4; }
    .badge-other    { background: rgba(243,232,255,0.15); color: #d8b4fe; }
    .badge-admin    { background: rgba(254,249,195,0.15); color: #fde68a; }
    .badge-user     { background: rgba(243,244,246,0.1);  color: rgba(255,255,255,0.6); }
    .badge-active   { background: rgba(220,252,231,0.15); color: #86efac; }
    .badge-inactive { background: rgba(254,226,226,0.15); color: #fca5a5; }

    .actions { display: flex; gap: 6px; justify-content: flex-end; }
    .btn-icon {
        width: 30px; height: 30px; border-radius: 6px; border: 1.5px solid rgba(255,255,255,0.15);
        background: none; cursor: pointer; display: flex; align-items: center; justify-content: center;
        color: rgba(255,255,255,0.45); font-size: 14px; transition: all 0.15s;
    }
    .btn-icon:hover { border-color: var(--accent); color: #e8714f; background: rgba(200,75,47,0.12); }
    .btn-icon.del:hover { border-color: #ef4444; color: #ef4444; background: rgba(239,68,68,0.12); }

    .pagination { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-top: 1px solid rgba(255,255,255,0.08); flex-wrap: wrap; gap: 8px; }
    .pag-info { font-size: 0.78rem; color: rgba(255,255,255,0.4); }
    .pag-btns { display: flex; gap: 4px; }
    .pag-btn {
        padding: 5px 10px; border: 1.5px solid rgba(255,255,255,0.15); border-radius: 6px;
        font-family: 'DM Sans', sans-serif; font-size: 0.78rem; cursor: pointer; background: none;
        color: rgba(255,255,255,0.5); transition: all 0.15s; text-decoration: none; display: inline-flex; align-items: center;
    }
    .pag-btn:hover { border-color: var(--accent); color: #e8714f; }
    .pag-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }

    .overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); z-index: 100; display: none; align-items: center; justify-content: center; padding: 16px; }
    .overlay.open { display: flex; }
    .modal {
        background: rgba(20,16,12,0.92); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.12);
        border-radius: 14px; width: 100%; max-width: 500px; max-height: 90vh; overflow-y: auto;
        padding: 28px 28px 24px; animation: modalIn 0.22s cubic-bezier(0.22,1,0.36,1);
    }
    @keyframes modalIn { from { opacity: 0; transform: scale(0.95) translateY(12px); } to { opacity: 1; transform: none; } }
    .modal-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 22px; }
    .modal-title { font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 700; color: #fff; letter-spacing: -0.02em; }
    .modal-sub { font-size: 0.78rem; color: rgba(255,255,255,0.45); margin-top: 3px; }
    .btn-close { background: none; border: none; cursor: pointer; color: rgba(255,255,255,0.4); font-size: 20px; display: flex; align-items: center; padding: 2px; transition: color 0.15s; }
    .btn-close:hover { color: #fff; }

    .mform-group { margin-bottom: 16px; }
    .mform-label { display: block; font-size: 0.78rem; font-weight: 500; color: rgba(255,255,255,0.7); margin-bottom: 7px; }
    .mform-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .minput-wrap { position: relative; }
    .minput-wrap i.ico { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,0.3); font-size: 14px; pointer-events: none; }
    .mform-control {
        width: 100%; padding: 10px 12px 10px 38px; border: 1.5px solid rgba(255,255,255,0.15); border-radius: 8px;
        font-family: 'DM Sans', sans-serif; font-size: 0.85rem; color: #fff;
        background: rgba(255,255,255,0.07); outline: none; transition: border-color 0.2s, box-shadow 0.2s;
    }
    .mform-control::placeholder { color: rgba(255,255,255,0.25); }
    .mform-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(200,75,47,0.15); }
    .mform-control.is-invalid { border-color: #f87171; }

    .pw-toggle { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: rgba(255,255,255,0.3); font-size: 15px; display: flex; align-items: center; transition: color 0.15s; }
    .pw-toggle:hover { color: rgba(255,255,255,0.7); }

    .field-error { font-size: 0.75rem; color: #f87171; margin-top: 5px; }

    .seg-group { display: grid; gap: 8px; }
    .seg-group.cols3 { grid-template-columns: repeat(3, 1fr); }
    .seg-group.cols2 { grid-template-columns: repeat(2, 1fr); }
    .seg-opt { position: relative; }
    .seg-opt input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
    .seg-lbl {
        display: flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 8px;
        border: 1.5px solid rgba(255,255,255,0.15); border-radius: 8px; cursor: pointer;
        font-size: 0.78rem; color: rgba(255,255,255,0.45); transition: all 0.15s;
        background: rgba(255,255,255,0.05); user-select: none; font-family: 'DM Sans', sans-serif;
    }
    .seg-lbl i { font-size: 15px; }
    .seg-lbl:hover { border-color: rgba(255,255,255,0.3); }
    .seg-opt input[type="radio"]:checked + .seg-lbl { border-color: var(--accent); background: rgba(200,75,47,0.18); color: #e8714f; box-shadow: 0 0 0 3px rgba(200,75,47,0.12); }

    .modal-footer { display: flex; gap: 10px; justify-content: flex-end; margin-top: 22px; padding-top: 18px; border-top: 1px solid rgba(255,255,255,0.1); }
    .btn-cancel { padding: 10px 18px; border: 1.5px solid rgba(255,255,255,0.15); border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 0.84rem; color: rgba(255,255,255,0.5); background: none; cursor: pointer; transition: all 0.15s; }
    .btn-cancel:hover { border-color: rgba(255,255,255,0.4); color: #fff; }
    .btn-save { padding: 10px 22px; background: var(--accent); color: #fff; border: none; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 0.84rem; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: background 0.2s; }
    .btn-save:hover { background: var(--accent-dark); }

    .confirm-modal { max-width: 360px; text-align: center; padding: 32px 28px; }
    .confirm-icon { width: 52px; height: 52px; background: rgba(239,68,68,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 22px; color: #ef4444; }
    .confirm-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: #fff; margin-bottom: 8px; }
    .confirm-sub { font-size: 0.82rem; color: rgba(255,255,255,0.45); line-height: 1.6; }
    .btn-danger { padding: 10px 22px; background: #dc2626; color: #fff; border: none; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 0.84rem; font-weight: 500; cursor: pointer; transition: background 0.2s; }
    .btn-danger:hover { background: #b91c1c; }

    .toast-wrap { position: fixed; bottom: 20px; right: 20px; display: flex; flex-direction: column; gap: 8px; z-index: 999; }
    .toast { padding: 12px 18px; border-radius: 10px; font-size: 0.82rem; display: flex; align-items: center; gap: 8px; animation: toastIn 0.25s ease; box-shadow: 0 4px 20px rgba(0,0,0,0.4); color: #fff; backdrop-filter: blur(10px); }
    .toast.success { background: rgba(22,101,52,0.9); }
    .toast.error   { background: rgba(153,27,27,0.9); }
    @keyframes toastIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: none; } }

    .mobile-bar { display: none; background: rgba(10,8,6,0.85); backdrop-filter: blur(12px); padding: 12px 16px; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .btn-menu { background: none; border: none; color: #fff; font-size: 20px; cursor: pointer; display: flex; align-items: center; }
    .mob-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 90; }
    .mob-overlay.open { display: block; }
    .mob-drawer { position: fixed; top: 0; left: -240px; width: 220px; height: 100%; background: rgba(10,8,6,0.95); backdrop-filter: blur(12px); z-index: 91; transition: left 0.25s; overflow-y: auto; display: flex; flex-direction: column; }
    .mob-drawer.open { left: 0; }

    @media (max-width: 768px) {
        .sidebar { display: none; }
        .main { margin-left: 0 !important; }
        .mobile-bar { display: flex; }
        .topbar { flex-direction: column; align-items: flex-start; }
        .topbar-right { width: 100%; }
        .search-input { flex: 1; width: 100%; }
        .mform-row { grid-template-columns: 1fr; }
        .stats-row { grid-template-columns: 1fr 1fr; }
        thead th:nth-child(3), tbody td:nth-child(3) { display: none; }
    }
    @media (max-width: 480px) {
        .stats-row { grid-template-columns: 1fr 1fr; }
        .content { padding: 16px; }
        thead th:nth-child(4), tbody td:nth-child(4) { display: none; }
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
        <a href="/profile" class="sb-item"><i class="bi bi-person-circle"></i><span>Profile</span></a>
        <a href="/dashboard" class="sb-item"><i class="bi bi-grid"></i><span>Dashboard</span></a>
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
            <a href="/profile" class="sb-item"><i class="bi bi-person-circle"></i><span>Profile</span></a>
            <a href="/users" class="sb-item active"><i class="bi bi-grid"></i><span>Dashboard</span></a>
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
            <div class="topbar-left">
                <h1>User Management</h1>
            </div>
            <div class="topbar-right">
                <button class="btn-add" onclick="openAdd()">
                    <i class="bi bi-plus-lg"></i> Add User
                </button>
            </div>
        </div>

        <div class="content">
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-label">Total Users</div>
                    <div class="stat-val">{{ $stats['total'] }}</div>
                    <div class="stat-sub">registered accounts</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Active</div>
                    <div class="stat-val" style="color:#86efac">{{ $stats['active'] }}</div>
                    <div class="stat-sub">currently active</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Admins</div>
                    <div class="stat-val" style="color:#fde68a">{{ $stats['admins'] }}</div>
                    <div class="stat-sub">with admin access</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Inactive</div>
                    <div class="stat-val" style="color:#fca5a5">{{ $stats['inactive'] }}</div>
                    <div class="stat-sub">disabled accounts</div>
                </div>
            </div>

            <div class="table-wrap">
                <div class="table-head">
                    <span class="table-head-title">All Users</span>
                    <div class="filter-wrap">
                        @foreach(['all' => 'All', 'admin' => 'Admin', 'user' => 'User', 'active' => 'Active', 'inactive' => 'Inactive'] as $key => $label)
                            <a href="{{ route('users.index', array_merge(request()->only('search'), ['filter' => $key])) }}"
                               class="filter-btn {{ request('filter', 'all') === $key ? 'active' : '' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="tbl-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Gender</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $u)
                                @php
                                    $initials = collect(explode(' ', $u->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
                                    $avatarBg    = $u->gender === 'female' ? 'rgba(249,168,212,0.2)' : ($u->gender === 'male' ? 'rgba(147,197,253,0.2)' : 'rgba(216,180,254,0.2)');
                                    $avatarColor = $u->gender === 'female' ? '#f9a8d4' : ($u->gender === 'male' ? '#93c5fd' : '#d8b4fe');
                                @endphp
                                <tr>
                                    <td>
                                        <div class="cell-user">
                                            @if($u->avatar)
                                                <div class="avatar">
                                                    <img src="{{ route('avatar.serve', ['filename' => basename($u->avatar)]) }}" alt="{{ $u->name }}">
                                                </div>
                                            @else
                                                <div class="avatar-initials" style="background:{{ $avatarBg }};color:{{ $avatarColor }}">{{ $initials }}</div>
                                            @endif
                                            <div>
                                                <div class="cell-name">{{ $u->name }}</div>
                                                <div class="cell-email">{{ $u->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($u->gender === 'male')
                                            <span class="badge badge-male"><i class="bi bi-gender-male"></i> Male</span>
                                        @elseif($u->gender === 'female')
                                            <span class="badge badge-female"><i class="bi bi-gender-female"></i> Female</span>
                                        @else
                                            <span class="badge badge-other"><i class="bi bi-gender-ambiguous"></i> Other</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($u->role === 'admin')
                                            <span class="badge badge-admin"><i class="bi bi-shield-check"></i> Admin</span>
                                        @else
                                            <span class="badge badge-user"><i class="bi bi-person"></i> User</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($u->status === 'active')
                                            <span class="badge badge-active"><i class="bi bi-check-circle"></i> Active</span>
                                        @else
                                            <span class="badge badge-inactive"><i class="bi bi-x-circle"></i> Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <button class="btn-icon" title="Edit"
                                                onclick="openEdit({{ $u->id }}, {{ json_encode($u->name) }}, {{ json_encode($u->email) }}, '{{ $u->gender }}', '{{ $u->role }}', '{{ $u->status }}')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn-icon del" title="Delete" onclick="openDelete({{ $u->id }})">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center;padding:40px;color:rgba(255,255,255,0.35);font-size:0.84rem;">
                                        <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                                        No users found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    <span class="pag-info">
                        Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users
                    </span>
                    <div class="pag-btns">
                        @if($users->onFirstPage())
                            <span class="pag-btn" style="opacity:0.3;">‹</span>
                        @else
                            <a class="pag-btn" href="{{ $users->previousPageUrl() }}">‹</a>
                        @endif

                        @foreach(range(1, $users->lastPage()) as $page)
                            <a class="pag-btn {{ $users->currentPage() === $page ? 'active' : '' }}"
                               href="{{ $users->url($page) }}">{{ $page }}</a>
                        @endforeach

                        @if($users->hasMorePages())
                            <a class="pag-btn" href="{{ $users->nextPageUrl() }}">›</a>
                        @else
                            <span class="pag-btn" style="opacity:0.3;">›</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="overlay" id="userOverlay">
    <div class="modal">
        <div class="modal-header">
            <div>
                <div class="modal-title" id="modalTitle">Add User</div>
                <div class="modal-sub" id="modalSub">Fill in the details to create a new user</div>
            </div>
            <button class="btn-close" onclick="closeModal()"><i class="bi bi-x-lg"></i></button>
        </div>

        <form id="userForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="mform-group">
                <label class="mform-label">Full Name</label>
                <div class="minput-wrap">
                    <i class="bi bi-person ico"></i>
                    <input id="mName" name="name" class="mform-control" type="text" placeholder="Juan dela Cruz">
                </div>
                <div class="field-error" id="errName"></div>
            </div>

            <div class="mform-group">
                <label class="mform-label">Email Address</label>
                <div class="minput-wrap">
                    <i class="bi bi-envelope ico"></i>
                    <input id="mEmail" name="email" class="mform-control" type="email" placeholder="you@example.com">
                </div>
                <div class="field-error" id="errEmail"></div>
            </div>

            <div class="mform-row">
                <div class="mform-group">
                    <label class="mform-label">Password <span id="pwOptional" style="color:rgba(255,255,255,0.3);font-weight:400;">(optional on edit)</span></label>
                    <div class="minput-wrap">
                        <i class="bi bi-lock ico"></i>
                        <input id="mPw" name="password" class="mform-control" type="password" placeholder="Min. 8 characters" style="padding-right:36px;">
                        <button type="button" class="pw-toggle" onclick="togglePw('mPw','mPwI')">
                            <i class="bi bi-eye" id="mPwI"></i>
                        </button>
                    </div>
                    <div class="field-error" id="errPw"></div>
                </div>
                <div class="mform-group">
                    <label class="mform-label">Confirm Password</label>
                    <div class="minput-wrap">
                        <i class="bi bi-lock ico"></i>
                        <input id="mPwC" name="password_confirmation" class="mform-control" type="password" placeholder="Re-enter password" style="padding-right:36px;">
                        <button type="button" class="pw-toggle" onclick="togglePw('mPwC','mPwCI')">
                            <i class="bi bi-eye" id="mPwCI"></i>
                        </button>
                    </div>
                    <div class="field-error" id="errPwC"></div>
                </div>
            </div>

            <div class="mform-group">
                <label class="mform-label">Gender</label>
                <div class="seg-group cols3">
                    <div class="seg-opt">
                        <input type="radio" name="gender" id="gMale" value="male">
                        <label class="seg-lbl" for="gMale"><i class="bi bi-gender-male"></i> Male</label>
                    </div>
                    <div class="seg-opt">
                        <input type="radio" name="gender" id="gFemale" value="female">
                        <label class="seg-lbl" for="gFemale"><i class="bi bi-gender-female"></i> Female</label>
                    </div>
                    <div class="seg-opt">
                        <input type="radio" name="gender" id="gOther" value="other">
                        <label class="seg-lbl" for="gOther"><i class="bi bi-gender-ambiguous"></i> Other</label>
                    </div>
                </div>
                <div class="field-error" id="errGender"></div>
            </div>

            <div class="mform-row">
                <div class="mform-group">
                    <label class="mform-label">Role</label>
                    <div class="seg-group cols2">
                        <div class="seg-opt">
                            <input type="radio" name="role" id="rAdmin" value="admin">
                            <label class="seg-lbl" for="rAdmin"><i class="bi bi-shield-check"></i> Admin</label>
                        </div>
                        <div class="seg-opt">
                            <input type="radio" name="role" id="rUser" value="user">
                            <label class="seg-lbl" for="rUser"><i class="bi bi-person"></i> User</label>
                        </div>
                    </div>
                    <div class="field-error" id="errRole"></div>
                </div>
                <div class="mform-group">
                    <label class="mform-label">Status</label>
                    <div class="seg-group cols2">
                        <div class="seg-opt">
                            <input type="radio" name="status" id="sActive" value="active">
                            <label class="seg-lbl" for="sActive"><i class="bi bi-check-circle"></i> Active</label>
                        </div>
                        <div class="seg-opt">
                            <input type="radio" name="status" id="sInactive" value="inactive">
                            <label class="seg-lbl" for="sInactive"><i class="bi bi-x-circle"></i> Inactive</label>
                        </div>
                    </div>
                    <div class="field-error" id="errStatus"></div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn-save">
                    <i class="bi bi-floppy"></i>
                    <span id="saveBtnTxt">Create User</span>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="overlay" id="confirmOverlay">
    <div class="modal confirm-modal">
        <div class="confirm-icon"><i class="bi bi-trash3"></i></div>
        <div class="confirm-title">Delete User</div>
        <div class="confirm-sub">This action cannot be undone. The user and all associated data will be permanently removed.</div>
        <div class="modal-footer" style="justify-content:center;margin-top:20px;">
            <button class="btn-cancel" onclick="closeConfirm()">Cancel</button>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger"><i class="bi bi-trash3"></i> Delete</button>
            </form>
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

    @if($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('edit_id'))
                openEditFromSession();
            @else
                openAdd();
            @endif

            @foreach($errors->messages() as $field => $messages)
                showFieldErr('{{ $field }}', '{{ $messages[0] }}');
            @endforeach
        });
    @endif

    function showFieldErr(field, msg) {
        const map = { name:'errName', email:'errEmail', password:'errPw', password_confirmation:'errPwC', gender:'errGender', role:'errRole', status:'errStatus' };
        const el = document.getElementById(map[field] || '');
        if (el) { el.textContent = msg; el.style.display = 'block'; }
    }

    function openAdd() {
        document.getElementById('modalTitle').textContent   = 'Add User';
        document.getElementById('modalSub').textContent     = 'Fill in the details to create a new user';
        document.getElementById('saveBtnTxt').textContent   = 'Create User';
        document.getElementById('pwOptional').style.display = 'none';
        document.getElementById('userForm').action          = '{{ route("users.store") }}';
        document.getElementById('formMethod').value         = 'POST';
        clearModal();
        document.getElementById('userOverlay').classList.add('open');
    }

    function openEdit(id, name, email, gender, role, status) {
        document.getElementById('modalTitle').textContent   = 'Edit User';
        document.getElementById('modalSub').textContent     = 'Update the details for this user';
        document.getElementById('saveBtnTxt').textContent   = 'Save Changes';
        document.getElementById('pwOptional').style.display = 'inline';
        document.getElementById('userForm').action          = '/users/' + id;
        document.getElementById('formMethod').value         = 'PUT';
        clearModal();
        document.getElementById('mName').value  = name;
        document.getElementById('mEmail').value = email;
        const gr = document.querySelector(`input[name="gender"][value="${gender}"]`);
        if (gr) gr.checked = true;
        const rr = document.querySelector(`input[name="role"][value="${role}"]`);
        if (rr) rr.checked = true;
        const sr = document.querySelector(`input[name="status"][value="${status}"]`);
        if (sr) sr.checked = true;
        document.getElementById('userOverlay').classList.add('open');
    }

    function openEditFromSession() {
        openEdit(
            {{ session('edit_id', 'null') }},
            @json(old('name', '')),
            @json(old('email', '')),
            @json(old('gender', '')),
            @json(old('role', '')),
            @json(old('status', ''))
        );
    }

    function clearModal() {
        ['mName','mEmail','mPw','mPwC'].forEach(id => document.getElementById(id).value = '');
        document.querySelectorAll('input[name="gender"],input[name="role"],input[name="status"]').forEach(r => r.checked = false);
        ['errName','errEmail','errPw','errPwC','errGender','errRole','errStatus'].forEach(id => {
            const el = document.getElementById(id);
            if (el) { el.style.display = 'none'; el.textContent = ''; }
        });
        ['mPw','mPwC'].forEach(id => document.getElementById(id).type = 'password');
        document.getElementById('mPwI').className  = 'bi bi-eye';
        document.getElementById('mPwCI').className = 'bi bi-eye';
    }

    function closeModal() { document.getElementById('userOverlay').classList.remove('open'); }

    function openDelete(id) {
        document.getElementById('deleteForm').action = '/users/' + id;
        document.getElementById('confirmOverlay').classList.add('open');
    }

    function closeConfirm() { document.getElementById('confirmOverlay').classList.remove('open'); }

    function togglePw(inputId, iconId) {
        const inp = document.getElementById(inputId);
        const ico = document.getElementById(iconId);
        inp.type  = inp.type === 'password' ? 'text' : 'password';
        ico.className = inp.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    }

    function showToast(msg, type = 'info') {
        const wrap = document.getElementById('toastWrap');
        const t    = document.createElement('div');
        t.className = 'toast ' + type;
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-x-circle-fill';
        t.innerHTML = `<i class="bi ${icon}"></i> ${msg}`;
        wrap.appendChild(t);
        setTimeout(() => t.remove(), 3000);
    }

    function toggleSidebar() {
        const sb   = document.getElementById('sidebar');
        const main = document.getElementById('mainContent');
        const ico  = document.getElementById('sbIcon');
        sb.classList.toggle('collapsed');
        main.classList.toggle('expanded');
        ico.className = sb.classList.contains('collapsed') ? 'bi bi-layout-sidebar' : 'bi bi-layout-sidebar-reverse';
    }

    function openMob() {
        document.getElementById('mobDrawer').classList.add('open');
        document.getElementById('mobOverlay').classList.add('open');
    }

    function closeMob() {
        document.getElementById('mobDrawer').classList.remove('open');
        document.getElementById('mobOverlay').classList.remove('open');
    }

    document.getElementById('userOverlay').addEventListener('click', function(e) { if (e.target === this) closeModal(); });
    document.getElementById('confirmOverlay').addEventListener('click', function(e) { if (e.target === this) closeConfirm(); });

    document.querySelector('.search-input')?.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') this.closest('form').submit();
    });
</script>
@endsection