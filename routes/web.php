<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $activeNotification = \App\Models\Notification::where('is_active', true)->first();
    return view('welcome', compact('activeNotification'));
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public pages routes
Route::get('/about', function () {
    return view('public.about');
})->name('about');
Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
})->name('health');

Route::get('/courses', function () {
    return view('public.courses');
})->name('courses');

Route::get('/results', function () {
    return view('public.results');
})->name('results');

Route::get('/gallery', function () {
    return view('public.gallery');
})->name('gallery');

Route::get('/contact', function () {
    return view('public.contact');
})->name('contact');

// 301 Redirects - Old URLs to New URLs
Route::redirect('/our-director', '/about', 301);
Route::redirect('/contact-us', '/contact', 301);
Route::redirect('/result', '/results', 301);
Route::redirect('/album', '/gallery', 301);
Route::redirect('/class-6t10', '/courses', 301);
Route::redirect('/why-oc', '/about', 301);
Route::redirect('/student-journey', '/about', 301);
Route::redirect('/mission-vision', '/about', 301);
Route::redirect('/acedmic-team', '/about', 301);
Route::redirect('/iit-jee-neet', '/results', 301);
Route::redirect('/class-11t12', '/courses', 301);
Route::redirect('/admin-panel', '/about', 301);
Route::redirect('/class-7t10', '/courses', 301);
Route::redirect('/videos', '/courses', 301);

// Also handle www vs non-www variations
Route::redirect('/about-us', '/about', 301);

Route::post('/contact', function (Illuminate\Http\Request $request) {
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'required|regex:/^[0-9]{10}$/|numeric',
        'message' => 'required|string|min:20|max:2000',
    ], [
        'phone.regex' => 'Phone number must be exactly 10 digits.',
    ]);

    \App\Models\Contact::create([
        'name' => $request->first_name . ' ' . $request->last_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'message' => $request->message,
        'status' => 'unread',
    ]);

    return redirect()->back()->with('success', 'Thank you! Your message has been sent to the admin.');
})->name('contact.submit');

// Fix: Add a generic dashboard route that redirects based on role
Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'teacher') {
        return redirect()->route('teacher.dashboard');
    }
    return redirect()->route('student.dashboard');
})->middleware(['auth'])->name('dashboard');


// Student routes (middleware: auth, role:student)
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/attendance', [StudentController::class, 'attendance'])->name('attendance');
    Route::get('/marks', [StudentController::class, 'marks'])->name('marks');
    Route::get('/assignments', [StudentController::class, 'assignments'])->name('assignments');
    Route::post('/assignments/upload', [StudentController::class, 'uploadAssignment'])->name('assignments.upload');
    Route::get('/remarks', [StudentController::class, 'remarks'])->name('remarks');
    Route::get('/timetable', [StudentController::class, 'timetable'])->name('timetable');
    Route::get('/contact', [StudentController::class, 'contact'])->name('contact');
    Route::post('/contact', [StudentController::class, 'submitContact'])->name('contact.submit');
});

// Teacher routes (middleware: auth, role:teacher)
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
    Route::get('/attendance', [TeacherController::class, 'showAttendance'])->name('attendance');
    Route::post('/attendance/mark', [TeacherController::class, 'markAttendance'])->name('attendance.mark');
    Route::delete('/attendance/delete', [TeacherController::class, 'deleteAttendance'])->name('attendance.delete');
    Route::get('/marks', [TeacherController::class, 'marks'])->name('marks');
    Route::post('/marks/save', [TeacherController::class, 'saveMarks'])->name('saveMarks');
    Route::post('/exams/schedule', [TeacherController::class, 'scheduleExam'])->name('exams.schedule');
    Route::delete('/exams/schedule/{id}', [TeacherController::class, 'deleteExamSchedule'])->name('exams.schedule.delete');
    Route::get('/assignments', [TeacherController::class, 'assignments'])->name('assignments');
    Route::post('/assignments/create', [TeacherController::class, 'createAssignment'])->name('assignments.create');
    Route::delete('/assignments/{id}', [TeacherController::class, 'deleteAssignment'])->name('assignments.delete');
    Route::get('/assignments/{id}/submissions', [TeacherController::class, 'viewSubmissions'])->name('submissions');
    Route::patch('/submissions/{id}/marks', [TeacherController::class, 'updateMarks'])->name('updateMarks');
    Route::get('/remarks', [TeacherController::class, 'showRemarks'])->name('remarks');
    Route::post('/remarks/add', [TeacherController::class, 'addRemark'])->name('remarks.add');
    Route::delete('/remarks/{id}', [TeacherController::class, 'deleteRemark'])->name('remarks.delete');
    Route::get('/students', [TeacherController::class, 'students'])->name('students');
    Route::get('/timetable', [TeacherController::class, 'timetable'])->name('timetable');
});

