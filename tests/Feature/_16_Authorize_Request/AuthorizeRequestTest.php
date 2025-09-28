<?php

namespace Tests\Feature\_16_Authorize_Request;

use App\Models\_14_Policies\Todo;
use App\Models\User;
use Database\Seeders\TodoSeeder;
use Database\Seeders\UserTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AuthorizeRequestTest extends TestCase
{
    public function testTodo()
    {
        $this->seed([UserTokenSeeder::class, TodoSeeder::class]);

        $this->post("/api/todo")
            ->assertStatus(403);

        $user = User::where("email", "yoga@localhost")->firstOrFail();
        $this->actingAs($user)
            ->post("/api/todo")
            ->assertStatus(200);
    }




}
