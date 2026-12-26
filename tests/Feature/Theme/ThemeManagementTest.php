<?php

namespace Tests\Feature\Theme;

use App\Domain\Audit\AuditEventType;
use App\Domain\Theme\InvalidTheme;
use App\Domain\Theme\Theme;
use App\Infrastructure\Persistence\EloquentThemeRepository;
use App\Models\ThemeRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\Themes;
use Tests\TestCase;

final class ThemeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_adds_renames_and_deactivates_a_theme(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create())->from('/themes');
        $this->get('/themes')->assertOk()->assertSee('Belum ada tema.');

        $this->post('/themes', ['theme_name' => 'Video Editor'])->assertRedirect('/themes');
        $theme = ThemeRecord::query()->sole();
        $this->get("/themes?ubah={$theme->id}")->assertSee('Ubah tema')->assertSee('value="Video Editor"', false);
        $this->put("/themes/{$theme->id}", ['theme_name' => 'Video Editing'])->assertSessionHasNoErrors();
        $this->getJson('/themes/options')->assertExactJson([['id' => $theme->id, 'name' => 'Video Editing']]);

        $this->post("/themes/{$theme->id}/deactivate")->assertRedirect('/themes');
        $this->getJson('/themes/options')->assertExactJson([]);
        $this->get('/themes')->assertSee('Nonaktif');
        $this->post("/themes/{$theme->id}/activate");
        $this->assertTrue($theme->refresh()->is_active);

        $this->assertDatabaseHas('audit_logs', ['event_type' => AuditEventType::ThemeCreated->value, 'subject_id' => $theme->id]);
        $this->assertDatabaseCount('audit_logs', 4);
    }

    public function test_similar_names_are_rejected_and_search_narrows_the_list(): void
    {
        Themes::id('Video Editor');
        Themes::id('Junior Web Developer');
        $this->actingAs(User::factory()->superAdmin()->create())->from('/themes');

        $this->post('/themes', ['theme_name' => 'VIDEO  editor'])->assertSessionHasErrors('theme_name');
        $this->post('/themes', ['theme_name' => ''])->assertSessionHasErrors('theme_name');
        $this->get('/themes?q=video')->assertSee('Video Editor')->assertDontSee('Junior Web Developer');
        $this->get('/themes?q=100%25')->assertSee('Tidak ada tema yang cocok');
        $this->assertSame(2, ThemeRecord::query()->count());
    }

    public function test_employee_cannot_open_or_change_themes(): void
    {
        $id = Themes::id('VD');
        $this->actingAs(User::factory()->create());

        $this->get('/dashboard')->assertDontSee('Tema pelatihan');
        $this->get('/themes')->assertForbidden();
        $this->getJson('/themes/options')->assertForbidden();
        $this->post('/themes', ['theme_name' => 'Baru'])->assertForbidden();
        $this->put("/themes/{$id}", ['theme_name' => 'Baru'])->assertForbidden();
        $this->post("/themes/{$id}/deactivate")->assertForbidden();
    }

    public function test_repository_maps_a_name_race_to_a_business_error(): void
    {
        Themes::id('VD');

        $this->expectException(InvalidTheme::class);
        app(EloquentThemeRepository::class)->insert(new Theme(null, 'vd'), User::factory()->create()->id);
    }
}
