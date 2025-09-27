<?php

namespace Tests\Feature\_04_User_Session;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserSessionTest extends TestCase
{

    public function testLogin()
    {
        $this->seed([UserSeeder::class]);

        $this->get("/users/login?email=yoga@localhost&password=rahasia")
            ->assertRedirect("/users/current");

        $this->get("/users/login?email=salah&password=rahasia")
            ->assertSeeText("Wrong credentials");
    }

    public function testCurrent()
    {
        $this->seed([UserSeeder::class]);

//        $this->get("/users/current")
//            ->assertSeeText("Hello Guest");

        $user = User::where("email", "yoga@localhost")->firstOrFail();
        $this->actingAs($user)
            ->get("/users/current")
            ->assertSeeText("Hello Yoga Dimas");
    }

}
