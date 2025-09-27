<?php

namespace Tests\Feature\_12_GateFacade;

use App\Models\_11_Gate\Contact;
use App\Models\User;
use Database\Seeders\ContactSeeder;
use Database\Seeders\UserTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class GateFacadeTest extends TestCase
{
    public function testGateMethod()
    {
        $this->seed([UserTokenSeeder::class, ContactSeeder::class]);

        $user = User::where("email", "yoga@localhost")->firstOrFail();
        Auth::login($user);

        $contact = Contact::where("email", "test@localhost")->firstOrFail();

        self::assertTrue(Gate::allows("get-contact", $contact));
        self::assertTrue(Gate::allows("update-contact", $contact));
        self::assertTrue(Gate::allows("delete-contact", $contact));

        self::assertTrue(Gate::any(["get-contact", "update-contact", "delete-contact"], $contact));
        self::assertFalse(Gate::none(["get-contact", "update-contact", "delete-contact"], $contact));

    }

    public function testGateNonLogin()
    {
        $this->seed([UserTokenSeeder::class, ContactSeeder::class]);

        $user = User::where("email", "yoga@localhost")->firstOrFail();
        $gate = Gate::forUser($user);

        $contact = Contact::where("email", "test@localhost")->firstOrFail();

        self::assertTrue($gate->allows("get-contact", $contact));
        self::assertTrue($gate->allows("update-contact", $contact));
        self::assertTrue($gate->allows("delete-contact", $contact));

    }

}
