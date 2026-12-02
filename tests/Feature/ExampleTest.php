<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_admin_module_pages_require_login(): void
    {
        $pages = [
            '/inventaris',
            '/kategori',
            '/stok',
            '/peminjaman',
            '/pengembalian',
            '/maintenance',
            '/laporan',
            '/pengaturan',
        ];

        foreach ($pages as $path) {
            $this->get($path)
                ->assertRedirect(route('login'));
        }
    }
}
