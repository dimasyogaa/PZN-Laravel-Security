<?php

namespace Tests\Feature\_14_Policies;

use App\Models\_14_Policies\Todo;
use App\Models\User;
use Database\Seeders\TodoSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\UserTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class PoliciesTest extends TestCase
{
    public function testPolicy()
    {
        $this->seed([UserTokenSeeder::class, TodoSeeder::class]);

        $user = User::where("email", "yoga@localhost")->firstOrFail();
        Auth::login($user);

        $todo = Todo::first();

        self::assertTrue(Gate::allows("view", $todo));
        self::assertTrue(Gate::allows("update", $todo));
        self::assertTrue(Gate::allows("delete", $todo));
        self::assertTrue(Gate::allows("create", Todo::class));
    }
}
