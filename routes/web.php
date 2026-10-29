<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use Coderflex\LaravelTicket\Models\Category;
use Coderflex\LaravelTicket\Models\Label;

app()->setLocale('ar');
\Carbon\Carbon::setLocale('ar');

if (!function_exists('ensureAuthUser')) {
    function ensureAuthUser()
    {
        return Auth::user();
    }
}

// ==========================================
// 1. AUTHENTICATION & GUEST ROUTES
// ==========================================

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/tickets');
    }
    return redirect('/login');
});

Route::get('/login', function () {
    if (Auth::check()) {
        return redirect('/tickets');
    }
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        $user = Auth::user();
        return redirect()->intended('/tickets')->with('success', 'أهلاً بك يا ' . $user->name . ' (' . ($user->isAdmin() ? 'مدير النظام' : 'عميل مشروع') . ')');
    }

    return back()->with('error', 'بيانات الدخول غير صحيحة، يرجى التحقق من البريد أو كلمة المرور.');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login')->with('success', 'تم تسجيل الخروج بنجاح.');
});



// ==========================================
// 2. TICKETS DASHBOARD (SCOPED BY ROLE)
// ==========================================

$indexHandler = function (Request $request) {
    $user = ensureAuthUser();

    $query = Ticket::with(['user', 'project', 'categories', 'labels', 'messages', 'attachments']);

    // Scope tickets if the user is a Client (Only see their project's tickets)
    if ($user->isClient()) {
        if ($user->project_id) {
            $query->where('project_id', $user->project_id);
        } else {
            $query->where('user_id', $user->id);
        }
    } else {
        // Admin can filter by any project
        if ($projectId = $request->query('project_id')) {
            $query->where('project_id', $projectId);
        }
    }

    // Filter by status
    if ($status = $request->query('status')) {
        if ($status === 'resolved') {
            $query->where('is_resolved', true);
        } else {
            $query->where('status', $status);
        }
    }

    // Search by UUID reference code or problem title
    $search = trim($request->query('search', ''));
    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('uuid', 'like', "%{$search}%")
              ->orWhere('title', 'like', "%{$search}%");
        });
    }

    $tickets = $query->latest()->get();

    // Available projects for the current user
    if ($user->isClient()) {
        $projects = Project::where('id', $user->project_id)->withCount('tickets')->get();
        $statsBase = Ticket::where('project_id', $user->project_id);
    } else {
        $projects = Project::withCount('tickets')->get();
        $statsBase = new Ticket();
    }

    $categories = Category::all();
    $labels = Label::all();

    $selectedProjectId = $request->query('project_id');
    $selectedStatus = $request->query('status');

    $stats = [
        'total' => (clone $statsBase)->count(),
        'open' => (clone $statsBase)->where('status', 'open')->where('is_resolved', false)->count(),
        'closed' => (clone $statsBase)->where('status', 'closed')->where('is_resolved', false)->count(),
        'resolved' => (clone $statsBase)->where('is_resolved', true)->count(),
    ];

    return view('index', compact('tickets', 'projects', 'categories', 'labels', 'stats', 'selectedProjectId', 'selectedStatus', 'search'));
};

