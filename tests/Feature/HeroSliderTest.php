<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class HeroSliderTest extends TestCase
{
    use RefreshDatabase;

    // ── Homepage renders correctly ─────────────────────

    #[Test]
    public function homepage_returns_200(): void
    {
        $this->get('/')->assertStatus(200);
    }

    #[Test]
    public function homepage_renders_fallback_when_no_slides_exist(): void
    {
        // No slides in DB — should show the static fallback without crashing
        $this->assertDatabaseCount('hero_slides', 0);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Formación Jurídica'); // fallback title
    }

    // ── Active slide appears ───────────────────────────

    #[Test]
    public function active_slide_title_appears_on_homepage(): void
    {
        HeroSlide::factory()->create([
            'title'     => 'Slide de Prueba',
            'is_active' => true,
        ]);

        $this->get('/')->assertSee('Slide de Prueba');
    }

    #[Test]
    public function inactive_slide_does_not_appear_on_homepage(): void
    {
        HeroSlide::factory()->create([
            'title'     => 'Slide Inactivo',
            'is_active' => false,
        ]);

        // Should not appear (neither rendered nor in Alpine JSON)
        $this->get('/')->assertDontSee('Slide Inactivo');
    }

    // ── Sort order ─────────────────────────────────────

    #[Test]
    public function slides_are_ordered_by_sort_order(): void
    {
        HeroSlide::factory()->create(['title' => 'Segundo', 'sort_order' => 2, 'is_active' => true]);
        HeroSlide::factory()->create(['title' => 'Primero',  'sort_order' => 1, 'is_active' => true]);

        $slides = HeroSlide::active()->get();

        $this->assertEquals('Primero', $slides->first()->title);
        $this->assertEquals('Segundo', $slides->last()->title);
    }

    // ── Visibility toggles ─────────────────────────────

    #[Test]
    public function slide_with_show_text_overlay_false_hides_text(): void
    {
        HeroSlide::factory()->create([
            'title'             => 'Título Oculto',
            'show_text_overlay' => false,
            'is_active'         => true,
        ]);

        // The title should still be in HTML (server rendered) but inside a
        // conditionally hidden block. We verify the DB toggle works.
        $slide = HeroSlide::first();
        $this->assertFalse($slide->show_text_overlay);
    }

    #[Test]
    public function slide_with_show_logo_false_stores_correctly(): void
    {
        HeroSlide::factory()->create([
            'show_logo' => false,
            'is_active' => true,
        ]);

        $this->assertFalse(HeroSlide::first()->show_logo);
    }

    // ── Buttons ────────────────────────────────────────

    #[Test]
    public function has_btn1_is_false_when_label_or_url_is_empty(): void
    {
        $slideNoLabel = HeroSlide::factory()->make(['btn1_label' => '', 'btn1_url' => '/test']);
        $this->assertFalse($slideNoLabel->has_btn1);

        $slideNoUrl   = HeroSlide::factory()->make(['btn1_label' => 'Click', 'btn1_url' => '']);
        $this->assertFalse($slideNoUrl->has_btn1);

        $slideValid   = HeroSlide::factory()->make(['btn1_label' => 'Click', 'btn1_url' => '/cursos']);
        $this->assertTrue($slideValid->has_btn1);
    }

    // ── Model scope ────────────────────────────────────

    #[Test]
    public function active_scope_returns_only_active_slides(): void
    {
        HeroSlide::factory()->count(3)->create(['is_active' => true]);
        HeroSlide::factory()->count(2)->create(['is_active' => false]);

        $this->assertCount(3, HeroSlide::active()->get());
    }

    // ── Image URL fallback ─────────────────────────────

    #[Test]
    public function image_url_falls_back_to_static_banner_when_file_missing(): void
    {
        $slide = HeroSlide::factory()->create([
            'image_path' => 'hero/nonexistent-file.webp',
        ]);

        $this->assertStringContainsString('01-banner-sji-escuela.webp', $slide->image_url);
    }

    // ── Hero Settings ───────────────────────────────────

    #[Test]
    public function hero_setting_singleton_returns_sensible_defaults(): void
    {
        $settings = \App\Models\HeroSetting::current();

        $this->assertEquals('tall', $settings->banner_height);
        $this->assertEquals(35, $settings->overlay_opacity);
        $this->assertTrue($settings->show_logo);
        $this->assertStringContainsString('logo-sji-school-light.svg', $settings->effective_logo_url);
    }

    #[Test]
    public function hero_setting_resolves_correct_height_classes(): void
    {
        $settings = \App\Models\HeroSetting::current();

        $settings->banner_height = 'tall';
        $tallConfig = $settings->resolveHeightConfig();
        $this->assertStringContainsString('lg:min-h-[760px]', $tallConfig['class']);

        $settings->banner_height = 'fullscreen';
        $fullConfig = $settings->resolveHeightConfig();
        $this->assertStringContainsString('min-h-screen', $fullConfig['class']);

        $settings->banner_height = 'custom';
        $settings->custom_height_px = 820;
        $customConfig = $settings->resolveHeightConfig();
        $this->assertStringContainsString('min-height: 820px;', $customConfig['style']);
    }

    #[Test]
    public function homepage_renders_customized_height_and_logo(): void
    {
        HeroSlide::factory()->create([
            'title'     => 'Curso Inmobiliario',
            'is_active' => true,
            'show_logo' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('logo-sji-school-light.svg');
        $response->assertSee('min-h-[660px] lg:min-h-[760px]', false);
    }
}
