@extends('layout')

@section('title', 'لوحة تحكم التذاكر - CodeFlow Ticket')

@section('content')
<!-- Header Banner -->
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1.5rem; margin-bottom: 2.25rem;">
    <div>
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
            <span style="background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3); padding: 3px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; letter-spacing: 0.05em;">
                نظام الدعم الذكي
            </span>
            <span style="color: var(--text-muted); font-size: 0.85rem;">•</span>
            <span style="color: var(--text-muted); font-size: 0.85rem;">متابعة فورية للمشاكل والاستفسارات</span>
        </div>
        <h1 style="font-size: 2rem; font-weight: 900; letter-spacing: -0.03em; color: #ffffff;">لوحة إدارة التذاكر والدعم</h1>
    </div>
    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
        @if(auth()->user()->isAdmin())
        <button onclick="document.getElementById('new-project-modal').style.display='flex'" class="btn btn-outline">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                <line x1="12" y1="11" x2="12" y2="17"></line>
                <line x1="9" y1="14" x2="15" y2="14"></line>
            </svg>
            <span>مشروع جديد</span>
        </button>
        @endif

        <button onclick="document.getElementById('new-ticket-modal').style.display='flex'" class="btn btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span>فتح تذكرة جديدة</span>
        </button>
    </div>
</div>

<!-- KPI Stats Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; margin-bottom: 2.5rem;">
    <!-- Total -->
    <a href="/tickets" class="stat-card" style="--stat-glow: rgba(99, 102, 241, 0.25);">
        <div class="stat-info">
            <div class="stat-label">إجمالي التذاكر</div>
            <div class="stat-number">{{ $stats['total'] }}</div>
        </div>
        <div class="stat-icon-wrapper" style="--stat-bg: linear-gradient(135deg, #4f46e5, #7c3aed); --stat-shadow: rgba(99, 102, 241, 0.4);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
            </svg>
        </div>
    </a>

    <!-- Open -->
    <a href="/tickets?status=open" class="stat-card" style="--stat-glow: rgba(56, 189, 248, 0.25);">
        <div class="stat-info">
            <div class="stat-label">تذاكر مفتوحة</div>
            <div class="stat-number" style="color: #38bdf8;">{{ $stats['open'] }}</div>
        </div>
        <div class="stat-icon-wrapper" style="--stat-bg: linear-gradient(135deg, #0284c7, #38bdf8); --stat-shadow: rgba(56, 189, 248, 0.4);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
        </div>
    </a>

    <!-- Resolved -->
    <a href="/tickets?status=resolved" class="stat-card" style="--stat-glow: rgba(16, 185, 129, 0.25);">
        <div class="stat-info">
            <div class="stat-label">تم حلها بنجاح</div>
            <div class="stat-number" style="color: #34d399;">{{ $stats['resolved'] }}</div>
        </div>
        <div class="stat-icon-wrapper" style="--stat-bg: linear-gradient(135deg, #059669, #10b981); --stat-shadow: rgba(16, 185, 129, 0.4);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
        </div>
    </a>

    <!-- Closed -->
    <a href="/tickets?status=closed" class="stat-card" style="--stat-glow: rgba(148, 163, 184, 0.2);">
        <div class="stat-info">
            <div class="stat-label">تذاكر مغلقة</div>
            <div class="stat-number" style="color: #cbd5e1;">{{ $stats['closed'] }}</div>
        </div>
        <div class="stat-icon-wrapper" style="--stat-bg: linear-gradient(135deg, #475569, #64748b); --stat-shadow: rgba(100, 116, 139, 0.4);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
        </div>
    </a>
</div>

