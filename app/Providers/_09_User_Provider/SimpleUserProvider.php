<?php

namespace App\Providers\_09_User_Provider;

use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;

class SimpleUserProvider implements UserProvider
{

    private GenericUser $user;

    public function __construct()
    {
        $this->user = new GenericUser([
            'id' => "Dimas",
            'name' => "Dimas",
            'token' => "secret",
        ]);
    }

    public function retrieveByCredentials(array $credentials)
    {
        if ($credentials["token"] === $this->user->__get("token")) {
            return $this->user;
        }
        return null;
    }

    public function retrieveById($identifier)
    {
        return null;
    }

    public function retrieveByToken($identifier, $token)
    {
        return null;
    }

    public function updateRememberToken(Authenticatable $user, $token)
    {
        // tidak perlu isi
    }

    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        return false;
    }

}