Route::middleware('auth')->group(function () use ($indexHandler) {

    // Quick switch between accounts (Protected: Admins or Active Impersonators only)
    Route::get('/switch-user/{id}', function ($id) {
        $currentUser = Auth::user();
        $isImpersonating = session()->has('impersonated_by');

        // Security check: Only Admins or users currently in an impersonation session can switch
        if (!$currentUser->isAdmin() && !$isImpersonating) {
            abort(403, 'غير مصرح لك بتبديل الحسابات.');
        }

        $targetUser = User::findOrFail($id);

        // If an admin is switching to a client, save original admin ID
        if ($currentUser->isAdmin() && !$isImpersonating && $targetUser->id !== $currentUser->id) {
            session()->put('impersonated_by', $currentUser->id);
        }

        // If switching back to an admin account, clear the impersonation flag
        if ($targetUser->isAdmin()) {
            session()->forget('impersonated_by');
        }

        Auth::login($targetUser);
        $roleName = $targetUser->isAdmin() ? 'مدير نظام (كامل الصلاحيات)' : 'عميل (مشروع: ' . ($targetUser->project->name ?? 'غير محدد') . ')';
        return redirect('/tickets')->with('success', 'تم التبديل بنجاح إلى: ' . $targetUser->name . ' — ' . $roleName);
    });

    Route::get('/switch-user-back', function () {
        if (!session()->has('impersonated_by')) {
            return redirect('/tickets');
        }

        $adminId = session()->pull('impersonated_by');
        $admin = User::findOrFail($adminId);
        Auth::login($admin);

        return redirect('/tickets')->with('success', 'تمت العودة بنجاح إلى حساب المدير: ' . $admin->name);
    });

    Route::get('/tickets', $indexHandler);

// Create Ticket (Role-Aware)
Route::post('/tickets', function (Request $request) {
    $user = ensureAuthUser();

    $rules = [
        'title' => 'required|string|max:255',
        'message' => 'required|string',
        'priority' => 'required|in:low,normal,high',
        'images.*' => 'nullable|image|max:10240',
    ];

    // If client, project_id is forced from user profile
    if ($user->isClient()) {
        $projectId = $user->project_id;
    } else {
        $rules['project_id'] = 'required|exists:projects,id';
        $projectId = $request->input('project_id');
    }

    $request->validate($rules);

    /** @var Ticket $ticket */
    $ticket = $user->tickets()->create([
        'title' => $request->input('title'),
        'message' => $request->input('message'),
        'priority' => $request->input('priority'),
        'project_id' => $projectId,
        'status' => 'open',
        'is_resolved' => false,
        'is_locked' => false,
    ]);

    if ($categoryId = $request->input('category_id')) {
        $ticket->attachCategories([$categoryId]);
    }

    if ($labelId = $request->input('label_id')) {
        $ticket->attachLabels([$labelId]);
    }

    // Handle Uploaded Images
    if ($request->hasFile('images')) {
        $uploadDir = storage_path('app/attachments');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach ($request->file('images') as $file) {
            if ($file->isValid()) {
                $originalName = $file->getClientOriginalName();
                $mimeType = $file->getClientMimeType();
                $size = $file->getSize();
                $extension = $file->getClientOriginalExtension() ?: 'bin';
                $filename = time() . '_' . uniqid() . '.' . $extension;

                $file->move($uploadDir, $filename);

                TicketAttachment::create([
                    'ticket_id' => $ticket->id,
                    'message_id' => null,
                    'filename' => $originalName,
                    'path' => $filename,
                    'mime_type' => $mimeType,
                    'size' => $size,
                ]);
            }
        }
    }

    return redirect('/tickets/' . $ticket->uuid)->with('success', 'تم إنشاء التذكرة بنجاح!');
});

// Show Ticket Details (Protected: Client can only view their project's tickets)
Route::get('/tickets/{uuid}', function ($uuid) {
    $user = ensureAuthUser();

    $ticket = Ticket::with(['user', 'project', 'categories', 'labels', 'messages.user', 'attachments'])
        ->whereIdentifier($uuid)
        ->firstOrFail();

    // Security check: If client, verify project match
    if ($user->isClient()) {
        if ($ticket->project_id !== $user->project_id && $ticket->user_id !== $user->id) {
            abort(403, 'غير مسموح لك بالوصول لتذاكر المشاريع الأخرى.');
        }
        $projects = Project::where('id', $user->project_id)->get();
    } else {
        $projects = Project::all();
    }

    $categories = Category::all();
    $labels = Label::all();

    return view('show', compact('ticket', 'projects', 'categories', 'labels'));
});

// Add Reply Message
Route::post('/tickets/{uuid}/messages', function (Request $request, $uuid) {
    $user = ensureAuthUser();

    $request->validate([
        'message' => 'required|string',
        'images.*' => 'nullable|image|max:10240',
    ]);

    $ticket = Ticket::findByIdentifierOrFail($uuid);

    if ($user->isClient() && $ticket->project_id !== $user->project_id && $ticket->user_id !== $user->id) {
        abort(403, 'غير مصرح لك بإضافة رد على هذه التذكرة.');
    }

    $message = $ticket->messages()->create([
        'user_id' => $user->id,
        'message' => $request->input('message'),
    ]);

    if ($request->hasFile('images')) {
        $uploadDir = storage_path('app/attachments');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach ($request->file('images') as $file) {
            if ($file->isValid()) {
                $originalName = $file->getClientOriginalName();
                $mimeType = $file->getClientMimeType();
                $size = $file->getSize();
                $extension = $file->getClientOriginalExtension() ?: 'bin';
                $filename = time() . '_' . uniqid() . '.' . $extension;

                $file->move($uploadDir, $filename);

                TicketAttachment::create([
                    'ticket_id' => $ticket->id,
                    'message_id' => $message->id,
                    'filename' => $originalName,
                    'path' => $filename,
                    'mime_type' => $mimeType,
                    'size' => $size,
                ]);
            }
        }
    }

    return redirect('/tickets/' . $ticket->uuid)->with('success', 'تمت إضافة الرد والمرفقات بنجاح!');
});

// Update Ticket Details
Route::post('/tickets/{uuid}/update', function (Request $request, $uuid) {
    $user = ensureAuthUser();
    $ticket = Ticket::findByIdentifierOrFail($uuid);

    $rules = [
        'title' => 'required|string|max:255',
        'message' => 'required|string',
        'priority' => 'required|in:low,normal,high',
    ];

    if ($user->isAdmin()) {
        $rules['project_id'] = 'required|exists:projects,id';
        $projectId = $request->input('project_id');
    } else {
        $projectId = $ticket->project_id; // Client cannot reassign project
    }

    $request->validate($rules);

    $ticket->update([
        'title' => $request->input('title'),
        'message' => $request->input('message'),
        'priority' => $request->input('priority'),
        'project_id' => $projectId,
    ]);

    if ($categoryId = $request->input('category_id')) {
        $ticket->syncCategories([$categoryId]);
    }

    if ($labelId = $request->input('label_id')) {
        $ticket->syncLabels([$labelId]);
    }

    return redirect('/tickets/' . $ticket->uuid)->with('success', 'تم تعديل بيانات التذكرة بنجاح!');
});

// Ticket Status Controls (ADMIN ONLY)
Route::post('/tickets/{uuid}/quick-status', function (Request $request, $uuid) {
    $user = ensureAuthUser();
    if ($user->isClient()) {
        abort(403, 'غير مصرح للعملاء بتغيير حالة التذاكر.');
    }

    $ticket = Ticket::findByIdentifierOrFail($uuid);
    $status = $request->input('status');

    if ($status === 'resolved') {
        $ticket->markAsResolved();
    } elseif ($status === 'closed') {
        $ticket->close();
        $ticket->update(['is_resolved' => false]);
    } elseif ($status === 'open') {
        $ticket->reopen();
        $ticket->update(['is_resolved' => false]);
    } elseif ($status === 'archived') {
        $ticket->archive();
    }

    return redirect()->back()->with('success', 'تم تحديث حالة التذكرة بنجاح!');
});

Route::post('/tickets/{uuid}/close', function ($uuid) {
    $user = ensureAuthUser();
    if ($user->isClient()) {
        abort(403, 'غير مصرح للعملاء بإغلاق التذاكر.');
    }
    $ticket = Ticket::findByIdentifierOrFail($uuid);
    $ticket->close();
    return redirect('/tickets/' . $ticket->uuid)->with('success', 'تم إغلاق التذكرة بنجاح.');
});

Route::post('/tickets/{uuid}/reopen', function ($uuid) {
    $user = ensureAuthUser();
    if ($user->isClient()) {
        abort(403, 'غير مصرح للعملاء بإعادة فتح التذاكر.');
    }
    $ticket = Ticket::findByIdentifierOrFail($uuid);
    $ticket->reopen();
    return redirect('/tickets/' . $ticket->uuid)->with('success', 'تمت إعادة فتح التذكرة بنجاح.');
});

Route::post('/tickets/{uuid}/resolve', function ($uuid) {
    $user = ensureAuthUser();
    if ($user->isClient()) {
        abort(403, 'غير مصرح للعملاء بتحديد التذكرة كمحلولة.');
    }
    $ticket = Ticket::findByIdentifierOrFail($uuid);
    $ticket->markAsResolved();
    return redirect('/tickets/' . $ticket->uuid)->with('success', 'تم تحديد التذكرة كمحلولة بنجاح.');
});

Route::post('/tickets/{uuid}/delete', function ($uuid) {
    $user = ensureAuthUser();
    $ticket = Ticket::findByIdentifierOrFail($uuid);

    // Only admin or creator can delete
    if (!$user->isAdmin() && $ticket->user_id !== $user->id) {
        abort(403, 'غير مصرح لك بحذف هذه التذكرة.');
    }

    $title = $ticket->title;

    // Cleanup attachments
    foreach ($ticket->attachments as $att) {
        $filePath = storage_path('app/attachments/' . $att->path);
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
        $att->delete();
    }

    // Detach relations and remove messages
    $ticket->messages()->delete();
    $ticket->categories()->detach();
    $ticket->labels()->detach();
    $ticket->delete();

    return redirect('/tickets')->with('success', 'تم حذف التذكرة "' . $title . '" نهائياً بنجاح.');
});

// ==========================================
// 3. PROJECTS MANAGEMENT (ADMIN ONLY)
// ==========================================

Route::get('/projects', function () {
    $user = ensureAuthUser();
    if ($user->isClient()) {
        return redirect('/tickets')->with('error', 'غير مصرح للعملاء بالدخول إلى إدارة المشاريع.');
    }

    $projects = Project::withCount([
        'tickets',
        'tickets as open_tickets_count' => fn($q) => $q->where('status', 'open')->where('is_resolved', false),
        'tickets as resolved_tickets_count' => fn($q) => $q->where('is_resolved', true),
        'tickets as closed_tickets_count' => fn($q) => $q->where('status', 'closed')->where('is_resolved', false),
    ])->latest()->get();

    $stats = [
        'total_projects' => $projects->count(),
        'total_tickets' => Ticket::whereNotNull('project_id')->count(),
        'open_tickets' => Ticket::whereNotNull('project_id')->where('status', 'open')->count(),
    ];

    return view('projects', compact('projects', 'stats'));
});

Route::post('/projects', function (Request $request) {
    $user = ensureAuthUser();
    if ($user->isClient()) {
        abort(403);
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'code' => 'required|string|max:50|unique:projects,code',
        'description' => 'nullable|string',
    ]);

    Project::create([
        'name' => $request->input('name'),
        'code' => strtoupper(trim($request->input('code'))),
        'description' => $request->input('description'),
    ]);

    return redirect()->back()->with('success', 'تم إنشاء المشروع الجديد بنجاح!');
});

Route::post('/projects/{id}/update', function (Request $request, $id) {
    $user = ensureAuthUser();
    if ($user->isClient()) {
        abort(403);
    }

    $project = Project::findOrFail($id);
    $request->validate([
        'name' => 'required|string|max:255',
        'code' => 'required|string|max:50|unique:projects,code,' . $project->id,
        'description' => 'nullable|string',
    ]);

    $project->update([
        'name' => $request->input('name'),
        'code' => strtoupper(trim($request->input('code'))),
        'description' => $request->input('description'),
    ]);

    return redirect()->back()->with('success', 'تم تحديث بيانات المشروع بنجاح!');
});

Route::post('/projects/{id}/delete', function ($id) {
    $user = ensureAuthUser();
    if ($user->isClient()) {
        abort(403);
    }

    $project = Project::findOrFail($id);
    $name = $project->name;
    $project->tickets()->update(['project_id' => null]);
    $project->delete();

    return redirect()->back()->with('success', 'تم حذف المشروع "' . $name . '" بنجاح!');
});

// ==========================================
// 4. USERS MANAGEMENT (ADMIN ONLY)
// ==========================================

Route::get('/users', function () {
    $user = ensureAuthUser();
    if ($user->isClient()) {
        return redirect('/tickets')->with('error', 'غير مصرح للعملاء بالدخول إلى إدارة المستخدمين.');
    }

    $users = User::with('project')->latest()->get();
    $projects = Project::all();

    return view('users', compact('users', 'projects'));
});

Route::post('/users', function (Request $request) {
    $currentUser = ensureAuthUser();
    if ($currentUser->isClient()) {
        abort(403);
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'phone' => 'nullable|string|max:50',
        'password' => 'required|string|min:6',
        'role' => 'required|in:admin,client',
        'project_id' => 'nullable|exists:projects,id',
    ]);

    User::create([
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'phone' => $request->input('phone'),
        'password' => Hash::make($request->input('password')),
        'role' => $request->input('role'),
        'project_id' => $request->input('role') === 'client' ? $request->input('project_id') : null,
    ]);

    return redirect()->back()->with('success', 'تمت إضافة المستخدم الجديد بنجاح!');
});

