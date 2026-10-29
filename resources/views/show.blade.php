@extends('layout')

@section('title', $ticket->title . ' - تفاصيل التذكرة')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="/tickets" class="btn btn-outline" style="font-size: 0.85rem; padding: 7px 16px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
        <span>العودة إلى لوحة التذاكر</span>
    </a>
</div>

<!-- Ticket Header Card -->
<div class="card" style="margin-bottom: 2rem; padding: 2rem;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 1.5rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 1.75rem; margin-bottom: 1.75rem;">
        <div>
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 12px;">
                @if($ticket->project)
                    <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(99, 102, 241, 0.15); color: #c7d2fe; border: 1px solid rgba(99, 102, 241, 0.35); padding: 5px 12px; border-radius: 20px; font-size: 0.82rem; font-weight: 800;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
                        {{ $ticket->project->name }} ({{ $ticket->project->code }})
                    </span>
                @endif

                <span style="font-family: 'JetBrains Mono', monospace; font-size: 0.82rem; color: #94a3b8; background: rgba(255, 255, 255, 0.04); padding: 4px 10px; border-radius: 6px; border: 1px solid var(--border-subtle);">
                    UUID: {{ $ticket->uuid }}
                </span>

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

                @if($ticket->priority === 'high')
                    <span class="badge badge-priority-high"><span class="badge-dot"></span> أولوية عالية</span>
                @elseif($ticket->priority === 'normal')
                    <span class="badge badge-priority-normal"><span class="badge-dot"></span> أولوية عادية</span>
                @else
                    <span class="badge badge-priority-low"><span class="badge-dot"></span> أولوية منخفضة</span>
                @endif
            </div>

            <h1 style="font-size: 1.75rem; font-weight: 900; color: #ffffff; letter-spacing: -0.02em; margin-bottom: 8px;">{{ $ticket->title }}</h1>

            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px; font-size: 0.85rem; color: var(--text-muted);">
                <span>بواسطة: <strong style="color: #ffffff;">{{ $ticket->user->name ?? 'مستخدم' }}</strong></span>
                <span>•</span>
                <span>تاريخ الإنشاء: {{ $ticket->created_at->format('Y-m-d H:i') }} ({{ $ticket->created_at->diffForHumans() }})</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
            <button type="button" onclick="document.getElementById('edit-ticket-modal').style.display='flex'" class="btn btn-outline" style="border-color: rgba(99, 102, 241, 0.4); color: #c7d2fe;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                <span>تعديل التذكرة</span>
            </button>

            @if(auth()->user()->isAdmin())
                @if($ticket->status === 'open')
                    <form action="/tickets/{{ $ticket->uuid }}/close" method="POST" style="display: inline;">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="submit" class="btn btn-warning">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            <span>إغلاق التذكرة</span>
                        </button>
                    </form>
                @else
                    <form action="/tickets/{{ $ticket->uuid }}/reopen" method="POST" style="display: inline;">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="submit" class="btn btn-primary">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>
                            <span>إعادة فتح</span>
                        </button>
                    </form>
                @endif

                @if(!$ticket->is_resolved)
                    <form action="/tickets/{{ $ticket->uuid }}/resolve" method="POST" style="display: inline;">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="submit" class="btn btn-success">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>تحديد كمحلولة</span>
                        </button>
                    </form>
                @endif
            @endif

            @if(auth()->user()->isAdmin() || $ticket->user_id === auth()->id())
                <form action="/tickets/{{ $ticket->uuid }}/delete" method="POST" style="display: inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذه التذكرة نهائياً؟ لا يمكن التراجع عن هذا الإجراء.');">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <button type="submit" class="btn btn-danger" style="border-color: rgba(239, 68, 68, 0.4);">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            <line x1="10" y1="11" x2="10" y2="17"></line>
                            <line x1="14" y1="11" x2="14" y2="17"></line>
                        </svg>
                        <span>حذف التذكرة</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Tags -->
    <div style="display: flex; flex-wrap: wrap; gap: 6px; align-items: center;">
        <span style="font-size: 0.82rem; font-weight: 700; color: var(--text-muted); margin-left: 8px;">التصنيفات والوسوم:</span>
        @foreach($ticket->categories as $cat)
            <span style="background: rgba(99, 102, 241, 0.12); color: #a5b4fc; border: 1px solid rgba(99, 102, 241, 0.25); padding: 3px 10px; border-radius: 6px; font-size: 0.78rem; font-weight: 700;">
                {{ $cat->name }}
            </span>
        @endforeach
        @foreach($ticket->labels as $label)
            <span style="background: rgba(255, 255, 255, 0.05); color: #e2e8f0; border: 1px solid var(--border-subtle); padding: 3px 10px; border-radius: 6px; font-size: 0.78rem; font-weight: 600;">
                #{{ $label->name }}
            </span>
        @endforeach
    </div>
</div>

