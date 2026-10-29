<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CodeFlow Ticket System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #060911;
            --bg-surface: #0c1220;
            --bg-surface-elevated: #11192d;
            --bg-card: rgba(15, 23, 42, 0.75);
            --bg-card-hover: rgba(26, 38, 66, 0.8);

            --border-subtle: rgba(255, 255, 255, 0.07);
            --border-light: rgba(255, 255, 255, 0.12);
            --border-focus: #6366f1;

            --primary: #6366f1;
            --primary-gradient: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #d946ef 100%);
            --primary-glow: rgba(99, 102, 241, 0.35);

            --text-heading: #ffffff;
            --text-body: #cbd5e1;
            --text-muted: #64748b;
            --text-dim: #475569;

            --success: #10b981;
            --success-glow: rgba(16, 185, 129, 0.25);
            --warning: #f59e0b;
            --warning-glow: rgba(245, 158, 11, 0.25);
            --danger: #ef4444;
            --danger-glow: rgba(239, 68, 68, 0.25);
            --info: #38bdf8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Cairo', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body {
            background-color: var(--bg-base);
            background-image:
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.12) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(217, 70, 239, 0.08) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(14, 165, 233, 0.08) 0px, transparent 50%);
            background-attachment: fixed;
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Modern Dark Scrollbars */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(6, 9, 17, 0.7);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(99, 102, 241, 0.4);
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.15) rgba(6, 9, 17, 0.7);
        }

        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 1.5rem;
            width: 100%;
        }

        /* Top Navbar */
        header {
            background: rgba(6, 9, 17, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-subtle);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 66px;
            gap: 1.5rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #fff;
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: -0.02em;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: var(--primary-gradient);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px var(--primary-glow);
            color: #fff;
            flex-shrink: 0;
        }

        .brand-badge {
            background: rgba(99, 102, 241, 0.15);
            border: 1px solid rgba(99, 102, 241, 0.3);
            color: #a5b4fc;
            font-size: 0.68rem;
            padding: 2px 7px;
            border-radius: 6px;
            font-weight: 800;
            letter-spacing: 0.05em;
        }

        /* Nav Tabs */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-subtle);
            padding: 4px;
            border-radius: 12px;
            flex-shrink: 0;
        }

        .nav-tab {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 600;
            text-decoration: none;
            color: var(--text-muted);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
            border: 1px solid transparent;
            line-height: 1.2;
        }

        .nav-tab:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.06);
        }

        .nav-tab.active {
            color: #c7d2fe;
            background: rgba(99, 102, 241, 0.16);
            border-color: rgba(99, 102, 241, 0.35);
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.2);
        }

        /* User & Controls Area */
        .user-capsule {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-subtle);
            padding: 4px 12px 4px 6px;
            border-radius: 24px;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .user-capsule:hover {
            background: rgba(255, 255, 255, 0.07);
            border-color: rgba(255, 255, 255, 0.15);
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            font-weight: 800;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.35);
            flex-shrink: 0;
        }

        /* Account Switcher Dropdown */
        .account-switch-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(245, 158, 11, 0.08);
            border: 1px solid rgba(245, 158, 11, 0.28);
            color: #fde68a;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
            height: 36px;
            font-family: inherit;
        }

        .account-switch-btn:hover {
            background: rgba(245, 158, 11, 0.16);
            border-color: rgba(245, 158, 11, 0.45);
            color: #ffffff;
        }

        .account-switch-btn.impersonating {
            background: rgba(245, 158, 11, 0.18);
            border-color: #f59e0b;
            color: #fef08a;
        }

        .account-menu {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            min-width: 280px;
            max-width: 320px;
            max-height: 420px;
            overflow-y: auto;
            background: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255, 255, 255, 0.05);
            padding: 8px;
            z-index: 100;
            backdrop-filter: blur(20px);
        }

        .account-menu::-webkit-scrollbar {
            width: 5px;
        }

        .account-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 4px;
        }

        .account-menu.open {
            display: block;
            animation: menuSlideDown 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes menuSlideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .account-menu-header {
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--text-muted);
            padding: 6px 10px 8px;
            border-bottom: 1px solid var(--border-subtle);
            margin-bottom: 6px;
        }

        .account-menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.15s ease;
            color: var(--text-body);
        }

        .account-menu-item:hover {
            background: rgba(255, 255, 255, 0.06);
        }

        .account-menu-item.active {
            background: rgba(99, 102, 241, 0.14);
            border: 1px solid rgba(99, 102, 241, 0.25);
        }

        .account-menu-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 800;
            color: #fff;
            flex-shrink: 0;
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            height: 36px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 700;
            color: #f87171;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.5);
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 20px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }

        .btn-primary {
            background: var(--primary-gradient);
            color: #ffffff;
            box-shadow: 0 4px 16px var(--primary-glow);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5);
            filter: brightness(1.08);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-outline {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-light);
            color: #e2e8f0;
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-success {
            background: rgba(16, 185, 129, 0.12);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .btn-success:hover {
            background: rgba(16, 185, 129, 0.22);
            border-color: rgba(16, 185, 129, 0.5);
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.12);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.22);
            border-color: rgba(239, 68, 68, 0.5);
        }

        .btn-warning {
            background: rgba(245, 158, 11, 0.12);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .btn-warning:hover {
            background: rgba(245, 158, 11, 0.22);
        }

        /* Glass Cards */
        .card {
            background: var(--bg-card);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            box-shadow: 0 4px 24px -2px rgba(0, 0, 0, 0.4);
            transition: all 0.25s ease;
        }

        /* KPI Stat Cards */
        .stat-card {
            position: relative;
            padding: 1.5rem;
            background: var(--bg-card);
            backdrop-filter: blur(16px);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, var(--stat-glow, transparent), transparent 70%);
            opacity: 0.6;
            pointer-events: none;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: var(--border-light);
            box-shadow: 0 12px 28px -6px rgba(0, 0, 0, 0.6);
        }

        .stat-icon-wrapper {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--stat-bg, rgba(255, 255, 255, 0.05));
            color: var(--stat-color, #fff);
            box-shadow: 0 4px 16px var(--stat-shadow, transparent);
            position: relative;
            z-index: 1;
        }

        .stat-info {
            position: relative;
            z-index: 1;
        }

        .stat-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: -0.01em;
            margin-bottom: 4px;
        }

        .stat-number {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 2.25rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1;
        }

        /* Modern Table */
        .table-container {
            border-radius: 16px;
            overflow-x: auto;
            border: 1px solid var(--border-subtle);
            background: var(--bg-card);
            backdrop-filter: blur(16px);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: right;
        }

        th {
            background: rgba(6, 9, 17, 0.75);
            color: var(--text-muted);
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-subtle);
            white-space: nowrap;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-subtle);
            color: var(--text-body);
            font-size: 0.92rem;
            vertical-align: middle;
            transition: background 0.15s ease;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.025);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .badge-priority-high {
            background: rgba(239, 68, 68, 0.12);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .badge-priority-high .badge-dot {
            background: #ef4444;
            box-shadow: 0 0 6px #ef4444;
        }

        .badge-priority-normal {
            background: rgba(245, 158, 11, 0.12);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .badge-priority-normal .badge-dot {
            background: #f59e0b;
            box-shadow: 0 0 6px #f59e0b;
        }

        .badge-priority-low {
            background: rgba(16, 185, 129, 0.12);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .badge-priority-low .badge-dot {
            background: #10b981;
            box-shadow: 0 0 6px #10b981;
        }

        /* Custom Status Select (Eliminate native ugly browser dropdown) */
        .status-select-wrap {
            position: relative;
            display: inline-block;
        }

        .status-select {
            appearance: none;
            -webkit-appearance: none;
            padding: 6px 30px 6px 14px;
            font-size: 0.8rem;
            font-weight: 700;
            border-radius: 20px;
            cursor: pointer;
            outline: none;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .status-select-wrap::after {
            content: '▾';
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.8rem;
            pointer-events: none;
            opacity: 0.7;
        }

        .status-open {
            background: rgba(56, 189, 248, 0.12) !important;
            color: #38bdf8 !important;
            border-color: rgba(56, 189, 248, 0.3) !important;
        }

        .status-resolved {
            background: rgba(16, 185, 129, 0.12) !important;
            color: #34d399 !important;
            border-color: rgba(16, 185, 129, 0.3) !important;
        }

        .status-closed {
            background: rgba(148, 163, 184, 0.12) !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.3) !important;
        }

        .status-archived {
            background: rgba(168, 85, 247, 0.12) !important;
            color: #c084fc !important;
            border-color: rgba(168, 85, 247, 0.3) !important;
        }

        .status-select option {
            background-color: #0f172a;
            color: #f8fafc;
            padding: 10px;
            font-weight: 600;
        }

        /* Forms */
        .form-group {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.88rem;
            font-weight: 700;
            color: #f1f5f9;
        }

        .form-group input,
        .form-group select,
        .form-group textarea,
        form select:not(.status-select),
        form input[type="text"],
        form input[type="email"],
        form input[type="password"] {
            width: 100%;
            padding: 0.8rem 1.1rem;
            background: #090e17;
            border: 1px solid var(--border-light);
            border-radius: 10px;
            color: #fff;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.2s ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
            background: #0d1424;
        }

        /* Flash Message Alerts */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
            font-weight: 600;
            animation: fadeIn 0.3s ease;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Footer */
        footer {
            margin-top: auto;
            border-top: 1px solid var(--border-subtle);
            padding: 1.75rem 0;
            text-align: center;
            font-size: 0.85rem;
            color: var(--text-muted);
            background: rgba(6, 9, 17, 0.4);
        }
    </style>
</head>

<body>
    @if(session()->has('impersonated_by'))
    <div style="background: linear-gradient(90deg, #b45309, #d97706); color: #ffffff; padding: 9px 24px; font-size: 0.86rem; font-weight: 700; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(255, 255, 255, 0.25); box-shadow: 0 4px 14px rgba(0,0,0,0.4); position: relative; z-index: 1000; gap: 12px; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="background: rgba(0,0,0,0.3); padding: 3px 10px; border-radius: 6px; font-size: 0.74rem; letter-spacing: 0.5px;">وضع المعاينة</span>
            <span>أنت تتصفح النظام حالياً بحساب العميل: <strong style="color: #fef08a;">{{ auth()->user()->name }}</strong> @if(auth()->user()->project) (مشروع: {{ auth()->user()->project->name }}) @endif</span>
        </div>
        <a href="/switch-user-back" style="background: #0f172a; color: #fde047; padding: 6px 16px; border-radius: 8px; text-decoration: none; font-size: 0.82rem; font-weight: 800; border: 1px solid rgba(253, 224, 71, 0.4); display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
            <span>العودة لحساب الإدارة ↩</span>
        </a>
    </div>
    @endif

    <header>
        <div class="container nav">
            <div style="display: flex; align-items: center; gap: 1.5rem; min-width: 0;">
                <a href="/" class="brand">
                    <div class="brand-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                    <span>CodeFlow Ticket</span>
                    <span class="brand-badge">PRO</span>
                </a>

                <!-- Navigation Tabs -->
                @if(auth()->check())
                <nav class="nav-links">
                    <a href="/tickets" class="nav-tab {{ request()->is('tickets*') || request()->is('/') ? 'active' : '' }}">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                        </svg>
                        <span>لوحة التذاكر</span>
                    </a>

                    @if(auth()->user()->isAdmin())
                    <a href="/projects" class="nav-tab {{ request()->is('projects*') ? 'active' : '' }}">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <span>إدارة المشاريع</span>
                    </a>

                    <a href="/users" class="nav-tab {{ request()->is('users*') ? 'active' : '' }}">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="8.5" cy="7" r="4"></circle>
                        </svg>
                        <span>المستخدمين</span>
                    </a>
                    @endif
                </nav>
                @endif
            </div>

            @if(auth()->check())
            <div style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">
                <!-- Quick Account Switcher Dropdown (Admins & Impersonators ONLY) -->
                @if(!empty($canSwitchAccounts))
                <div style="position: relative;" id="account-dropdown-wrap">
                    <button type="button" onclick="toggleAccountMenu(event)" class="account-switch-btn {{ session()->has('impersonated_by') ? 'impersonating' : '' }}" title="تبديل الحساب وتجربة الصلاحيات">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2.5">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                        </svg>
                        <span>
                            @if(session()->has('impersonated_by'))
                            معاينة كعميل: {{ auth()->user()->name }}
                            @else
                            {{ auth()->user()->isAdmin() ? 'مدير: ' . auth()->user()->name : 'عميل: ' . auth()->user()->name }}
                            @endif
                        </span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>

                    <div id="account-dropdown-menu" class="account-menu">
                        <div class="account-menu-header">حسابات الإدارة (Admin)</div>
                        @foreach($switchAdmins as $adm)
                        <a href="/switch-user/{{ $adm->id }}" class="account-menu-item {{ auth()->user()->id == $adm->id ? 'active' : '' }}">
                            <div class="account-menu-avatar" style="background: linear-gradient(135deg, #4f46e5, #7c3aed);">
                                {{ mb_substr($adm->name, 0, 1) }}
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-weight: 700; color: #fff; font-size: 0.85rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $adm->name }}</div>
                                <div style="font-size: 0.72rem; color: #a5b4fc;">👑 مدير النظام (كامل الصلاحيات)</div>
                            </div>
                            @if(auth()->user()->id == $adm->id)
                            <span style="color: #34d399; font-weight: 800; font-size: 0.9rem;">✓</span>
                            @endif
                        </a>
                        @endforeach

                        <div class="account-menu-header" style="margin-top: 8px;">العملاء الحقيقيون (Clients)</div>
                        @forelse($switchClients as $cl)
                        <a href="/switch-user/{{ $cl->id }}" class="account-menu-item {{ auth()->user()->id == $cl->id ? 'active' : '' }}">
                            <div class="account-menu-avatar" style="background: linear-gradient(135deg, #0284c7, #38bdf8);">
                                {{ mb_substr($cl->name, 0, 1) }}
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-weight: 700; color: #fff; font-size: 0.85rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $cl->name }}</div>
                                <div style="font-size: 0.72rem; color: #38bdf8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    👤 عميل @if($cl->project) ({{ $cl->project->name }}) @else (بدون مشروع) @endif
                                </div>
                            </div>
                            @if(auth()->user()->id == $cl->id)
                            <span style="color: #34d399; font-weight: 800; font-size: 0.9rem;">✓</span>
                            @endif
                        </a>
                        @empty
                        <div style="padding: 10px; font-size: 0.78rem; color: var(--text-muted); text-align: center;">
                            لا يوجد عملاء مضافين حالياً
                        </div>
                        @endforelse
                    </div>
                </div>
                @else
                <!-- Normal Client: Clean badge without switcher or admin access -->
                <div style="display: inline-flex; align-items: center; gap: 7px; background: rgba(56, 189, 248, 0.08); border: 1px solid rgba(56, 189, 248, 0.25); color: #7dd3fc; padding: 6px 14px; border-radius: 20px; font-size: 0.8rem; font-weight: 700;">
                    <span style="display: inline-block; width: 7px; height: 7px; background: #38bdf8; border-radius: 50%;"></span>
                    <span>عميل: {{ auth()->user()->name }}</span>
                    @if(auth()->user()->project)
                    <span style="opacity: 0.75; font-size: 0.74rem;">({{ auth()->user()->project->name }})</span>
                    @endif
                </div>
                @endif

                <!-- User Capsule (Links to Profile) -->
                <a href="/profile" class="user-capsule" title="فتح الملف الشخصي وتعديل البيانات">
                    <div class="user-avatar">
                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div style="display: flex; flex-direction: column; text-align: right; line-height: 1.25;">
                        <span style="font-weight: 700; color: #ffffff; font-size: 0.85rem;">الملف الشخصي</span>
                        <span style="font-size: 0.72rem; font-weight: 600;">
                            @if(auth()->user()->isAdmin())
                            <span style="color: #a5b4fc;">إدارة الحساب</span>
                            @else
                            <span style="color: #38bdf8;">تعديل بياناتك</span>
                            @endif
                        </span>
                    </div>
                </a>

                <!-- Logout Button -->
                <form action="/logout" method="POST" style="margin: 0;">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <button type="submit" class="logout-btn" title="تسجيل الخروج">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>خروج</span>
                    </button>
                </form>
            </div>
            @else
            <div>
                <a href="/login" class="btn btn-primary" style="padding: 7px 18px; font-size: 0.85rem;">تسجيل الدخول</a>
            </div>
            @endif
        </div>
    </header>

    <main class="container" style="padding-top: 2.5rem; padding-bottom: 4rem;">
        @if(session('success'))
        <div class="alert alert-success">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-error">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <div class="container">
            نظام التذاكر والمشاريع — مبني بحزمة <strong>coderflex/laravel-ticket</strong> بتصميم عالي الجودة.
        </div>
    </footer>

    @if(!empty($canSwitchAccounts))
    <script>
        function toggleAccountMenu(e) {
            e.stopPropagation();
            const menu = document.getElementById('account-dropdown-menu');
            if (menu) {
                menu.classList.toggle('open');
            }
        }

        document.addEventListener('click', function(e) {
            const wrap = document.getElementById('account-dropdown-wrap');
            const menu = document.getElementById('account-dropdown-menu');
            if (menu && wrap && !wrap.contains(e.target)) {
                menu.classList.remove('open');
            }
        });
    </script>
    @endif
</body>

</html>