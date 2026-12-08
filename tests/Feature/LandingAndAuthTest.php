<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingAndAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_landing_page_renders_real_catalog_and_rbac_matrix(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('RahmatKomputer')
            ->assertSee('AMD Ryzen 7 7800X3D')
            ->assertSee('CPU-AMD-7800X3D')
            ->assertSee('Matriks izin empat peran berbasis Spatie RBAC');
    }

    public function test_all_four_demo_accounts_can_sign_in_and_open_dashboard(): void
    {
        $emails = [
            'admin@tokokomputer.test',
            'kasir@tokokomputer.test',
            'gudang@tokokomputer.test',
            'owner@tokokomputer.test',
        ];

        foreach ($emails as $email) {
            $response = $this->post('/login', [
                'email' => $email,
                'password' => 'password123',
            ]);

            $response->assertRedirect('/dashboard');
            $this->assertAuthenticated();
            $this->get('/dashboard')->assertOk()->assertSee('Dashboard RahmatKomputer');
            $this->post('/logout');
            $this->assertGuest();
        }
    }
}
