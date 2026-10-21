@extends('layout')

@section('title', 'تسجيل الدخول - Laravel Ticket')

@section('content')
<div style="max-width: 480px; margin: 2rem auto;">
    <div class="card" style="padding: 2.5rem; border-color: rgba(255, 255, 255, 0.12); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);">
        <div style="text-align: center; margin-bottom: 2rem;">
            <div style="width: 52px; height: 52px; border-radius: 14px; background: var(--primary-gradient); color: #fff; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; box-shadow: 0 4px 16px var(--primary-glow);">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                    <polyline points="10 17 15 12 10 7"></polyline>
                    <line x1="15" y1="12" x2="3" y2="12"></line>
                </svg>
            </div>
            <h1 style="font-size: 1.6rem; font-weight: 900; color: #fff; margin-bottom: 4px;">تسجيل الدخول</h1>
            <p style="color: var(--text-muted); font-size: 0.88rem;">نظام الدعم الفني وإدارة تذاكر المشاريع</p>
        </div>

        <form action="/login" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="form-group">
                <label>البريد الإلكتروني (Email)</label>
                <input type="email" name="email" required placeholder="admin@example.com أو client@example.com" />
            </div>

            <div class="form-group">
                <label>كلمة المرور (Password)</label>
                <input type="password" name="password" required placeholder="••••••••" style="width: 100%; padding: 0.8rem 1.1rem; background: #090e17; border: 1px solid var(--border-light); border-radius: 10px; color: #fff; font-size: 0.95rem; outline: none;" />
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 1rem; font-size: 1rem;">
                دخول إلى النظام
            </button>
        </form>

        <!-- Quick Demo Switch Buttons -->
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-subtle); text-align: center;">
            <div style="font-size: 0.82rem; font-weight: 700; color: var(--text-muted); margin-bottom: 12px;">
                ⚡ دخول سريع للتجربة بضغطة زر:
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <form action="/login" method="POST" style="margin: 0;">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="email" value="admin@example.com">
                    <input type="hidden" name="password" value="password">
                    <button type="submit" class="btn btn-outline" style="width: 100%; font-size: 0.82rem; padding: 8px 10px; border-color: rgba(99, 102, 241, 0.4); color: #c7d2fe;">
                        👑 دخول كـ مدير (Admin)
                    </button>
                </form>

                <form action="/login" method="POST" style="margin: 0;">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="email" value="client@example.com">
                    <input type="hidden" name="password" value="password">
                    <button type="submit" class="btn btn-outline" style="width: 100%; font-size: 0.82rem; padding: 8px 10px; border-color: rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                        👤 دخول كـ عميل (Client)
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
