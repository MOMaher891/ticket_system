@extends('layout')

@section('title', 'إدارة المشاريع - Laravel Ticket')

@section('content')
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1.5rem; margin-bottom: 2.25rem;">
    <div>
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
            <span style="background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3); padding: 3px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; letter-spacing: 0.05em;">
                المشاريع والأنظمة
            </span>
            <span style="color: var(--text-muted); font-size: 0.85rem;">•</span>
            <span style="color: var(--text-muted); font-size: 0.85rem;">إدارة شاملة لجميع المشاريع المرتبطة</span>
        </div>
        <h1 style="font-size: 2rem; font-weight: 900; letter-spacing: -0.03em; color: #ffffff;">إدارة المشاريع (Projects)</h1>
    </div>
    <div>
        <button onclick="document.getElementById('new-project-modal').style.display='flex'" class="btn btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span>إضافة مشروع جديد</span>
        </button>
    </div>
</div>

<!-- Stats Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; margin-bottom: 2.5rem;">
    <div class="stat-card" style="--stat-glow: rgba(99, 102, 241, 0.25);">
        <div class="stat-info">
            <div class="stat-label">إجمالي المشاريع</div>
            <div class="stat-number" style="color: #a5b4fc;">{{ $stats['total_projects'] }}</div>
        </div>
        <div class="stat-icon-wrapper" style="--stat-bg: linear-gradient(135deg, #4f46e5, #7c3aed); --stat-shadow: rgba(99, 102, 241, 0.4);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
            </svg>
        </div>
    </div>

    <div class="stat-card" style="--stat-glow: rgba(56, 189, 248, 0.25);">
        <div class="stat-info">
            <div class="stat-label">إجمالي التذاكر بالمشاريع</div>
            <div class="stat-number">{{ $stats['total_tickets'] }}</div>
        </div>
        <div class="stat-icon-wrapper" style="--stat-bg: linear-gradient(135deg, #0284c7, #38bdf8); --stat-shadow: rgba(56, 189, 248, 0.4);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
            </svg>
        </div>
    </div>

    <div class="stat-card" style="--stat-glow: rgba(245, 158, 11, 0.25);">
        <div class="stat-info">
            <div class="stat-label">تذاكر قيد المعالجة</div>
            <div class="stat-number" style="color: #fbbf24;">{{ $stats['open_tickets'] }}</div>
        </div>
        <div class="stat-icon-wrapper" style="--stat-bg: linear-gradient(135deg, #d97706, #f59e0b); --stat-shadow: rgba(245, 158, 11, 0.4);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
        </div>
    </div>
</div>