<!-- Project Filter Pills Bar -->
<div class="card" style="padding: 1.1rem 1.5rem; margin-bottom: 2rem;">
    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
        @if(auth()->user()->isAdmin())
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
            <div style="display: flex; align-items: center; gap: 6px; font-size: 0.88rem; font-weight: 700; color: #fff; margin-left: 8px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                </svg>
                <span>المشاريع:</span>
            </div>

            <a href="/tickets{{ $selectedStatus ? '?status=' . $selectedStatus : '' }}{{ !empty($search) ? ($selectedStatus ? '&' : '?') . 'search=' . urlencode($search) : '' }}" class="btn {{ !$selectedProjectId ? 'btn-primary' : 'btn-outline' }}" style="padding: 5px 14px; font-size: 0.82rem; border-radius: 20px;">
                الكل
            </a>

            @foreach($projects as $proj)
            <a href="/tickets?project_id={{ $proj->id }}{{ $selectedStatus ? '&status=' . $selectedStatus : '' }}{{ !empty($search) ? '&search=' . urlencode($search) : '' }}" class="btn {{ $selectedProjectId == $proj->id ? 'btn-primary' : 'btn-outline' }}" style="padding: 5px 14px; font-size: 0.82rem; border-radius: 20px;">
                <span>{{ $proj->name }}</span>
                <span style="background: rgba(255,255,255,0.18); padding: 1px 7px; border-radius: 12px; font-size: 0.72rem; margin-right: 4px; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $proj->tickets_count }}</span>
            </a>
            @endforeach
        </div>

        <a href="/projects" style="font-size: 0.82rem; font-weight: 700; color: #818cf8; text-decoration: none; display: flex; align-items: center; gap: 4px;">
            <span>عرض كل المشاريع والتحكم بها</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </a>
        @else
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 0.88rem; font-weight: 700; color: var(--text-muted);">المشروع التابع لك:</span>
            <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(99, 102, 241, 0.18); color: #c7d2fe; border: 1px solid rgba(99, 102, 241, 0.35); padding: 5px 14px; border-radius: 20px; font-weight: 800; font-size: 0.88rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                </svg>
                {{ auth()->user()->project->name ?? 'مشروع العميل المخصص' }} ({{ auth()->user()->project->code ?? 'PROJECT' }})
            </span>
        </div>
        <span style="font-size: 0.8rem; color: var(--text-muted);"><span style="color: #38bdf8;">ⓘ</span> متاح لك فقط رؤية وإضافة تذاكر هذا المشروع</span>
        @endif
    </div>
</div>

