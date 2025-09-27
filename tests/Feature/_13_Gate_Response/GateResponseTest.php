<?php

namespace Tests\Feature\_13_Gate_Response;

use App\Models\User;
use Database\Seeders\ContactSeeder;
use Database\Seeders\UserTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class GateResponseTest extends TestCase
{
    public function testGateResponse()
    {
        $this->seed([UserTokenSeeder::class, ContactSeeder::class]);

        $user = User::where("email", "yoga@localhost")->firstOrFail();
        Auth::login($user);

        $response = Gate::inspect("create-contact");
        self::assertFalse($response->allowed());
        self::assertEquals("You are not admin", $response->message());

    }

}