<!-- Projects Table -->
<div class="table-container">
    <div style="padding: 1.25rem 1.75rem; border-bottom: 1px solid var(--border-subtle); display: flex; justify-content: space-between; align-items: center; background: rgba(12, 18, 32, 0.4);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 8px; height: 8px; background: #8b5cf6; border-radius: 50%; box-shadow: 0 0 10px #8b5cf6;"></div>
            <h2 style="font-size: 1.15rem; font-weight: 800; color: #ffffff;">قائمة المشاريع الحالية ({{ $projects->count() }})</h2>
        </div>
        <span style="font-size: 0.82rem; color: var(--text-muted);">يمكنك تعديل بيانات أي مشروع أو استعراض تذاكره</span>
    </div>

    @if($projects->isEmpty())
        <div style="padding: 4rem 1rem; text-align: center;">
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem;">لا توجد مشاريع مضافة حالياً.</p>
            <button onclick="document.getElementById('new-project-modal').style.display='flex'" class="btn btn-primary">
                + إضافة أول مشروع
            </button>
        </div>
    @else
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th style="width: 130px;">كود المشروع</th>
                        <th style="width: 200px;">اسم المشروع</th>
                        <th style="width: 280px;">الوصف</th>
                        <th style="width: 220px;">إحصائيات التذاكر</th>
                        <th style="width: 120px;">تاريخ الإنشاء</th>
                        <th style="width: 180px; text-align: left;">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projects as $proj)
                        <tr>
                            <td>
                                <span style="font-family: 'JetBrains Mono', monospace; background: rgba(99, 102, 241, 0.15); color: #c7d2fe; border: 1px solid rgba(99, 102, 241, 0.3); padding: 4px 10px; border-radius: 8px; font-size: 0.85rem; font-weight: 700;">
                                    {{ $proj->code }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight: 800; color: #fff; font-size: 1rem;">
                                    {{ $proj->name }}
                                </div>
                            </td>
                            <td style="color: var(--text-muted); font-size: 0.88rem; max-width: 300px;">
                                {{ $proj->description ?: '— بدون وصف —' }}
                            </td>
                            <td>
                                <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                    <span style="background: rgba(255, 255, 255, 0.05); color: #e2e8f0; border: 1px solid var(--border-subtle); padding: 2px 8px; border-radius: 6px; font-size: 0.78rem; font-weight: 700;">
                                        إجمالي: {{ $proj->tickets_count }}
                                    </span>
                                    @if($proj->open_tickets_count > 0)
                                        <span style="background: rgba(56, 189, 248, 0.12); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.25); padding: 2px 8px; border-radius: 6px; font-size: 0.78rem; font-weight: 700;">
                                            {{ $proj->open_tickets_count }} مفتوحة
                                        </span>
                                    @endif
                                    @if($proj->resolved_tickets_count > 0)
                                        <span style="background: rgba(16, 185, 129, 0.12); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.25); padding: 2px 8px; border-radius: 6px; font-size: 0.78rem; font-weight: 700;">
                                            {{ $proj->resolved_tickets_count }} تم حلها
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span style="color: var(--text-muted); font-size: 0.82rem;">
                                    {{ $proj->created_at ? $proj->created_at->format('Y-m-d') : '—' }}
                                </span>
                            </td>
                            <td style="text-align: left;">
                                <div style="display: flex; justify-content: flex-end; align-items: center; gap: 6px;">
                                    <a href="/tickets?project_id={{ $proj->id }}" class="btn btn-outline" style="padding: 5px 12px; font-size: 0.8rem;" title="عرض تذاكر هذا المشروع">
                                        🎫 التذاكر
                                    </a>

                                    <button type="button" onclick="openEditProjectModal({{ $proj->id }}, '{{ addslashes($proj->name) }}', '{{ addslashes($proj->code) }}', '{{ addslashes($proj->description ?? '') }}')" class="btn btn-outline" style="padding: 5px 12px; font-size: 0.8rem; border-color: rgba(99, 102, 241, 0.4); color: #c7d2fe;">
                                        ✏️ تعديل
                                    </button>

                                    <form action="/projects/{{ $proj->id }}/delete" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف مشروع ({{ $proj->name }})؟\nالتذاكر المرتبطة به ستظل محفوظة بأمان.')" style="margin: 0;">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem;" title="حذف المشروع">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Modal 1: Create New Project -->
<div id="new-project-modal" style="display: none; position: fixed; inset: 0; background: rgba(4, 7, 14, 0.8); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 100; align-items: center; justify-content: center; padding: 1.5rem;">
    <div class="card" style="width: 100%; max-width: 520px; padding: 2rem; border-color: rgba(255, 255, 255, 0.12); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 1rem;">
            <div>
                <h3 style="font-size: 1.35rem; font-weight: 800; color: #fff;">إضافة مشروع جديد</h3>
                <span style="font-size: 0.85rem; color: var(--text-muted);">أدخل اسم وكود المشروع لربطه بالتذاكر</span>
            </div>
            <button onclick="document.getElementById('new-project-modal').style.display='none'" style="background: transparent; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.6rem; line-height: 1;">&times;</button>
        </div>

        <form action="/projects" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="form-group">
                <label>اسم المشروع (Project Name) <span style="color: #ef4444;">*</span></label>
                <input type="text" name="name" required placeholder="مثال: تطبيق الجوال للعملاء" />
            </div>

            <div class="form-group">
                <label>كود المشروع المميّز (Project Code) <span style="color: #ef4444;">*</span></label>
                <input type="text" name="code" required placeholder="مثال: MOBAPP أو CRM" style="text-transform: uppercase; font-family: 'JetBrains Mono', monospace;" />
            </div>

            <div class="form-group">
                <label>وصف المشروع (اختياري)</label>
                <textarea name="description" rows="3" placeholder="نبذة مختصرة عن هذا المشروع وأهدافه..."></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 2rem; border-top: 1px solid var(--border-subtle); padding-top: 1.25rem;">
                <button type="button" onclick="document.getElementById('new-project-modal').style.display='none'" class="btn btn-outline">إلغاء</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">حفظ المشروع الجديد</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Edit Project -->
<div id="edit-project-modal" style="display: none; position: fixed; inset: 0; background: rgba(4, 7, 14, 0.8); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 100; align-items: center; justify-content: center; padding: 1.5rem;">
    <div class="card" style="width: 100%; max-width: 520px; padding: 2rem; border-color: rgba(255, 255, 255, 0.12); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 1rem;">
            <div>
                <h3 style="font-size: 1.35rem; font-weight: 800; color: #fff;">تعديل بيانات المشروع</h3>
                <span style="font-size: 0.85rem; color: var(--text-muted);">تعديل اسم أو كود أو وصف المشروع</span>
            </div>
            <button onclick="document.getElementById('edit-project-modal').style.display='none'" style="background: transparent; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.6rem; line-height: 1;">&times;</button>
        </div>

        <form id="edit-project-form" action="" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="form-group">
                <label>اسم المشروع (Project Name) <span style="color: #ef4444;">*</span></label>
                <input type="text" id="edit-proj-name" name="name" required />
            </div>

            <div class="form-group">
                <label>كود المشروع المميّز (Project Code) <span style="color: #ef4444;">*</span></label>
                <input type="text" id="edit-proj-code" name="code" required style="text-transform: uppercase; font-family: 'JetBrains Mono', monospace;" />
            </div>

            <div class="form-group">
                <label>وصف المشروع (اختياري)</label>
                <textarea id="edit-proj-desc" name="description" rows="3"></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 2rem; border-top: 1px solid var(--border-subtle); padding-top: 1.25rem;">
                <button type="button" onclick="document.getElementById('edit-project-modal').style.display='none'" class="btn btn-outline">إلغاء</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditProjectModal(id, name, code, desc) {
    document.getElementById('edit-project-form').action = '/projects/' + id + '/update';
    document.getElementById('edit-proj-name').value = name;
    document.getElementById('edit-proj-code').value = code;
    document.getElementById('edit-proj-desc').value = desc;
    document.getElementById('edit-project-modal').style.display = 'flex';
}
</script>
@endsection
