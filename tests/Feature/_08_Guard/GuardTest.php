<?php

namespace Tests\Feature\_08_Guard;

use Database\Seeders\UserTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class GuardTest extends TestCase
{
    public function testTokenGuard()
    {
        //  Menjalankan seeder UserTokenSeeder agar database berisi data user dengan token
        // Ini penting supaya token yang kita uji nanti benar-benar ada di database
        $this->seed([UserTokenSeeder::class]);

        // Pengujian pertama: request ke endpoint TANPA header API-Key
        // - Kirim GET request ke /api/users/current
        // - Sertakan header Accept: application/json (untuk meminta respons JSON)
        $this->get("/api/users/current", [
            "Accept" => "application/json"
        ])
            // ✅ Pastikan respons statusnya 401 Unauthorized
            // karena kita tidak mengirimkan token sama sekali
            ->assertStatus(401);

        // Pengujian kedua: request ke endpoint DENGAN header API-Key
        // - Sekarang kita kirim token yang benar, yaitu "secret"
        $this->get("/api/users/current", [
            "Accept" => "application/json",
            "API-Key" => "secret"
        ])
            // Pastikan response body berisi teks "Hello Yoga Dimas"
            // Ini menandakan token valid dan user berhasil terautentikasi
            ->assertSeeText("Hello Yoga Dimas");

    }
}
