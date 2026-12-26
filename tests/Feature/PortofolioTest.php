<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortofolioTest extends TestCase
{
    public function test_halaman_portofolio_berhasil_dimuat(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Roja');
        $response->assertSee('Ijlal');
        $response->assertSee('Universitas Bina Bangsa Getsempena');
        $response->assertSee('SMK Negeri 1 Aceh Barat Daya');
        $response->assertSee('SMP Negeri 2 Lama Inong');
        $response->assertSee('SD Negeri 1 Meulaboh');
        $response->assertSee('Hiking');
        $response->assertSee('Lari Casual');
        $response->assertSee('Badminton');
        $response->assertSee('ijlaloja0@gmail.com');
        $response->assertSee('assets/css/style.css');
        $response->assertSee('assets/js/main.js');
    }

    public function test_route_portofolio_mengarah_ke_halaman_utama(): void
    {
        $response = $this->get('/portofolio');

        $response->assertRedirect('/');
    }
}
