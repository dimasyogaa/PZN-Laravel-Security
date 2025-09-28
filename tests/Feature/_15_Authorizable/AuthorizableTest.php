<?php

namespace Tests\Feature\_15_Authorizable;

use App\Models\_14_Policies\Todo;
use App\Models\User;
use Database\Seeders\TodoSeeder;
use Database\Seeders\UserTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthorizableTest extends TestCase
{
    public function testAuthorizable()
    {
        $this->seed([UserTokenSeeder::class, TodoSeeder::class]);

        $user = User::where("email", "yoga@localhost")->firstOrFail();

        $todo = Todo::first();

        self::assertTrue($user->can("view", $todo));
        self::assertTrue($user->can("update", $todo));
        self::assertTrue($user->can("delete", $todo));
        self::assertTrue($user->can("create", Todo::class));
    }
}