// Admin routes (middleware: auth, role:admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/students', [AdminController::class, 'students'])->name('students');
    Route::post('/students/add', [AdminController::class, 'addStudent'])->name('students.add');
    Route::put('/students/{id}', [AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{id}', [AdminController::class, 'deleteStudent'])->name('students.delete');
    Route::get('/teachers', [AdminController::class, 'teachers'])->name('teachers');
    Route::post('/teachers/add', [AdminController::class, 'addTeacher'])->name('teachers.add');
    Route::put('/teachers/{id}', [AdminController::class, 'updateTeacher'])->name('teachers.update');
    Route::delete('/teachers/{id}', [AdminController::class, 'deleteTeacher'])->name('teachers.delete');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/contacts', [AdminController::class, 'contacts'])->name('contacts');
    Route::post('/contacts/{id}/read', [AdminController::class, 'markRead'])->name('contacts.read');
    Route::delete('/contacts/{id}', [AdminController::class, 'deleteContact'])->name('contacts.delete');
    Route::get('/timetable', [AdminController::class, 'timetable'])->name('timetable');
    Route::post('/timetable/add', [AdminController::class, 'addTimetable'])->name('timetable.add');
    Route::delete('/timetable/{id}', [AdminController::class, 'deleteTimetable'])->name('timetable.delete');

    Route::get('/pending-users', [AdminController::class, 'pendingUsers'])->name('pending-users');
    Route::post('/approve-user/{id}', [AdminController::class, 'approveUser'])->name('approve-user');
    Route::post('/reject-user/{id}', [AdminController::class, 'rejectUser'])->name('reject-user');

    Route::get('/classes', [AdminController::class, 'classes'])->name('classes');
    Route::post('/classes/add', [AdminController::class, 'addClass'])->name('classes.add');
    Route::put('/classes/{id}', [AdminController::class, 'editClass'])->name('classes.update');
    Route::delete('/classes/{id}', [AdminController::class, 'deleteClass'])->name('classes.delete');

    // Admin management of Assignments, Attendance, and Marks
    Route::get('/assignments', [AdminController::class, 'assignmentsPage'])->name('assignments');
    Route::post('/assignments/create', [AdminController::class, 'createAssignment'])->name('assignments.create');
    Route::delete('/assignments/{id}', [AdminController::class, 'deleteAssignment'])->name('assignments.delete');

    Route::get('/attendance', [AdminController::class, 'attendancePage'])->name('attendance');
    Route::post('/attendance/mark', [AdminController::class, 'markAttendance'])->name('attendance.mark');
    Route::delete('/attendance/delete', [AdminController::class, 'deleteAttendance'])->name('attendance.delete');

    Route::get('/marks', [AdminController::class, 'marksPage'])->name('marks');
    Route::post('/marks/save', [AdminController::class, 'saveMarks'])->name('saveMarks');
    Route::post('/exams/schedule', [AdminController::class, 'scheduleExam'])->name('exams.schedule');
    Route::delete('/exams/schedule/{id}', [AdminController::class, 'deleteExamSchedule'])->name('exams.schedule.delete');

    // Admin Assignment Submissions
    Route::get('/assignments/{id}/submissions', [AdminController::class, 'viewSubmissions'])->name('assignments.submissions');
    Route::patch('/submissions/{id}/marks', [AdminController::class, 'updateMarks'])->name('submissions.updateMarks');

    // Admin Notification Bar management
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications', [NotificationController::class, 'store'])->name('notifications.store');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});

Route::get('/pending-approval', function () {
    return view('auth.pending-approval');
})->name('pending-approval');

Route::get('/rejected', function () {
    return view('auth.rejected');
})->name('rejected');

Route::get('/sitemap.xml', function () {
    $content = '<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>https://www.optimalclasses.in/</loc>
        <priority>1.0</priority>
        <changefreq>weekly</changefreq>
    </url>
    <url>
        <loc>https://www.optimalclasses.in/about</loc>
        <priority>0.9</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>https://www.optimalclasses.in/courses</loc>
        <priority>0.9</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>https://www.optimalclasses.in/results</loc>
        <priority>0.8</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>https://www.optimalclasses.in/gallery</loc>
        <priority>0.7</priority>
        <changefreq>monthly</changefreq>
    </url>
    <url>
        <loc>https://www.optimalclasses.in/contact</loc>
        <priority>0.8</priority>
        <changefreq>monthly</changefreq>
    </url>
</urlset>';
    return response($content, 200)->header('Content-Type', 'application/xml');
});

Route::redirect('/home', '/', 301);

require __DIR__.'/auth.php';
