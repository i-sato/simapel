<?php

namespace App\Providers;

use App\Application\Accountability\Contracts\EvidenceRepository;
use App\Application\Accountability\Contracts\StandardEvidenceRepository;
use App\Application\Audit\Contracts\AuditTrail;
use App\Application\Execution\Contracts\ExecutionRepository;
use App\Application\FiscalYear\Contracts\AcademyRepository;
use App\Application\FiscalYear\Contracts\FiscalYearRepository;
use App\Application\Identity\Contracts\PasswordHasher;
use App\Application\Identity\Contracts\SessionTerminator;
use App\Application\Identity\Contracts\UserAccountRepository;
use App\Application\Partner\Contracts\PartnerRepository;
use App\Application\Performance\Contracts\IndicatorRepository;
use App\Application\Result\Contracts\ResultRepository;
use App\Application\Shared\Contracts\Clock;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Theme\Contracts\ThemeRepository;
use App\Domain\Identity\PasswordPolicy;
use App\Infrastructure\Persistence\DatabaseTransaction;
use App\Infrastructure\Persistence\EloquentAcademyRepository;
use App\Infrastructure\Persistence\EloquentAuditTrail;
use App\Infrastructure\Persistence\EloquentEvidenceRepository;
use App\Infrastructure\Persistence\EloquentExecutionRepository;
use App\Infrastructure\Persistence\EloquentFiscalYearRepository;
use App\Infrastructure\Persistence\EloquentIndicatorRepository;
use App\Infrastructure\Persistence\EloquentPartnerRepository;
use App\Infrastructure\Persistence\EloquentResultRepository;
use App\Infrastructure\Persistence\EloquentStandardEvidenceRepository;
use App\Infrastructure\Persistence\EloquentThemeRepository;
use App\Infrastructure\Persistence\EloquentUserAccountRepository;
use App\Infrastructure\Security\LaravelPasswordHasher;
use App\Infrastructure\Session\DatabaseSessionTerminator;
use App\Infrastructure\Time\SystemClock;
use App\Models\User;
use App\View\Composers\NavigationComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Port (interface) layer Application => implementasi layer Infrastructure.
     *
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        UserAccountRepository::class => EloquentUserAccountRepository::class,
        PartnerRepository::class => EloquentPartnerRepository::class,
        ThemeRepository::class => EloquentThemeRepository::class,
        FiscalYearRepository::class => EloquentFiscalYearRepository::class,
        AcademyRepository::class => EloquentAcademyRepository::class,
        ExecutionRepository::class => EloquentExecutionRepository::class,
        EvidenceRepository::class => EloquentEvidenceRepository::class,
        StandardEvidenceRepository::class => EloquentStandardEvidenceRepository::class,
        ResultRepository::class => EloquentResultRepository::class,
        IndicatorRepository::class => EloquentIndicatorRepository::class,
        AuditTrail::class => EloquentAuditTrail::class,
        PasswordHasher::class => LaravelPasswordHasher::class,
        SessionTerminator::class => DatabaseSessionTerminator::class,
        Transaction::class => DatabaseTransaction::class,
        Clock::class => SystemClock::class,
    ];

    public function register(): void
    {
        $this->app->singleton(PasswordPolicy::class, fn (): PasswordPolicy => new PasswordPolicy(
            minLength: (int) config('simapel.password.min_length'),
            maxBytes: (int) config('simapel.password.max_length'),
        ));
    }

    public function boot(): void
    {
        // Di luar production: gagal cepat untuk lazy loading (N+1) dan atribut yang tidak terdaftar.
        Model::shouldBeStrict(! $this->app->isProduction());
        DB::prohibitDestructiveCommands($this->app->isProduction());
        URL::forceHttps($this->app->isProduction());

        Password::defaults(function (): Password {
            $policy = $this->app->make(PasswordPolicy::class);

            return Password::min($policy->minLength)
                ->max($policy->maxBytes)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols();
        });

        RateLimiter::for('login', fn (Request $request): Limit => Limit::perMinute(20)->by((string) $request->ip()));

        $trustedProxies = config('simapel.trusted_proxies');

        if (is_string($trustedProxies) && trim($trustedProxies) !== '') {
            TrustProxies::at(array_map(trim(...), explode(',', $trustedProxies)));
        }

        // Seluruh pengelolaan data selama demo (B16): hanya Super Admin aktif.
        Gate::define('manage-organization', fn (User $user): bool => $user->isActive() && $user->role->isSuperAdmin());

        View::composer('layouts.app', NavigationComposer::class);
    }
}