<!-- Initial Problem Description & Attachments -->
<div style="margin-bottom: 2.5rem;">
    <h3 style="font-size: 1.15rem; font-weight: 800; margin-bottom: 1rem; color: #ffffff;">نص المشكلة الأساسية:</h3>
    <div class="card" style="border-right: 4px solid var(--primary); padding: 1.75rem; background: rgba(15, 23, 42, 0.85);">
        <div style="white-space: pre-line; line-height: 1.8; font-size: 1rem; color: #e2e8f0; margin-bottom: 1rem;">
            {{ $ticket->message }}
        </div>

        @php
            $mainAttachments = $ticket->attachments->whereNull('message_id');
        @endphp

        @if($mainAttachments->count() > 0)
            <div style="border-top: 1px solid var(--border-subtle); padding-top: 1.25rem; margin-top: 1.25rem;">
                <div style="font-weight: 700; font-size: 0.85rem; color: #a5b4fc; margin-bottom: 0.85rem; display: flex; align-items: center; gap: 6px;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                    <span>الصور المرفقة مع التذكرة ({{ $mainAttachments->count() }}):</span>
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 14px;">
                    @foreach($mainAttachments as $att)
                        <div style="position: relative; border-radius: 12px; overflow: hidden; border: 1px solid var(--border-light); background: #060911; box-shadow: 0 4px 14px rgba(0,0,0,0.5);">
                            @if($att->isImage())
                                <a href="{{ $att->url }}" target="_blank" title="عرض الصورة بالحجم الكامل">
                                    <img src="{{ $att->url }}" alt="{{ $att->filename }}" style="width: 160px; height: 110px; object-fit: cover; display: block; transition: transform 0.25s;" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'" />
                                </a>
                            @else
                                <a href="{{ $att->url }}" target="_blank" style="padding: 1rem; display: block; color: #fff; text-decoration: none; font-size: 0.85rem;">
                                    📎 {{ $att->filename }}
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Conversation Thread -->
<div style="margin-bottom: 3rem;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem;">
        <h3 style="font-size: 1.15rem; font-weight: 800; color: #ffffff;">
            المحادثة والردود ({{ $ticket->messages->count() }}):
        </h3>
        <span style="font-size: 0.82rem; color: var(--text-muted);">مرتبة زمنياً</span>
    </div>

    @if($ticket->messages->isEmpty())
        <div class="card" style="text-align: center; color: var(--text-muted); padding: 3rem;">
            لا توجد ردود بعد على هذه التذكرة. يمكنك كتابة أول رد أدناه.
        </div>
    @else
        <div style="display: flex; flex-direction: column; gap: 1.25rem;">
            @foreach($ticket->messages as $msg)
                <div class="card" style="border-right: 4px solid #38bdf8; padding: 1.5rem; background: rgba(12, 18, 32, 0.75);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #0284c7, #38bdf8); color: #fff; font-weight: 800; font-size: 0.8rem; display: flex; align-items: center; justify-content: center;">
                                {{ mb_substr($msg->user->name ?? 'ف', 0, 1) }}
                            </div>
                            <span style="font-weight: 800; font-size: 0.95rem; color: #fff;">
                                {{ $msg->user->name ?? 'فريق الدعم الفني' }}
                            </span>
                        </div>
                        <span style="font-size: 0.8rem; color: var(--text-muted);">
                            {{ $msg->created_at->format('Y-m-d H:i') }} ({{ $msg->created_at->diffForHumans() }})
                        </span>
                    </div>
                    <div style="white-space: pre-line; line-height: 1.7; font-size: 0.95rem; color: #e2e8f0;">
                        {{ $msg->message }}
                    </div>

                    @php
                        $msgAttachments = $ticket->attachments->where('message_id', $msg->id);
                    @endphp

                    @if($msgAttachments->count() > 0)
                        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--border-subtle);">
                            @foreach($msgAttachments as $att)
                                <a href="{{ $att->url }}" target="_blank" style="display: block; border-radius: 8px; overflow: hidden; border: 1px solid var(--border-light);">
                                    <img src="{{ $att->url }}" alt="{{ $att->filename }}" style="width: 110px; height: 80px; object-fit: cover; display: block;" />
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Add Reply Form -->
<div class="card" style="padding: 2rem;">
    <h3 style="font-size: 1.25rem; font-weight: 800; color: #fff; margin-bottom: 1.25rem;">إضافة رد على التذكرة</h3>
    <form id="reply-ticket-form" action="/tickets/{{ $ticket->uuid }}/messages" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">

        <div class="form-group" style="margin-bottom: 0.5rem;">
            <textarea id="reply-message-textarea" name="message" rows="4" required placeholder="اكتب ردك أو التحديث بخصوص هذه التذكرة... يمكنك لصق لقطة الشاشة مباشرة هنا (Ctrl + V) دون الحاجة لحفظها أولاً"></textarea>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <span class="paste-shortcut-hint">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect></svg>
                <span>إذا نسخت صورة، اضغط <kbd>Ctrl</kbd> + <kbd>V</kbd> في أي مكان داخل هذا المربع للصقها فوراً</span>
            </span>
        </div>

        <!-- Previews Container for Pasted/Selected Images -->
        <div id="reply-images-preview" class="image-previews-container" style="display: none; margin-bottom: 1.25rem;"></div>

        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
            <!-- File Attachment Field -->
            <label style="cursor: pointer; display: flex; align-items: center; gap: 8px; margin: 0; background: rgba(255, 255, 255, 0.04); border: 1px solid var(--border-light); padding: 8px 16px; border-radius: 10px; font-size: 0.85rem; color: #cbd5e1; transition: all 0.2s;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border-light)'">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path>
                </svg>
                <span id="reply-attach-label-text">إرفاق صور مع الرد (Screenshots)</span>
                <input id="reply-images-input" type="file" name="images[]" multiple accept="image/*" style="display: none;" />
            </label>

            <button type="submit" class="btn btn-primary" style="padding: 10px 28px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                <span>إرسال الرد</span>
            </button>
        </div>
    </form>
