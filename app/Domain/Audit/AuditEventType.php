<?php

declare(strict_types=1);

namespace App\Domain\Audit;

enum AuditEventType: string
{
    case LoginSucceeded = 'auth.login_succeeded';
    case LoginFailed = 'auth.login_failed';
    case LoginThrottled = 'auth.login_throttled';
    case LoggedOut = 'auth.logged_out';
    case SessionRevoked = 'auth.session_revoked';
    case PasswordChanged = 'account.password_changed';
    case UserCreated = 'user.created';
    case EmployeeUpdated = 'employee.updated';
    case EmployeeActivated = 'employee.activated';
    case EmployeeDeactivated = 'employee.deactivated';
    case EmployeePasswordReset = 'employee.password_reset';
    case EmployeesImported = 'employee.imported';
    case PartnerCreated = 'partner.created';
    case PartnerUpdated = 'partner.updated';
    case FiscalYearCreated = 'fiscal_year.created';
    case FiscalYearActivated = 'fiscal_year.activated';
    case FiscalYearUpdated = 'fiscal_year.updated';
    case AcademyCreated = 'academy.created';
    case AcademyUpdated = 'academy.updated';
    case AcademyDeleted = 'academy.deleted';
    case ExecutionCreated = 'execution.created';
    case ExecutionUpdated = 'execution.updated';
    case ExecutionPlanSubmitted = 'execution.plan_submitted';
    case ExecutionPlanApproved = 'execution.plan_approved';
    case ExecutionPlanReturned = 'execution.plan_returned';
    case FacilitationLetterUpdated = 'facilitation_letter.updated';
    case TrainingCancelled = 'training.cancelled';
    case TrainingRestored = 'training.restored';

    public function label(): string
    {
        return match ($this) {
            self::LoginSucceeded => 'Login berhasil',
            self::LoginFailed => 'Login gagal',
            self::LoginThrottled => 'Login dibatasi karena terlalu banyak percobaan',
            self::LoggedOut => 'Keluar',
            self::SessionRevoked => 'Sesi dicabut karena akun nonaktif',
            self::PasswordChanged => 'Kata sandi diganti',
            self::UserCreated => 'Akun dibuat',
            self::EmployeeUpdated => 'Data pegawai diubah',
            self::EmployeeActivated => 'Akun diaktifkan',
            self::EmployeeDeactivated => 'Akun dinonaktifkan',
            self::EmployeePasswordReset => 'Kata sandi direset administrator',
            self::EmployeesImported => 'Impor pegawai',
            self::PartnerCreated => 'Mitra didaftarkan',
            self::PartnerUpdated => 'Mitra diubah',
            self::FiscalYearCreated => 'Tahun anggaran ditambahkan',
            self::FiscalYearActivated => 'Tahun anggaran diaktifkan',
            self::FiscalYearUpdated => 'Tahun anggaran diubah',
            self::AcademyCreated => 'Akademi ditambahkan',
            self::AcademyUpdated => 'Akademi diubah',
            self::AcademyDeleted => 'Akademi dihapus',
            self::ExecutionCreated => 'Pelaksanaan ditambahkan',
            self::ExecutionUpdated => 'Pelaksanaan diubah',
            self::ExecutionPlanSubmitted => 'Rencana diajukan',
            self::ExecutionPlanApproved => 'Rencana ditetapkan',
            self::ExecutionPlanReturned => 'Rencana dikembalikan',
            self::FacilitationLetterUpdated => 'SPF diperbarui',
            self::TrainingCancelled => 'Pelatihan dibatalkan',
            self::TrainingRestored => 'Pelatihan dipulihkan',
        };
    }
}
