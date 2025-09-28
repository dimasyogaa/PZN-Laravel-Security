<?php

namespace Tests\Feature\_17_Blade_Template;

use App\Models\_14_Policies\Todo;
use App\Models\User;
use Database\Seeders\TodoSeeder;
use Database\Seeders\UserTokenSeeder;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class BladeTemplateTest extends TestCase
{
    public function testView()
    {
        $this->seed([UserTokenSeeder::class, TodoSeeder::class]);
        $user = User::where("email", "yoga@localhost")->firstOrFail();
        Auth::login($user);

        $todos = Todo::query()->get();

        $this->view("_17_Blade_Template.todos", [
            "todos" => $todos
        ])->assertSeeText("Edit")
            ->assertSeeText("Delete")
            ->assertDontSeeText("No Edit")
            ->assertDontSeeText("No Delete");
    }

    public function testViewGuest()
    {
        $this->seed([UserTokenSeeder::class, TodoSeeder::class]);

        $todos = Todo::query()->get();

        $this->view("_17_Blade_Template.todos", [
            "todos" => $todos
        ])->assertSeeText("No Edit")
            ->assertSeeText("No Delete");
    }
}
