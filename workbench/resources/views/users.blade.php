@extends('layout')

@section('title', 'إدارة المستخدمين - Laravel Ticket')

@section('content')
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1.5rem; margin-bottom: 2.25rem;">
    <div>
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
            <span style="background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3); padding: 3px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; letter-spacing: 0.05em;">
                المستخدمين والصلاحيات
            </span>
            <span style="color: var(--text-muted); font-size: 0.85rem;">•</span>
            <span style="color: var(--text-muted); font-size: 0.85rem;">إدارة حسابات المدراء والعملاء وربطهم بالمشاريع</span>
        </div>
        <h1 style="font-size: 2rem; font-weight: 900; letter-spacing: -0.03em; color: #ffffff;">إدارة المستخدمين (Users)</h1>
    </div>
    <div>
        <button onclick="document.getElementById('new-user-modal').style.display='flex'" class="btn btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="8.5" cy="7" r="4"></circle>
                <line x1="20" y1="8" x2="20" y2="14"></line>
                <line x1="23" y1="11" x2="17" y2="11"></line>
            </svg>
            <span>إضافة مستخدم جديد</span>
        </button>
    </div>
</div>

<!-- Users Table -->
<div class="table-container">
    <div style="padding: 1.25rem 1.75rem; border-bottom: 1px solid var(--border-subtle); display: flex; justify-content: space-between; align-items: center; background: rgba(12, 18, 32, 0.4);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 8px; height: 8px; background: #6366f1; border-radius: 50%; box-shadow: 0 0 10px #6366f1;"></div>
            <h2 style="font-size: 1.15rem; font-weight: 800; color: #ffffff;">قائمة المستخدمين المسجلين ({{ $users->count() }})</h2>
        </div>
        <span style="font-size: 0.82rem; color: var(--text-muted);">يمكنك تعديل بيانات أي مستخدم، بريده، هاتفه، أو مشروعه</span>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th style="width: 220px;">اسم المستخدم</th>
                    <th style="width: 200px;">البريد الإلكتروني</th>
                    <th style="width: 140px;">رقم الهاتف</th>
                    <th style="width: 130px;">نوع الحساب</th>
                    <th style="width: 180px;">المشروع المربوط به</th>
                    <th style="width: 110px;">التذاكر</th>
                    <th style="width: 160px; text-align: left;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 36px; height: 36px; border-radius: 50%; background: {{ $u->role === 'admin' ? 'linear-gradient(135deg, #6366f1, #a855f7)' : 'linear-gradient(135deg, #0284c7, #38bdf8)' }}; color: #fff; font-weight: 800; font-size: 0.85rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
                                    {{ mb_substr($u->name, 0, 1) }}
                                </div>
                                <div>
                                    <div style="font-weight: 800; color: #fff; font-size: 0.95rem;">
                                        {{ $u->name }}
                                        @if(auth()->id() === $u->id)
                                            <span style="font-size: 0.7rem; background: rgba(99, 102, 241, 0.2); color: #c7d2fe; padding: 1px 6px; border-radius: 10px; margin-right: 4px;">(حسابك)</span>
                                        @endif
                                    </div>
                                    <span style="font-size: 0.75rem; color: var(--text-muted);">ID: #{{ $u->id }}</span>
                                </div>
                            </div>
                        </td>

                        <td>
                            <span style="font-family: 'JetBrains Mono', monospace; font-size: 0.85rem; color: #cbd5e1;">
                                {{ $u->email }}
                            </span>
                        </td>

                        <td>
                            <span style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 0.85rem; color: #94a3b8;">
                                {{ $u->phone ?: '— غير مسجل —' }}
                            </span>
                        </td>

                        <td>
                            @if($u->role === 'admin')
                                <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: #c7d2fe; border: 1px solid rgba(99, 102, 241, 0.35);">
                                    👑 مدير نظام
                                </span>
                            @else
                                <span class="badge" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.35);">
                                    👤 عميل مشروع
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($u->project)
                                <a href="/tickets?project_id={{ $u->project->id }}" style="text-decoration: none; display: inline-flex; align-items: center; gap: 5px; background: rgba(99, 102, 241, 0.12); color: #c7d2fe; border: 1px solid rgba(99, 102, 241, 0.25); padding: 4px 10px; border-radius: 8px; font-size: 0.8rem; font-weight: 700;">
                                    📁 {{ $u->project->name }}
                                </a>
                            @else
                                <span style="color: var(--text-dim); font-size: 0.82rem;">— كل المشاريع (مدير) —</span>
                            @endif
                        </td>

                        <td>
                            <span style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; color: #e2e8f0; font-size: 0.9rem;">
                                {{ $u->tickets()->count() }} تذاكر
                            </span>
                        </td>

                        <td style="text-align: left;">
                            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 6px;">
                                <!-- Edit User Button -->
                                <button type="button" onclick="openEditUserModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ addslashes($u->email) }}', '{{ addslashes($u->phone ?? '') }}', '{{ $u->role }}', '{{ $u->project_id ?? '' }}')" class="btn btn-outline" style="padding: 5px 12px; font-size: 0.8rem; border-color: rgba(99, 102, 241, 0.4); color: #c7d2fe;">
                                    ✏️ تعديل
                                </button>

                                <!-- Delete User Button (not self) -->
                                @if(auth()->id() !== $u->id)
                                    <form action="/users/{{ $u->id }}/delete" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم ({{ $u->name }})؟')" style="margin: 0;">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem;" title="حذف المستخدم">
                                            🗑️
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal 1: Create New User -->
<div id="new-user-modal" style="display: none; position: fixed; inset: 0; background: rgba(4, 7, 14, 0.8); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 100; align-items: center; justify-content: center; padding: 1.5rem;">
    <div class="card" style="width: 100%; max-width: 580px; max-height: 90vh; overflow-y: auto; padding: 2rem; border-color: rgba(255, 255, 255, 0.12); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 1rem;">
            <div>
                <h3 style="font-size: 1.35rem; font-weight: 800; color: #fff;">إضافة مستخدم جديد</h3>
                <span style="font-size: 0.85rem; color: var(--text-muted);">أنشئ حساب عميل أو مدير مع ربطه بالمشروع</span>
            </div>
            <button onclick="document.getElementById('new-user-modal').style.display='none'" style="background: transparent; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.6rem; line-height: 1;">&times;</button>
        </div>

        <form action="/users" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="form-group">
                <label>اسم المستخدم الكامل <span style="color: #ef4444;">*</span></label>
                <input type="text" name="name" required placeholder="مثال: خالد عبد الرحمن" />
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>البريد الإلكتروني <span style="color: #ef4444;">*</span></label>
                    <input type="email" name="email" required placeholder="user@company.com" />
                </div>
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="text" name="phone" placeholder="01012345678" />
                </div>
            </div>

            <div class="form-group">
                <label>كلمة المرور الأولية <span style="color: #ef4444;">*</span></label>
                <input type="password" name="password" required placeholder="أدخل كلمة مرور قوية" style="width: 100%; padding: 0.8rem 1.1rem; background: #090e17; border: 1px solid var(--border-light); border-radius: 10px; color: #fff; font-size: 0.95rem; outline: none;" />
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>نوع الحساب (الدور) <span style="color: #ef4444;">*</span></label>
                    <select name="role" id="new-user-role" onchange="toggleProjectSelect(this.value, 'new-user-project-wrap')">
                        <option value="client" selected>👤 عميل (خاص بمشروع)</option>
                        <option value="admin">👑 مدير نظام (كامل الصلاحيات)</option>
                    </select>
                </div>

                <div class="form-group" id="new-user-project-wrap">
                    <label>المشروع المربوط به <span style="color: #ef4444;">*</span></label>
                    <select name="project_id" id="new-user-project">
                        <option value="" disabled selected>-- اختر المشروع --</option>
                        @foreach($projects as $proj)
                            <option value="{{ $proj->id }}">{{ $proj->name }} ({{ $proj->code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 2rem; border-top: 1px solid var(--border-subtle); padding-top: 1.25rem;">
                <button type="button" onclick="document.getElementById('new-user-modal').style.display='none'" class="btn btn-outline">إلغاء</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">حفظ وإنشاء المستخدم</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Edit User -->
<div id="edit-user-modal" style="display: none; position: fixed; inset: 0; background: rgba(4, 7, 14, 0.8); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 100; align-items: center; justify-content: center; padding: 1.5rem;">
    <div class="card" style="width: 100%; max-width: 580px; max-height: 90vh; overflow-y: auto; padding: 2rem; border-color: rgba(255, 255, 255, 0.12); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 1rem;">
            <div>
                <h3 style="font-size: 1.35rem; font-weight: 800; color: #fff;">تعديل بيانات المستخدم</h3>
                <span style="font-size: 0.85rem; color: var(--text-muted);">تعديل الاسم، البريد، الهاتف، أو المشروع</span>
            </div>
            <button onclick="document.getElementById('edit-user-modal').style.display='none'" style="background: transparent; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.6rem; line-height: 1;">&times;</button>
        </div>

        <form id="edit-user-form" action="" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="form-group">
                <label>اسم المستخدم <span style="color: #ef4444;">*</span></label>
                <input type="text" id="edit-user-name" name="name" required />
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>البريد الإلكتروني <span style="color: #ef4444;">*</span></label>
                    <input type="email" id="edit-user-email" name="email" required />
                </div>
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="text" id="edit-user-phone" name="phone" />
                </div>
            </div>

            <div class="form-group">
                <label>كلمة مرور جديدة (اتركها فارغة إذا لا تريد تغييرها)</label>
                <input type="password" name="password" placeholder="أدخل كلمة المرور الجديدة فقط لتحديثها" style="width: 100%; padding: 0.8rem 1.1rem; background: #090e17; border: 1px solid var(--border-light); border-radius: 10px; color: #fff; font-size: 0.95rem; outline: none;" />
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>نوع الحساب <span style="color: #ef4444;">*</span></label>
                    <select name="role" id="edit-user-role" onchange="toggleProjectSelect(this.value, 'edit-user-project-wrap')">
                        <option value="client">👤 عميل (خاص بمشروع)</option>
                        <option value="admin">👑 مدير نظام (كامل الصلاحيات)</option>
                    </select>
                </div>

                <div class="form-group" id="edit-user-project-wrap">
                    <label>المشروع المربوط به</label>
                    <select name="project_id" id="edit-user-project">
                        <option value="">-- بدون مشروع (أو اختر مشروع) --</option>
                        @foreach($projects as $proj)
                            <option value="{{ $proj->id }}">{{ $proj->name }} ({{ $proj->code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 2rem; border-top: 1px solid var(--border-subtle); padding-top: 1.25rem;">
                <button type="button" onclick="document.getElementById('edit-user-modal').style.display='none'" class="btn btn-outline">إلغاء</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleProjectSelect(role, wrapId) {
    var wrap = document.getElementById(wrapId);
    if (role === 'admin') {
        wrap.style.opacity = '0.4';
    } else {
        wrap.style.opacity = '1';
    }
}

function openEditUserModal(id, name, email, phone, role, projectId) {
    document.getElementById('edit-user-form').action = '/users/' + id + '/update';
    document.getElementById('edit-user-name').value = name;
    document.getElementById('edit-user-email').value = email;
    document.getElementById('edit-user-phone').value = phone;
    document.getElementById('edit-user-role').value = role;
    document.getElementById('edit-user-project').value = projectId;
    toggleProjectSelect(role, 'edit-user-project-wrap');
    document.getElementById('edit-user-modal').style.display = 'flex';
}
</script>
@endsection
