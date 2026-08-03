<?php
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AcademicController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// ---- Guest routes ----
Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class,
                'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
});

// ---- Authenticated routes ----
Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class,
                'logout'])->name('logout');
        Route::get('/', [DashboardController::class,
                'index'])->name('dashboard');
        // People management: Super Admin, IT Admin, Head Teacher, Assistant Head Teacher
        Route::middleware('role:super_admin,it_admin,head_teacher,assistant_head_teacher')->group(function
            () {
                Route::get('/students', [StudentController::class,
                        'index'])->name('students.index');
                Route::post('/students', [StudentController::class,
                        'store'])->name('students.store');
                Route::put('/students/{student}', [StudentController::class,
                        'update'])->name('students.update');
                Route::delete('/students/{student}', [StudentController::class,
                        'destroy'])->name('students.destroy');
                Route::get('/teachers', [TeacherController::class,
                        'index'])->name('teachers.index');
                Route::post('/teachers', [TeacherController::class,
                        'store'])->name('teachers.store');
                Route::put('/teachers/{teacher}', [TeacherController::class,
                        'update'])->name('teachers.update');
                Route::delete('/teachers/{teacher}', [TeacherController::class,
                        'destroy'])->name('teachers.destroy');
                Route::get('/guardians', [GuardianController::class,
                        'index'])->name('guardians.index');
                Route::post('/guardians', [GuardianController::class,
                        'store'])->name('guardians.store');
                Route::put('/guardians/{guardian}', [GuardianController::class,
                        'update'])->name('guardians.update');
                Route::delete('/guardians/{guardian}', [GuardianController::class,
                        'destroy'])->name('guardians.destroy');
        });
        // Academic setup --- Super Admin, IT Admin, Head Teacher
        Route::middleware('role:super_admin,it_admin,head_teacher')->prefix('academic')->name('academic.')->group(function
            () {
                Route::get('/', [AcademicController::class,
                        'index'])->name('index');
                Route::post('/years', [AcademicController::class,
                        'storeYear'])->name('years.store');
                Route::post('/terms', [AcademicController::class,
                        'storeTerm'])->name('terms.store');
                Route::post('/classes', [AcademicController::class,
                        'storeClass'])->name('classes.store');
                Route::post('/classes/{schoolClass}/allocate',
                    [AcademicController::class,
                        'allocateSubjects'])->name('classes.allocate');
                Route::post('/streams', [AcademicController::class,
                        'storeStream'])->name('streams.store');
                Route::post('/subjects', [AcademicController::class,
                        'storeSubject'])->name('subjects.store');
        });
        // Exams --- visible to all staff roles
        Route::middleware('role:super_admin,it_admin,head_teacher,assistant_head_teacher,academic_teacher,class_teacher,subject_teacher')->group(function
            () {
                Route::get('/exams', [ExamController::class,
                        'index'])->name('exams.index');
                Route::post('/exams', [ExamController::class,
                        'store'])->name('exams.store');
                Route::post('/exams/categories', [ExamController::class,
                        'storeCategory'])->name('exams.categories.store');
                Route::delete('/exams/{exam}', [ExamController::class,
                        'destroy'])->name('exams.destroy');
        });
        // Marks entry --- teaching roles
        Route::middleware('role:super_admin,it_admin,academic_teacher,class_teacher,subject_teacher')->group(function
            () {
                Route::get('/marks', [MarkController::class,
                        'entry'])->name('marks.entry');
                Route::post('/marks', [MarkController::class,
                        'store'])->name('marks.store');
        });
        // Results: processing/review/approval workflow, all staff roles can view
        Route::middleware('role:super_admin,it_admin,head_teacher,assistant_head_teacher,academic_teacher,class_teacher,subject_teacher')->group(function
            () {
                Route::get('/results', [ResultController::class,
                        'index'])->name('results.index');
                Route::get('/results/{result}/report-card', [ResultController::class,
                        'reportCard'])->name('results.report-card');
                Route::post('/results/{result}/review', [ResultController::class,
                        'review'])->name('results.review');
                Route::post('/results/{result}/approve', [ResultController::class,
                        'approve'])->name('results.approve');
        });
        Route::middleware('role:super_admin,it_admin,head_teacher')->group(function
            () {
                Route::post('/results/process/{term}', [ResultController::class,
                        'process'])->name('results.process');
                Route::post('/results/publish/{term}', [ResultController::class,
                        'publish'])->name('results.publish');
        });
        // Parent Portal
        Route::middleware('role:parent')->prefix('portal')->name('portal.')->group(function
            () {
                Route::get('/results', [PortalController::class,
                        'results'])->name('results');
        });
        // Settings
        Route::middleware('role:super_admin,it_admin,head_teacher')->group(function
            () {
                Route::get('/settings', [SettingsController::class,
                        'index'])->name('settings.index');
                Route::post('/settings', [SettingsController::class,
                        'update'])->name('settings.update');
        });
        // Certificates
        Route::middleware('role:super_admin,it_admin,head_teacher')->prefix('certificates')->name('certificates.')->group(function
            () {
                Route::get('/', [CertificateController::class,
                        'index'])->name('index');
                Route::post('/templates', [CertificateController::class,
                        'storeTemplate'])->name('templates.store');
                Route::get('/templates/{certificateTemplate}/position',
                    [CertificateController::class,
                        'positioner'])->name('positioner');
                Route::post('/templates/{certificateTemplate}/fields',
                    [CertificateController::class,
                        'saveFields'])->name('fields.save');
                Route::post('/templates/{certificateTemplate}/generate',
                    [CertificateController::class,
                        'generateForStudent'])->name('generate');
                Route::get('/best-students', [CertificateController::class,
                        'bestStudentsForm'])->name('best-students.form');
                Route::post('/best-students', [CertificateController::class,
                        'generateBestStudents'])->name('best-students.generate');
                Route::get('/download/{generatedCertificate}',
                    [CertificateController::class,
                        'download'])->name('download');
        });
        
        Route::middleware('role:super_admin,it_admin')->prefix('backups')->name('backups.')->group(function 
            () {
                Route::get('/', [App\Http\Controllers\BackupController::class, 'index'])->name('index');
                Route::post('/', [App\Http\Controllers\BackupController::class, 'store'])->name('store');
                Route::get('/{backup}/download', [App\Http\Controllers\BackupController::class, 'download'])->name('download');
                Route::post('/{backup}/restore', [App\Http\Controllers\BackupController::class, 'restore'])->name('restore');
                Route::post('/restore-upload', [App\Http\Controllers\BackupController::class, 'restoreUpload'])->name('restore-upload');
                Route::delete('/{backup}', [App\Http\Controllers\BackupController::class, 'destroy'])->name('destroy');
        });

        
});