</div>

<!-- Edit Ticket Modal -->
<div id="edit-ticket-modal" style="display: none; position: fixed; inset: 0; background: rgba(4, 7, 14, 0.8); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 100; align-items: center; justify-content: center; padding: 1.5rem;">
    <div class="card" style="width: 100%; max-width: 680px; max-height: 90vh; overflow-y: auto; padding: 2rem; border-color: rgba(255, 255, 255, 0.12); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 1rem;">
            <div>
                <h3 style="font-size: 1.35rem; font-weight: 800; color: #fff;">تعديل بيانات التذكرة</h3>
                <span style="font-size: 0.85rem; color: var(--text-muted);">يمكنك تعديل العنوان، المشروع، الأولوية، أو نص المشكلة</span>
            </div>
            <button onclick="document.getElementById('edit-ticket-modal').style.display='none'" style="background: transparent; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.6rem; line-height: 1;">&times;</button>
        </div>

        <form action="/tickets/{{ $ticket->uuid }}/update" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <!-- Project Selector -->
            @if(auth()->user()->isAdmin())
                <div class="form-group">
                    <label>
                        المشروع التابع له (Project) <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="project_id" required style="border-color: rgba(99, 102, 241, 0.5);">
                        @foreach($projects as $proj)
                            <option value="{{ $proj->id }}" {{ $ticket->project_id == $proj->id ? 'selected' : '' }}>
                                {{ $proj->name }} ({{ $proj->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="form-group">
                    <label>المشروع</label>
                    <input type="text" value="{{ $ticket->project->name ?? 'مشروع مخصص' }}" disabled style="background: rgba(255,255,255,0.03); color: #c7d2fe; cursor: not-allowed;" />
                    <input type="hidden" name="project_id" value="{{ $ticket->project_id }}">
                </div>
            @endif

            <div class="form-group">
                <label>عنوان التذكرة (Title) <span style="color: #ef4444;">*</span></label>
                <input type="text" name="title" value="{{ $ticket->title }}" required />
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
                <div>
                    <label>الأولوية (Priority)</label>
                    <select name="priority">
                        <option value="low" {{ $ticket->priority === 'low' ? 'selected' : '' }}>منخفضة (Low)</option>
                        <option value="normal" {{ $ticket->priority === 'normal' ? 'selected' : '' }}>عادية (Normal)</option>
                        <option value="high" {{ $ticket->priority === 'high' ? 'selected' : '' }}>عالية (High)</option>
                    </select>
                </div>
                <div>
                    <label>التصنيف (Category)</label>
                    <select name="category_id">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $ticket->categories->contains('id', $cat->id) ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>الوسم (Label)</label>
                    <select name="label_id">
                        @foreach($labels as $lbl)
                            <option value="{{ $lbl->id }}" {{ $ticket->labels->contains('id', $lbl->id) ? 'selected' : '' }}>
                                {{ $lbl->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>نص المشكلة الأساسية (Message) <span style="color: #ef4444;">*</span></label>
                <textarea name="message" rows="5" required>{{ $ticket->message }}</textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 2rem; border-top: 1px solid var(--border-subtle); padding-top: 1.25rem;">
                <button type="button" onclick="document.getElementById('edit-ticket-modal').style.display='none'" class="btn btn-outline">إلغاء</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.initImagePaster === 'function') {
            window.initImagePaster({
                formSelector: '#reply-ticket-form',
                inputSelector: '#reply-images-input',
                textareaSelector: '#reply-message-textarea',
                dropzoneSelector: '#reply-message-textarea',
                previewContainerSelector: '#reply-images-preview',
                statusLabelSelector: '#reply-attach-label-text'
            });
        }
    });
</script>
@endsection