Route::post('/users/{id}/update', function (Request $request, $id) {
    $currentUser = ensureAuthUser();
    if ($currentUser->isClient()) {
        abort(403);
    }

    $targetUser = User::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $targetUser->id,
        'phone' => 'nullable|string|max:50',
        'role' => 'required|in:admin,client',
        'project_id' => 'nullable|exists:projects,id',
    ]);

    $data = [
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'phone' => $request->input('phone'),
        'role' => $request->input('role'),
        'project_id' => $request->input('role') === 'client' ? $request->input('project_id') : null,
    ];

    if ($password = $request->input('password')) {
        $data['password'] = Hash::make($password);
    }

    $targetUser->update($data);

    return redirect()->back()->with('success', 'تم تعديل بيانات المستخدم بنجاح!');
});

Route::post('/users/{id}/delete', function ($id) {
    $currentUser = ensureAuthUser();
    if ($currentUser->isClient()) {
        abort(403);
    }

    if ($currentUser->id == $id) {
        return redirect()->back()->with('error', 'لا يمكنك حذف حسابك الشخصي الحالي.');
    }

    $targetUser = User::findOrFail($id);
    $name = $targetUser->name;
    $targetUser->delete();

    return redirect()->back()->with('success', 'تم حذف المستخدم (' . $name . ') بنجاح.');
});

