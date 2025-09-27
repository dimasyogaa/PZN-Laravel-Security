<?php

namespace Database\Seeders;

use App\Models\_11_Gate\Contact;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where("email", "yoga@localhost")->firstOrFail();

        $contact = new Contact();
        $contact->name = "Test Contact";
        $contact->email = "test@localhost";
        $contact->user_id = $user->id;
        $contact->save();
    }
}
