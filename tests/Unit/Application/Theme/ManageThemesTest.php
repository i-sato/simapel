<?php

namespace Tests\Unit\Application\Theme;

use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Application\Theme\ManageThemes;
use App\Domain\Audit\AuditEventType;
use App\Domain\Identity\Role;
use App\Domain\Theme\InvalidTheme;
use PHPUnit\Framework\TestCase;
use Tests\Support\Fakes\ImmediateTransaction;
use Tests\Support\Fakes\InMemoryAuditTrail;
use Tests\Support\Fakes\InMemoryThemeRepository;
use Tests\Support\Fakes\InMemoryUserAccountRepository;

final class ManageThemesTest extends TestCase
{
    private InMemoryThemeRepository $themes;

    private InMemoryAuditTrail $audit;

    private InMemoryUserAccountRepository $users;

    private ManageThemes $manage;

    private int $admin;

    protected function setUp(): void
    {
        $this->themes = new InMemoryThemeRepository;
        $this->audit = new InMemoryAuditTrail;
        $this->users = new InMemoryUserAccountRepository;
        $this->admin = $this->users->seed('999900000000000941', Role::SuperAdmin);
        $this->manage = new ManageThemes(new SuperAdminGuard($this->users), $this->themes, $this->audit, new ImmediateTransaction);
    }

    public function test_changes_are_recorded_and_repeated_values_are_ignored(): void
    {
        $id = $this->manage->add($this->admin, 'VD');
        $this->manage->rename($this->admin, $id, 'Visualisasi Data');
        $this->manage->rename($this->admin, $id, 'Visualisasi  Data');
        $this->manage->setActive($this->admin, $id, false);
        $this->manage->setActive($this->admin, $id, false);

        $this->assertSame('Visualisasi Data', $this->themes->themes[$id]->name);
        $this->assertFalse($this->themes->themes[$id]->isActive);
        $this->assertSame(
            [AuditEventType::ThemeCreated, AuditEventType::ThemeUpdated, AuditEventType::ThemeUpdated],
            array_column($this->audit->events, 'type'),
        );
    }

    public function test_similar_names_and_unknown_themes_are_rejected(): void
    {
        $this->manage->add($this->admin, 'Junior Web Developer');
        $other = $this->manage->add($this->admin, 'AICC');

        foreach ([
            fn () => $this->manage->add($this->admin, 'junior WEB developer'),
            fn () => $this->manage->rename($this->admin, $other, 'Junior  Web Developer'),
            fn () => $this->manage->setActive($this->admin, 99, false),
        ] as $attempt) {
            try {
                $attempt();
                $this->fail('Seharusnya ditolak.');
            } catch (InvalidTheme $invalid) {
                $this->assertSame('theme_name', $invalid->field());
            }
        }

        $this->manage->rename($this->admin, $other, 'aicc');
        $this->assertSame('aicc', $this->themes->themes[$other]->name);
        $this->assertCount(2, $this->themes->themes);
    }

    public function test_only_a_super_admin_manages_themes(): void
    {
        $this->expectException(AccessDenied::class);
        $this->manage->add($this->users->seed('999900000000000942', Role::Pegawai), 'VD');
    }
}