// ==========================================
// 5. PROFILE PAGE (ACCESSIBLE BY BOTH)
// ==========================================

Route::get('/profile', function () {
    $user = ensureAuthUser();
    return view('profile', compact('user'));
});

Route::post('/profile', function (Request $request) {
    $user = ensureAuthUser();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'phone' => 'nullable|string|max:50',
    ]);

    $data = [
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'phone' => $request->input('phone'),
    ];

    if ($password = $request->input('password')) {
        $data['password'] = Hash::make($password);
    }

    $user->update($data);

    return redirect('/profile')->with('success', 'تم تحديث بياناتك الشخصية بنجاح!');
});

// ==========================================
// 6. ATTACHMENT VIEWING
// ==========================================

Route::get('/attachments/{attachment}', function ($id) {
    $attachment = TicketAttachment::findOrFail($id);
    $filePath = storage_path('app/attachments/' . $attachment->path);

    if (!file_exists($filePath)) {
        abort(404, 'الملف المرفق غير موجود');
    }

    return response()->file($filePath, [
        'Content-Type' => $attachment->mime_type ?? 'application/octet-stream',
        'Content-Disposition' => 'inline; filename="' . $attachment->filename . '"',
    ]);
});

Route::get('/tickets/{uuid}/{action}', function ($uuid) {
    return redirect('/tickets/' . $uuid);
});

});

