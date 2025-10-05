<?php

namespace App\Services\V1;

use App\Http\Requests\V1\Auth\RegisterRequest;
use App\Models\User;

class UserService
{
    public function register(array $data): User
    {
        return User::create($data);
    }
}
