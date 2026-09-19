<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;
    #[Test]
    public function privacy_page_returns_200(): void
    {
        $response = $this->get(route('legal.privacy'));

        $response->assertStatus(200);
    }

    #[Test]
    public function privacy_page_contains_habeas_data_content(): void
    {
        $response = $this->get(route('legal.privacy'));

        $response->assertStatus(200);
        $response->assertSee('1581');
        $response->assertSee('Soluciones Jur');
        $response->assertSee('Habeas Data', false);
    }

    #[Test]
    public function terms_page_returns_200(): void
    {
        $response = $this->get(route('legal.terms'));

        $response->assertStatus(200);
    }

    #[Test]
    public function terms_page_contains_required_content(): void
    {
        $response = $this->get(route('legal.terms'));

        $response->assertStatus(200);
        $response->assertSee('1480');           // Estatuto del Consumidor
        $response->assertSee('Bold');           // Payment gateway
        $response->assertSee('retracto', false);
    }

    #[Test]
    public function cookies_page_returns_200(): void
    {
        $response = $this->get(route('legal.cookies'));

        $response->assertStatus(200);
    }

    #[Test]
    public function cookies_page_contains_cookie_inventory(): void
    {
        $response = $this->get(route('legal.cookies'));

        $response->assertStatus(200);
        $response->assertSee('laravel_session', false);
        $response->assertSee('XSRF-TOKEN', false);
        $response->assertSee('sji_cookie_consent', false);
    }

    #[Test]
    public function footer_contains_legal_links(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('legal.privacy'));
        $response->assertSee(route('legal.terms'));
        $response->assertSee(route('legal.cookies'));
    }

    #[Test]
    public function footer_has_legal_column_heading(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Legal', false);
    }
}
