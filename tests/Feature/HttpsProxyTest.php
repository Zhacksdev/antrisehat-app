<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HttpsProxyTest extends TestCase
{
    use RefreshDatabase;

    public function test_url_memakai_https_saat_di_belakang_proxy_https(): void
    {
        $this->seed();

        // Meniru Azure App Service: request sampai ke app lewat HTTP, dengan header dari front end.
        // Hanya skema yang dicek; host mengikuti APP_URL (lokal: localhost, CI: localhost:8000).
        $this->get('/', ['X-Forwarded-Proto' => 'https'])
            ->assertOk()
            ->assertSee('action="https://', false)
            ->assertDontSee('action="http://', false);
    }

    public function test_tanpa_proxy_tetap_http(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('action="http://', false)
            ->assertDontSee('action="https://', false);
    }

    public function test_host_palsu_dari_header_forwarded_diabaikan(): void
    {
        $this->seed();

        $this->get('/', ['X-Forwarded-Host' => 'situs-jahat.test'])
            ->assertOk()
            ->assertDontSee('situs-jahat.test');
    }
}