<!-- Tickets Table Container -->
<div class="table-container">
    <div style="padding: 1.1rem 1.75rem; border-bottom: 1px solid var(--border-subtle); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; background: rgba(12, 18, 32, 0.4); gap: 1rem;">
        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 8px; height: 8px; background: var(--primary); border-radius: 50%; box-shadow: 0 0 10px var(--primary);"></div>
                <h2 style="font-size: 1.15rem; font-weight: 800; color: #ffffff; margin: 0;">قائمة التذاكر الحالية (<span id="tickets-count-badge">{{ $tickets->count() }}</span>)</h2>
            </div>
            @if(!empty($search))
            <span style="font-size: 0.76rem; background: rgba(99, 102, 241, 0.15); color: #a5b4fc; border: 1px solid rgba(99, 102, 241, 0.3); padding: 2px 10px; border-radius: 20px; font-weight: 700;">
                بحث عن: "{{ $search }}"
            </span>
            @endif
        </div>

        <!-- Search Input Bar (by Reference Code / UUID or Problem Title) -->
        <form action="/tickets" method="GET" id="ticket-search-form" style="margin: 0; display: flex; align-items: center; gap: 8px; flex: 1; max-width: 440px; min-width: 260px;">
            @if(!empty($selectedProjectId))
                <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">
            @endif
            @if(!empty($selectedStatus))
                <input type="hidden" name="status" value="{{ $selectedStatus }}">
            @endif

            <div style="position: relative; width: 100%;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input 
                    type="text" 
                    id="ticket-search-input"
                    name="search" 
                    value="{{ $search ?? '' }}" 
                    placeholder="ابحث برمز المعرف (مثل: d8d22cf1) أو عنوان المشكلة..." 
                    autocomplete="off"
                    style="width: 100%; padding: 7px 36px 7px 32px; background: rgba(9, 14, 23, 0.85); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 10px; color: #ffffff; font-size: 0.84rem; outline: none; transition: all 0.2s;"
                    onfocus="this.style.borderColor='var(--primary)'; this.style.boxShadow='0 0 0 3px rgba(99,102,241,0.2)';"
                    onblur="this.style.borderColor='rgba(255, 255, 255, 0.12)'; this.style.boxShadow='none';"
                />
                @if(!empty($search))
                <a href="/tickets{{ $selectedProjectId || $selectedStatus ? '?' . http_build_query(request()->except('search')) : '' }}" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #94a3b8; text-decoration: none; font-size: 1.15rem; line-height: 1; transition: color 0.15s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#94a3b8'" title="إلغاء البحث">
                    &times;
                </a>
                @endif
            </div>

            <button type="submit" class="btn btn-primary" style="padding: 7px 14px; font-size: 0.82rem; white-space: nowrap; border-radius: 8px;">
                بحث
            </button>
        </form>
    </div>

    @if($tickets->isEmpty())
    <div style="padding: 4rem 1rem; text-align: center;">
        <div style="width: 56px; height: 56px; border-radius: 16px; background: rgba(99, 102, 241, 0.1); color: #818cf8; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
            @if(!empty($search))
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            @else
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            </svg>
            @endif
        </div>
        @if(!empty($search))
        <h3 style="font-size: 1.15rem; font-weight: 700; color: #fff; margin-bottom: 6px;">لا توجد نتائج بحث مطابقة لـ "{{ $search }}"</h3>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">لم نعثر على أي تذكرة بهذا الرمز المعرف أو العنوان</p>
        <a href="/tickets{{ $selectedProjectId || $selectedStatus ? '?' . http_build_query(request()->except('search')) : '' }}" class="btn btn-outline" style="padding: 8px 20px; font-size: 0.85rem;">
            إلغاء البحث وعرض كل التذاكر
        </a>
        @else
        <h3 style="font-size: 1.1rem; font-weight: 700; color: #fff; margin-bottom: 6px;">لا توجد تذاكر حالياً</h3>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">يمكنك فتح أول تذكرة بالضغط على الزر أدناه</p>
        <button onclick="document.getElementById('new-ticket-modal').style.display='flex'" class="btn btn-primary">
            + فتح تذكرة جديدة
        </button>
        @endif
    </div>
    @else
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th style="width: 85px;"># المعرّف</th>
                    <th style="width: 150px;">المشروع</th>
                    <th>عنوان التذكرة</th>
                    <th style="width: 140px;">الحالة {{ auth()->user()->isAdmin() ? '(تغيير فوري)' : '' }}</th>
                    <th style="width: 110px;">الأولوية</th>
                    <th style="width: 110px;">التاريخ</th>
                    <th style="width: 145px; text-align: left;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tickets as $ticket)
                <tr data-ticket-row data-uuid="{{ strtolower($ticket->uuid) }}" data-short-uuid="{{ strtolower(substr($ticket->uuid, 0, 8)) }}" data-title="{{ strtolower($ticket->title) }}">
                    <!-- UUID -->
                    <td style="white-space: nowrap;">
                        <span style="font-family: 'JetBrains Mono', monospace; font-size: 0.78rem; font-weight: 600; color: #94a3b8; background: rgba(255, 255, 255, 0.04); padding: 3px 8px; border-radius: 6px; border: 1px solid var(--border-subtle);">
                            {{ substr($ticket->uuid, 0, 8) }}
                        </span>
                    </td>

                    <!-- Project -->
                    <td style="white-space: nowrap;">
                        @if($ticket->project)
                        <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(99, 102, 241, 0.12); color: #c7d2fe; border: 1px solid rgba(99, 102, 241, 0.25); padding: 4px 10px; border-radius: 8px; font-size: 0.8rem; font-weight: 700;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                            </svg>
                            {{ $ticket->project->name }}
                        </span>
                        @else
                        <span style="color: var(--text-dim); font-size: 0.8rem;">— عام —</span>
                        @endif
                    </td>

                    <!-- Title -->
                    <td>
                        <a href="/tickets/{{ $ticket->uuid }}" style="color: #ffffff; font-weight: 700; text-decoration: none; font-size: 0.95rem; display: inline-flex; align-items: center; gap: 6px; line-height: 1.45; transition: color 0.15s;" onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='#ffffff'">
                            <span>{{ $ticket->title }}</span>
                            @if($ticket->attachments->count() > 0)
                            <span style="font-size: 0.72rem; background: rgba(16, 185, 129, 0.15); color: #34d399; padding: 2px 6px; border-radius: 6px; font-weight: 700;" title="{{ $ticket->attachments->count() }} صورة ومرفق">
                                📎 {{ $ticket->attachments->count() }}
                            </span>
                            @endif
                        </a>
                        <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 4px; white-space: nowrap;">
                            بواسطة: <span style="color: #cbd5e1;">{{ $ticket->user->name ?? 'مستخدم' }}</span>
                        </div>
                    </td>

                    <!-- Status -->
                    <td style="white-space: nowrap;" onclick="event.stopPropagation();">
                        @if(auth()->user()->isAdmin())
                        <form action="/tickets/{{ $ticket->uuid }}/quick-status" method="POST" style="margin: 0;">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <div class="status-select-wrap">
                                <select name="status" onchange="this.form.submit()" class="status-select 
                                                @if($ticket->is_resolved) status-resolved
                                                @elseif($ticket->status === 'open') status-open
                                                @elseif($ticket->status === 'closed') status-closed
                                                @else status-archived
                                                @endif
                                            ">
                                    <option value="open" {{ $ticket->status === 'open' && !$ticket->is_resolved ? 'selected' : '' }}>● مفتوحة (Open)</option>
                                    <option value="resolved" {{ $ticket->is_resolved ? 'selected' : '' }}>✓ تم الحل (Resolved)</option>
                                    <option value="closed" {{ $ticket->status === 'closed' && !$ticket->is_resolved ? 'selected' : '' }}>✕ مغلقة (Closed)</option>
                                    <option value="archived" {{ $ticket->status === 'archived' ? 'selected' : '' }}>⌸ مؤرشفة (Archived)</option>
                                </select>
                            </div>
                        </form>
                        @else
                        @if($ticket->is_resolved)
                        <span class="badge" style="background: rgba(16, 185, 129, 0.12); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">
                            <span class="badge-dot" style="background: #10b981; box-shadow: 0 0 6px #10b981;"></span>
                            تم الحل بنجاح ✓
                        </span>
                        @elseif($ticket->status === 'open')
                        <span class="badge" style="background: rgba(56, 189, 248, 0.12); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3);">
                            <span class="badge-dot" style="background: #38bdf8; box-shadow: 0 0 6px #38bdf8;"></span>
                            مفتوحة (Open)
                        </span>
                        @else
                        <span class="badge" style="background: rgba(148, 163, 184, 0.12); color: #94a3b8; border: 1px solid rgba(148, 163, 184, 0.3);">
                            <span class="badge-dot" style="background: #94a3b8;"></span>
                            مغلقة (Closed)
                        </span>
                        @endif
                        @endif
                    </td>

                    <!-- Priority -->
                    <td style="white-space: nowrap;">
                        @if($ticket->priority === 'high')
                        <span class="badge badge-priority-high">
                            <span class="badge-dot"></span>
                            عالية (High)
                        </span>
                        @elseif($ticket->priority === 'normal')
                        <span class="badge badge-priority-normal">
                            <span class="badge-dot"></span>
                            عادية (Normal)
                        </span>
                        @else
                        <span class="badge badge-priority-low">
                            <span class="badge-dot"></span>
                            منخفضة (Low)
                        </span>
                        @endif
                    </td>

                    <!-- Created Date -->
                    <td style="white-space: nowrap;">
                        <span style="color: var(--text-muted); font-size: 0.82rem;">
                            {{ $ticket->created_at->diffForHumans() }}
                        </span>
                    </td>

                    <!-- Actions -->
                    <td style="text-align: left; white-space: nowrap;">
                        <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px;">
                            <a href="/tickets/{{ $ticket->uuid }}" class="btn btn-outline" style="padding: 5px 12px; font-size: 0.8rem; border-color: rgba(99, 102, 241, 0.4); color: #c7d2fe;">
                                <span>عرض وتعديل</span>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <polyline points="15 18 9 12 15 6"></polyline>
                                </svg>
                            </a>

                            @if(auth()->user()->isAdmin() || $ticket->user_id === auth()->id())
                            <form action="/tickets/{{ $ticket->uuid }}/delete" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذه التذكرة نهائياً؟');">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="حذف التذكرة">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
                <!-- Live search empty result placeholder -->
                <tr id="live-no-match-row" style="display: none;">
                    <td colspan="7" style="padding: 3rem 1rem; text-align: center; color: var(--text-muted); background: rgba(12, 18, 32, 0.2);">
                        <div style="font-size: 1.8rem; margin-bottom: 8px;">🔍</div>
                        <div style="font-weight: 700; color: #ffffff; font-size: 0.95rem;">لم يتم العثور على تذاكر مطابقة لرمز المعرّف أو العنوان في هذا الجدول</div>
                        <div style="font-size: 0.8rem; margin-top: 5px; color: var(--text-dim);">جرّب كتابة بداية الرمز (مثال: <code>{{ substr($tickets->first()->uuid ?? 'd8d22cf1', 0, 8) }}</code>) أو جزء من عنوان المشكلة</div>
                    </td>
                </tr>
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
                <span style="font-size: 0.85rem; color: var(--text-muted);">أدخل بيانات المشروع لتصنيف وتوزيع التذاكر عليه</span>
            </div>
            <button onclick="document.getElementById('new-project-modal').style.display='none'" style="background: transparent; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.6rem; line-height: 1;">&times;</button>
        </div>

        <form action="/projects" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="form-group">
                <label>اسم المشروع (Project Name) <span style="color: #ef4444;">*</span></label>
                <input type="text" name="name" required placeholder="مثال: منصة التجارة الإلكترونية" />
            </div>

            <div class="form-group">
                <label>كود المشروع المميّز (Project Code) <span style="color: #ef4444;">*</span></label>
                <input type="text" name="code" required placeholder="مثال: ECOMM أو DASHBOARD" style="text-transform: uppercase; font-family: 'JetBrains Mono', monospace;" />
                <span style="font-size: 0.78rem; color: var(--text-muted); display: block; margin-top: 4px;">كود فريد ومختصر لتعريف المشروع في التذاكر</span>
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

