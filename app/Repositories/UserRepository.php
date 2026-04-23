<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function all()
    {
        return User::with('roles', 'permissions')->get();
    }

    public function create($data)
    {
        return User::create($data);
    }

    public function update($user, $data)
    {
        $user->update($data);
        return $user;
    }

    public function delete($user)
    {
        return $user->delete();
    }
    
    public function findByEmail($email)
    {
        return User::where('email', $email)->first();
    }
}