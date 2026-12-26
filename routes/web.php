<?php

use App\Http\Controllers\Account\PasswordController;
use App\Http\Controllers\ActionController;
use App\Http\Controllers\Admin\AcademyController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\EmployeeImportController;
use App\Http\Controllers\Admin\FiscalYearController;
use App\Http\Controllers\Admin\StandardEvidenceController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\ExecutionController;
use App\Http\Controllers\ExecutionPlanController;
use App\Http\Controllers\ExecutionScheduleController;
use App\Http\Controllers\FacilitationLetterController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PerformanceIndicatorController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\SelectedFiscalYearController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\TrainingLinkController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
});

Route::middleware(['auth', 'password.change-required'])->group(function (): void {
    Route::post('/logout', LogoutController::class)->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/calendar', CalendarController::class)->name('calendar.index');

    Route::get('/account/password', [PasswordController::class, 'edit'])->name('account.password.edit');
    Route::put('/account/password', [PasswordController::class, 'update'])->name('account.password.update');

    // Mitra: semua pegawai melihat; hanya Super Admin yang mengelola.
    Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
    Route::post('/partners', [PartnerController::class, 'store'])->middleware('can:manage-organization')->name('partners.store');
    Route::put('/partners/{partner}', [PartnerController::class, 'update'])->middleware('can:manage-organization')->name('partners.update');

    Route::post('/fiscal-year/selected', SelectedFiscalYearController::class)->name('fiscal-years.select');
    Route::get('/trainings', [TrainingController::class, 'index'])->name('trainings.index');
    Route::get('/executions/{execution}', [ExecutionController::class, 'show'])->whereNumber('execution')->name('executions.show');
    // Super Admin atau admin utama pelatihan itu; diperiksa dan dicatat di OpenParticipantList.
    Route::get('/executions/{execution}/trainings/{training}/participant-list', [TrainingLinkController::class, 'openParticipantList'])->scopeBindings()->name('executions.trainings.participant-list');

    // Hasil peserta dan target PK hanya berisi jumlah, sehingga dapat dilihat semua pegawai.
    Route::get('/results', [ResultController::class, 'index'])->name('results.index');
    Route::get('/performance-indicators', [PerformanceIndicatorController::class, 'index'])->name('performance-indicators.index');

    // Khusus Super Admin.
    Route::middleware('can:manage-organization')->group(function (): void {
        Route::get('/actions', ActionController::class)->name('actions.index');

        Route::get('/executions/create', [ExecutionController::class, 'create'])->name('executions.create');
        Route::post('/executions', [ExecutionController::class, 'store'])->name('executions.store');
        Route::get('/executions/day-counts', [ExecutionScheduleController::class, 'dayCounts'])->name('executions.day-counts');
        Route::get('/executions/next-batch', [ExecutionScheduleController::class, 'nextBatch'])->name('executions.next-batch');
        Route::get('/executions/overlaps', [ExecutionScheduleController::class, 'overlaps'])->name('executions.overlaps');
        Route::get('/executions/{execution}/edit', [ExecutionController::class, 'edit'])->name('executions.edit');
        Route::put('/executions/{execution}', [ExecutionController::class, 'update'])->name('executions.update');
        Route::post('/executions/{execution}/submit', [ExecutionPlanController::class, 'submit'])->name('executions.submit');
        Route::post('/executions/{execution}/approve', [ExecutionPlanController::class, 'approve'])->name('executions.approve');
        Route::post('/executions/{execution}/return', [ExecutionPlanController::class, 'returnForRevision'])->name('executions.return');
        Route::post('/executions/{execution}/trainings/{training}/cancel', [ExecutionPlanController::class, 'cancelTraining'])->name('executions.trainings.cancel');
        Route::post('/executions/{execution}/trainings/{training}/restore', [ExecutionPlanController::class, 'restoreTraining'])->name('executions.trainings.restore');

        Route::put('/executions/{execution}/letters/{letter}', [FacilitationLetterController::class, 'update'])->scopeBindings()->name('executions.letters.update');

        Route::delete('/executions/{execution}', [ExecutionController::class, 'destroy'])->name('executions.destroy');
        Route::put('/executions/{execution}/trainings/{training}/links/{link}', [TrainingLinkController::class, 'update'])->name('executions.trainings.links.update');

        Route::post('/executions/{execution}/evidences', [EvidenceController::class, 'store'])->name('evidences.store');
        Route::put('/evidences/{evidence}', [EvidenceController::class, 'update'])->name('evidences.update');
        Route::post('/evidences/{evidence}/waive', [EvidenceController::class, 'waive'])->name('evidences.waive');
        Route::post('/evidences/{evidence}/restore', [EvidenceController::class, 'restore'])->name('evidences.restore');
        Route::delete('/evidences/{evidence}', [EvidenceController::class, 'destroy'])->name('evidences.destroy');

        Route::get('/results/{training}/edit', [ResultController::class, 'edit'])->name('results.edit');
        Route::put('/results/{training}', [ResultController::class, 'update'])->name('results.update');

        Route::post('/performance-indicators', [PerformanceIndicatorController::class, 'store'])->name('performance-indicators.store');
        Route::put('/performance-indicators/{indicator}', [PerformanceIndicatorController::class, 'update'])->name('performance-indicators.update');
        Route::delete('/performance-indicators/{indicator}', [PerformanceIndicatorController::class, 'destroy'])->name('performance-indicators.destroy');

        Route::get('/standard-evidences', [StandardEvidenceController::class, 'index'])->name('standard-evidences.index');
        Route::post('/standard-evidences', [StandardEvidenceController::class, 'store'])->name('standard-evidences.store');
        Route::put('/standard-evidences/{standardEvidence}', [StandardEvidenceController::class, 'update'])->name('standard-evidences.update');

        Route::get('/themes', [ThemeController::class, 'index'])->name('themes.index');
        Route::post('/themes', [ThemeController::class, 'store'])->name('themes.store');
        Route::get('/themes/options', [ThemeController::class, 'options'])->name('themes.options');
        Route::put('/themes/{theme}', [ThemeController::class, 'update'])->name('themes.update');
        Route::post('/themes/{theme}/activate', [ThemeController::class, 'activate'])->name('themes.activate');
        Route::post('/themes/{theme}/deactivate', [ThemeController::class, 'deactivate'])->name('themes.deactivate');

        Route::get('/fiscal-years', [FiscalYearController::class, 'index'])->name('fiscal-years.index');
        Route::post('/fiscal-years', [FiscalYearController::class, 'store'])->name('fiscal-years.store');
        Route::post('/fiscal-years/{fiscalYear}/activate', [FiscalYearController::class, 'activate'])->name('fiscal-years.activate');
        Route::post('/fiscal-years/{fiscalYear}/academies', [AcademyController::class, 'store'])->name('academies.store');
        Route::put('/academies/{academy}', [AcademyController::class, 'update'])->name('academies.update');
        Route::post('/academies/{academy}/activate', [AcademyController::class, 'activate'])->name('academies.activate');
        Route::post('/academies/{academy}/deactivate', [AcademyController::class, 'deactivate'])->name('academies.deactivate');
        Route::delete('/academies/{academy}', [AcademyController::class, 'destroy'])->name('academies.destroy');

        Route::get('/audit-logs', AuditLogController::class)->name('audit-logs.index');

        Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/employees/import', [EmployeeImportController::class, 'create'])->name('employees.import.create');
        Route::post('/employees/import', [EmployeeImportController::class, 'store'])->name('employees.import.store');
        Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->whereNumber('employee')->name('employees.show');
        Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
        Route::post('/employees/{employee}/activate', [EmployeeController::class, 'activate'])->name('employees.activate');
        Route::post('/employees/{employee}/deactivate', [EmployeeController::class, 'deactivate'])->name('employees.deactivate');
        Route::post('/employees/{employee}/password', [EmployeeController::class, 'resetPassword'])->name('employees.password');
    });
});
