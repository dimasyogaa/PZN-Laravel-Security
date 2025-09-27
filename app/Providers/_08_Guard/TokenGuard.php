<?php

namespace App\Providers\_08_Guard;

use Illuminate\Auth\GuardHelpers;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\Request;


// Membuat class TokenGuard yang mengimplementasikan interface Guard dari Laravel
class TokenGuard implements Guard
{
    // Trait dari Laravel yang menyediakan helper untuk guard, termasuk properti $user
    use GuardHelpers;

    // Properti untuk menyimpan instance dari Request
    private Request $request;

    // Konstruktor dipanggil saat class ini dibuat
    // - $provider: untuk mengambil user dari database
    // - $request: objek request HTTP yang dikirim client
    public function __construct(UserProvider $provider, Request $request)
    {
        $this->provider = $provider; // Simpan provider ke properti
        $this->request = $request;   // Simpan request ke properti
    }

    // Method untuk mengubah request jika dibutuhkan
    public function setRequest(Request $request)
    {
        $this->request = $request; // Ganti request yang tersimpan
    }

    // Method utama untuk mendapatkan user yang sedang login
    public function user()
    {
        // Jika user sudah pernah diambil sebelumnya, langsung kembalikan
        if ($this->user !== null) {
            return $this->user;
        }

        // Ambil token dari header request dengan nama "API-Key"
        $token = $this->request->header('API-Key');

        // Jika token ada, coba ambil user berdasarkan token tersebut
        if ($token) {
            // retrieveByCredentials akan mencari user di database berdasarkan kolom token
            $this->user = $this->provider->retrieveByCredentials(["token" => $token]);
        }

        // Kembalikan user yang ditemukan (atau null jika tidak ada)
        return $this->user;
    }

    // Method untuk validasi kredensial (opsional, tergantung kebutuhan)
    public function validate(array $credentials = [])
    {
        // Panggil fungsi validateCredentials dari provider untuk memeriksa kecocokan user dan kredensial
        return $this->provider->validateCredentials($this->user, $credentials);
    }

}
