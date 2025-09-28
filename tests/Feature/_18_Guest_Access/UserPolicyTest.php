<?php

namespace Tests\Feature\_18_Guest_Access;

use App\Models\User;
use Database\Seeders\UserTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class UserPolicyTest extends TestCase
{
    public function testGuest()
    {
        self::assertTrue(Gate::allows("create", User::class));
    }

    public function testUser()
    {
        $this->seed([UserTokenSeeder::class]);

        $user = User::where("email", "yoga@localhost")->firstOrFail();
        Auth::login($user);

        self::assertFalse(Gate::allows("create", User::class));
    }


}
