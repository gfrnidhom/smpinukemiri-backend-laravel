<?php

use App\Http\Controllers\Admin\AttendanceReportController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Middleware\EnsureAttendanceAccess;
use App\Livewire\Admin\ResourceManager as AdminResourceManager;
use App\Livewire\Admin\SettingsManager as AdminSettingsManager;
use App\Livewire\Admin\WebDashboard as AdminWebDashboard;
use App\Livewire\Attendance\ClassPromotion as AttendanceClassPromotion;
use App\Livewire\Attendance\Dashboard as AttendanceDashboard;
use App\Livewire\Attendance\DailyInput as AttendanceDailyInput;
use App\Livewire\Attendance\Login as AttendanceLogin;
use App\Livewire\Attendance\PwaLogin as AttendancePwaLogin;
use App\Livewire\Attendance\PwaScanner as AttendancePwaScanner;
use App\Livewire\Attendance\Report as AttendanceReport;
use App\Livewire\Attendance\ScanQr as AttendanceScanQr;
use App\Livewire\Attendance\StudentCheck as AttendanceStudentCheck;
use App\Livewire\Attendance\StudentDetail as AttendanceStudentDetail;
use App\Livewire\Attendance\StudentIdCards as AttendanceStudentIdCards;
use App\Livewire\Attendance\StudentIndex as AttendanceStudentIndex;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\EventController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PPDBController;
use App\Http\Controllers\Frontend\TeacherController;
use App\Http\Controllers\Frontend\SitemapController;
use Illuminate\Support\Facades\Route;



Route::get('/', [HomeController::class, 'index'])->name('home-dashboard');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/postLogin', [AuthController::class, 'postLogin'])->middleware('throttle:10,1')->name('loginPost');
Route::post('/postRegister', [AuthController::class, 'postRegister'])->middleware('throttle:5,1')->name('registrationPost');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/about-us', [AboutController::class, 'index'])->name('about-us');
Route::get('/vision-mission', [AboutController::class, 'visionandmission'])->name('visionMission');
Route::get('/school-profile', [AboutController::class, 'profileSchool'])->name('profileSchool');

Route::get('/ppdb', [PPDBController::class, 'index'])->name('ppdb');

Route::post('/get-cities', [PPDBController::class, 'getCities']);
Route::post('/get-districts', [PPDBController::class, 'getDistricts']);
Route::post('/get-villages', [PPDBController::class, 'getVillages']);

Route::get('/teacher-and-staff', [TeacherController::class, 'index'])->name('teacherandstaff');
Route::get('/events', [EventController::class, 'index'])->name('events');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events-detail');

Route::get('/blogs', [BlogController::class, 'index'])->name('blogs');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs-detail');
Route::post('/blogs/{slug}/sendComment', [BlogController::class, 'sendComment'])->middleware('throttle:6,1')->name('sendComment');
Route::get('/headmaster/{name?}', [TeacherController::class, 'headmaster'])->name('headmaster');

Route::get('/contact-us', [ContactController::class, 'index'])->name('contact-us');
Route::post('/contact-us/sendMessage', [ContactController::class, 'store'])->middleware('throttle:6,1')->name('contact-us.sendMessage');

Route::middleware('auth')->group(function () {
    Route::get('/ppdb/registration/{id}', [PPDBController::class, 'create'])->name('ppdb.registration');
    Route::post('/ppdb/registrationProcess', [PPDBController::class, 'store'])->name('ppdb.registrationStudenPost');
    Route::get('/ppdb/showRegistrationResult', [PPDBController::class, 'result'])->name('ppdb.showRegistrationResult');
    Route::get('/ppdb/showRegistrationResult/{registration_number}', [PPDBController::class, 'resultDetail'])->name('ppdb.showRegistrationResultDetail');

    Route::get('/ppdb/showResumeRegistration/{registration_number}', [PPDBController::class, 'showResumeRegistration'])->name('ppdb.showResumeRegistration');
    Route::get('/download-student-files/{id}', [PPDBController::class, 'downloadStudentFiles'])->name('ppdb.downloadFiles');

    // Admin Attendance PDF Reports (Admin & Wali Kelas only)
    Route::get('/admin/attendance/report-pdf', [AttendanceReportController::class, 'reportPdf'])
        ->middleware('can:view-attendance-reports')
        ->name('admin.attendance.report-pdf');
    Route::get('/admin/attendance/student/{student}/pdf', [AttendanceReportController::class, 'studentPdf'])
        ->middleware('can:view-attendance-reports')
        ->name('admin.attendance.student-pdf');
});

// Panel Admin Utama (Livewire + Tailwind CSS + shadcn UI — Non-Filament)
Route::prefix('admin')->group(function () {
    Route::get('/login', AttendanceLogin::class)->name('admin.login');

    Route::middleware(EnsureAttendanceAccess::class)->group(function () {
        Route::get('/', AdminWebDashboard::class)->name('admin.dashboard');
        Route::get('/manage/{resource}', AdminResourceManager::class)
            ->middleware('can:manage-admin-resources')
            ->name('admin.resource');
        Route::get('/settings/{section?}', AdminSettingsManager::class)
            ->middleware('can:manage-settings')
            ->name('admin.settings');
    });
});

// Dedicated Modern Frontend PWA Scanner App (Mobile-First, Tanpa Sidebar Admin)
Route::prefix('scanner')->group(function () {
    Route::get('/login', AttendancePwaLogin::class)->name('attendance.pwa.login');

    Route::middleware(EnsureAttendanceAccess::class)->group(function () {
        Route::get('/', AttendancePwaScanner::class)->name('attendance.pwa');
        Route::post('/logout', function (\Illuminate\Http\Request $request) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('attendance.pwa.login');
        })->name('attendance.pwa.logout');
    });
});

// Portal Absensi Siswa (Livewire + Tailwind CSS + shadcn UI — Non-Filament)
Route::prefix('absensi')->name('attendance.')->group(function () {
    Route::get('/login', AttendanceLogin::class)->name('login');

    Route::middleware(EnsureAttendanceAccess::class)->group(function () {
        Route::get('/', AttendanceDashboard::class)->name('dashboard');
        Route::get('/scan', AttendanceScanQr::class)->name('scan');
        Route::get('/input', AttendanceDailyInput::class)->name('input');
        Route::get('/cek-siswa', AttendanceStudentCheck::class)->name('check');
        Route::get('/siswa', AttendanceStudentIndex::class)->name('students');
        Route::get('/siswa/{student}', AttendanceStudentDetail::class)->name('students.show');

        Route::get('/kartu-qr', AttendanceStudentIdCards::class)
            ->middleware('can:manage-id-cards')
            ->name('id-cards');
        Route::get('/kenaikan-kelas', AttendanceClassPromotion::class)
            ->middleware('can:manage-class-promotion')
            ->name('promotion');
        Route::get('/laporan', AttendanceReport::class)
            ->middleware('can:view-attendance-reports')
            ->name('report');

        Route::get('/laporan/pdf', [AttendanceReportController::class, 'reportPdf'])
            ->middleware('can:view-attendance-reports')
            ->name('report-pdf');
        Route::get('/siswa/{student}/pdf', [AttendanceReportController::class, 'studentPdf'])
            ->middleware('can:view-attendance-reports')
            ->name('student-pdf');

        Route::post('/logout', function (\Illuminate\Http\Request $request) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('attendance.login');
        })->name('logout');
    });
});
