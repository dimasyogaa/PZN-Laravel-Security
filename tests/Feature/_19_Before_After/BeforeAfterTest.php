<?php

namespace Tests\Feature\_19_Before_After;

use App\Models\_14_Policies\Todo;
use App\Models\User;
use Database\Seeders\TodoSeeder;
use Database\Seeders\UserTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BeforeAfterTest extends TestCase
{
    public function testBefore()
    {
        $this->seed([UserTokenSeeder::class, TodoSeeder::class]);
        $todo = Todo::first();

        $user = new User([
            "name" => "superadmin",
            "email" => "superadmin@localhost",
            "password" => Hash::make("rahasia")
        ]);
        $user->save();

        self::assertTrue($user->can("view", $todo));
        self::assertTrue($user->can("update", $todo));
        self::assertTrue($user->can("delete", $todo));
    }

}
