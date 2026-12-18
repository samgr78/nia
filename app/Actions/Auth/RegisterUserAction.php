<?php

namespace App\Actions\Auth;

use App\DataTransferObjects\Auth\RegisterData;
use App\Models\User;

class RegisterUserAction
{
    public function execute(RegisterData $data): User
    {
        return User::create([
            'name' => $data->name,
            'email' => $data->email,
            'password' => $data->password,
        ]);
    }
}