<!-- Modal 2: Create New Ticket -->
<div id="new-ticket-modal" style="display: none; position: fixed; inset: 0; background: rgba(4, 7, 14, 0.8); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 100; align-items: center; justify-content: center; padding: 1.5rem;">
    <div class="card" style="width: 100%; max-width: 680px; max-height: 90vh; overflow-y: auto; padding: 2rem; border-color: rgba(255, 255, 255, 0.12); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 1rem;">
            <div>
                <h3 style="font-size: 1.35rem; font-weight: 800; color: #fff;">فتح تذكرة دعم فني</h3>
                <span style="font-size: 0.85rem; color: var(--text-muted);">اربط التذكرة بالمشروع المناسب وارفق لقطات الشاشة</span>
            </div>
            <button onclick="document.getElementById('new-ticket-modal').style.display='none'" style="background: transparent; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.6rem; line-height: 1;">&times;</button>
        </div>

        <form id="create-ticket-form" action="/tickets" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <!-- Project Selector -->
            @if(auth()->user()->isAdmin())
            <div class="form-group">
                <label>
                    المشروع التابع له (Project) <span style="color: #ef4444;">*</span>
                </label>
                <select name="project_id" required style="border-color: rgba(99, 102, 241, 0.5);">
                    <option value="" disabled selected>-- اختر المشروع المستهدف --</option>
                    @foreach($projects as $proj)
                    <option value="{{ $proj->id }}">{{ $proj->name }} ({{ $proj->code }})</option>
                    @endforeach
                </select>
            </div>
            @else
            <div class="form-group">
                <label>
                    المشروع المرتبط بالتذكرة
                </label>
                <div style="position: relative;">
                    <input type="text" value="{{ auth()->user()->project->name ?? 'المشروع المخصص لك' }}" disabled style="background: rgba(255,255,255,0.03); color: #c7d2fe; border-color: rgba(99, 102, 241, 0.3); font-weight: 700; cursor: not-allowed;" />
                    <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.75rem; background: rgba(99, 102, 241, 0.2); color: #818cf8; padding: 2px 8px; border-radius: 6px;">مشروعك</span>
                </div>
                <input type="hidden" name="project_id" value="{{ auth()->user()->project_id }}">
            </div>
            @endif

            <div class="form-group">
                <label>عنوان التذكرة (Title) <span style="color: #ef4444;">*</span></label>
                <input type="text" name="title" required placeholder="مثال: خطأ عند الضغط على تأكيد الدفع" />
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
                <div>
                    <label>الأولوية (Priority)</label>
                    <select name="priority">
                        <option value="low">منخفضة (Low)</option>
                        <option value="normal" selected>عادية (Normal)</option>
                        <option value="high">عالية (High)</option>
                    </select>
                </div>
                <div>
                    <label>التصنيف (Category)</label>
                    <select name="category_id">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>الوسم (Label)</label>
                    <select name="label_id">
                        @foreach($labels as $lbl)
                        <option value="{{ $lbl->id }}">{{ $lbl->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <label style="margin: 0;">نص المشكلة أو الاستفسار (Message) <span style="color: #ef4444;">*</span></label>
                    <span class="paste-shortcut-hint" style="margin: 0;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect></svg>
                        <span>لصق مباشر <kbd>Ctrl</kbd> + <kbd>V</kbd></span>
                    </span>
                </div>
                <textarea id="ticket-message-textarea" name="message" rows="4" required placeholder="اشرح المشكلة بالتفصيل... إذا نسخت لقطة شاشة يمكنك لصقها هنا مباشرة بالضغط على Ctrl + V"></textarea>
            </div>

            <!-- Image Upload Dropzone -->
            <div id="ticket-create-dropzone" class="form-group paste-uploader-dropzone">
                <label style="cursor: pointer; display: block; margin: 0;">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.15); color: #818cf8; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                    </div>
                    <div style="font-weight: 800; color: #fff; font-size: 0.95rem;">إرفاق لقطات الشاشة أو الصور (Screenshots)</div>
                    <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 4px;">يمكنك اختيار عدة صور معاً أو سحبها وإفلاتها هنا</div>
                    <div class="paste-shortcut-hint" style="margin-top: 8px;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect></svg>
                        <span>إذا كنت عاملاً نسخ لصورة، الصقها فوراً بـ <kbd>Ctrl</kbd> + <kbd>V</kbd> دون حفظها</span>
                    </div>
                    <input id="ticket-create-images-input" type="file" name="images[]" multiple accept="image/*" style="margin-top: 12px; font-size: 0.85rem;" />
                </label>

                <!-- Previews Container -->
                <div id="ticket-create-preview-list" class="image-previews-container" style="display: none;"></div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 2rem; border-top: 1px solid var(--border-subtle); padding-top: 1.25rem;">
                <button type="button" onclick="document.getElementById('new-ticket-modal').style.display='none'" class="btn btn-outline">إلغاء</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">حفظ وإرسال التذكرة</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('ticket-search-input');
        const countBadge = document.getElementById('tickets-count-badge');
        const rows = document.querySelectorAll('tr[data-ticket-row]');
        const noMatchRow = document.getElementById('live-no-match-row');

        if (searchInput && rows.length > 0) {
            searchInput.addEventListener('input', function () {
                const query = this.value.trim().toLowerCase();
                let visibleCount = 0;

                rows.forEach(function (row) {
                    const uuid = (row.getAttribute('data-uuid') || '').toLowerCase();
                    const shortUuid = (row.getAttribute('data-short-uuid') || '').toLowerCase();
                    const title = (row.getAttribute('data-title') || '').toLowerCase();

                    if (!query || uuid.includes(query) || shortUuid.includes(query) || title.includes(query)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                if (countBadge) {
                    countBadge.textContent = visibleCount;
                }

                if (noMatchRow) {
                    noMatchRow.style.display = (visibleCount === 0 && query !== '') ? '' : 'none';
                }
            });
        }

        // Initialize Image Paste & Drop for Create Ticket Form
        if (typeof window.initImagePaster === 'function') {
            window.initImagePaster({
                formSelector: '#create-ticket-form',
                inputSelector: '#ticket-create-images-input',
                textareaSelector: '#ticket-message-textarea',
                dropzoneSelector: '#ticket-create-dropzone',
                previewContainerSelector: '#ticket-create-preview-list'
            });
        }
    });
</script>
@endsection