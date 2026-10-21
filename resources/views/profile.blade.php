@extends('layout')

@section('title', 'الملف الشخصي - Laravel Ticket')

@section('content')
<div style="max-width: 650px; margin: 0 auto;">
    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
        <span style="background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3); padding: 3px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; letter-spacing: 0.05em;">
            حسابك الشخصي
        </span>
        <span style="color: var(--text-muted); font-size: 0.85rem;">•</span>
        <span style="color: var(--text-muted); font-size: 0.85rem;">يمكنك تحديث بياناتك الشخصية في أي وقت</span>
    </div>
    <h1 style="font-size: 2rem; font-weight: 900; letter-spacing: -0.03em; color: #ffffff; margin-bottom: 2rem;">تعديل البيانات الشخصية</h1>

    <div class="card" style="padding: 2.25rem;">
        <form action="/profile" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-subtle);">
                <div style="width: 56px; height: 56px; border-radius: 50%; background: {{ auth()->user()->role === 'admin' ? 'linear-gradient(135deg, #6366f1, #a855f7)' : 'linear-gradient(135deg, #0284c7, #38bdf8)' }}; color: #fff; font-weight: 900; font-size: 1.3rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(0,0,0,0.4);">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </div>
                <div>
                    <h3 style="font-size: 1.2rem; font-weight: 800; color: #fff;">{{ auth()->user()->name }}</h3>
                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
                        @if(auth()->user()->isAdmin())
                            <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: #c7d2fe; border: 1px solid rgba(99, 102, 241, 0.35);">
                                👑 مدير نظام (كامل الصلاحيات)
                            </span>
                        @else
                            <span class="badge" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.35);">
                                👤 عميل مشروع: {{ auth()->user()->project->name ?? 'غير محدد' }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>الاسم الكامل <span style="color: #ef4444;">*</span></label>
                <input type="text" name="name" value="{{ auth()->user()->name }}" required />
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>البريد الإلكتروني <span style="color: #ef4444;">*</span></label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" required />
                </div>

                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="text" name="phone" value="{{ auth()->user()->phone }}" placeholder="01012345678" />
                </div>
            </div>

            <div class="form-group" style="margin-top: 1rem; padding-top: 1.5rem; border-top: 1px solid var(--border-subtle);">
                <label>تغيير كلمة المرور (اتركها فارغة إذا لا تريد تغييرها)</label>
                <input type="password" name="password" placeholder="أدخل كلمة المرور الجديدة فقط لتحديثها" style="width: 100%; padding: 0.8rem 1.1rem; background: #090e17; border: 1px solid var(--border-light); border-radius: 10px; color: #fff; font-size: 0.95rem; outline: none;" />
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 2rem;">
                <a href="/tickets" class="btn btn-outline">إلغاء</a>
                <button type="submit" class="btn btn-primary" style="padding: 10px 28px;">حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>
@endsection
