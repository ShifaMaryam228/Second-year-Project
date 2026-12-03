
<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminSettingsController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\InstituteCertificateController;
use App\Http\Controllers\InstituteController;
use App\Http\Controllers\InstituteDashboardController;
use App\Http\Controllers\InstituteStudentController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', function () {
    return view('welcome');
});

Route::post('/verify', CertificateVerificationController::class)
    ->name('certificates.verify');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');

Route::prefix('admin')->name('admin.')->middleware('role:SYSTEM_ADMIN')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/institutes', [InstituteController::class, 'index'])->name('institutes.index');
    Route::post('/institutes/{institute}/approve', [InstituteController::class, 'approve'])->name('institutes.approve');
    Route::post('/institutes/{institute}/reject', [InstituteController::class, 'reject'])->name('institutes.reject');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/status', [AdminUserController::class, 'toggleStatus'])->name('users.status');
    Route::get('/activity', [AdminDashboardController::class, 'activity'])->name('activity');
    Route::get('/audit-logs', [AdminDashboardController::class, 'auditLogs'])->name('audit-logs');
    Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');
    Route::get('/reports/certificates.csv', [AdminDashboardController::class, 'exportCertificates'])->name('reports.certificates');
    Route::get('/settings', [AdminSettingsController::class, 'edit'])->name('settings');
    Route::put('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
});

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])
        ->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:10,1')
        ->name('password.update');

    // Registration
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::prefix('institute')->name('institute.')->middleware('role:INSTITUTE_STAFF')->group(function () {
        Route::get('/dashboard', [InstituteDashboardController::class, 'index'])->name('dashboard');
        Route::get('/students', [InstituteStudentController::class, 'index'])->name('students.index');
        Route::post('/students', [InstituteStudentController::class, 'store'])->name('students.store');
        Route::get('/students/{student}/edit', [InstituteStudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{student}', [InstituteStudentController::class, 'update'])->name('students.update');
        Route::post('/students/{student}/claim-code', [InstituteStudentController::class, 'issueClaimCode'])->name('students.claim-code');
        Route::get('/certificates', [InstituteCertificateController::class, 'index'])->name('certificates.index');
        Route::get('/certificates/create', [InstituteCertificateController::class, 'create'])->name('certificates.create');
        Route::post('/certificates', [InstituteCertificateController::class, 'store'])->name('certificates.store');
        Route::post('/certificates/{certificate}/revoke', [InstituteCertificateController::class, 'revoke'])->name('certificates.revoke');
        Route::get('/verifications', [InstituteCertificateController::class, 'verifications'])->name('verifications');
        Route::get('/settings', [InstituteDashboardController::class, 'editSettings'])->name('settings');
        Route::put('/settings', [InstituteDashboardController::class, 'updateSettings'])->name('settings.update');
    });

    Route::prefix('student')->name('student.')->middleware('role:STUDENT')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::post('/claim', [StudentDashboardController::class, 'claim'])->name('claim');
        Route::get('/certificates', [StudentDashboardController::class, 'certificates'])->name('certificates');
        Route::get('/certificates/{certificate}', [StudentDashboardController::class, 'showCertificate'])->name('certificates.show');
        Route::get('/profile', [StudentDashboardController::class, 'editProfile'])->name('profile');
        Route::put('/profile', [StudentDashboardController::class, 'updateProfile'])->name('profile.update');
    });
});
