<?php

namespace Tests\Feature\_11_Gate;

use App\Models\_11_Gate\Contact;
use App\Models\User;
use Database\Seeders\ContactSeeder;
use Database\Seeders\UserTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class GateTest extends TestCase
{
    public function testGate()
    {
        $this->seed([UserTokenSeeder::class, ContactSeeder::class]);

        $user = User::where("email", "yoga@localhost")->firstOrFail();
        Auth::login($user);

        $contact = Contact::where("email", "test@localhost")->firstOrFail();

        self::assertTrue(Gate::allows("get-contact", $contact));
        self::assertTrue(Gate::allows("update-contact", $contact));
        self::assertTrue(Gate::allows("delete-contact", $contact));

    }

}
