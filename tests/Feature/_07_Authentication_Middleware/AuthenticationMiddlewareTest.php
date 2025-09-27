<?php

namespace Tests\Feature\_07_Authentication_Middleware;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthenticationMiddlewareTest extends TestCase
{

    public function testCurrent()
    {
        $this->seed([UserSeeder::class]);

        $this->get("/users/current")
            ->assertStatus(302)
            ->assertRedirect("/login");

        $user = User::where("email", "yoga@localhost")->firstOrFail();
        $this->actingAs($user)
            ->get("/users/current")
            ->assertSeeText("Hello Yoga Dimas");
    }

}
