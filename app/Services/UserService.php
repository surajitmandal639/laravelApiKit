<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(private UserRepository $repo) {}

    public function getAllUsers()
    {
        return $this->repo->all();
    }

    public function createUser($data)
    {
        $data['password'] = Hash::make($data['password']);

        return $this->repo->create($data);
    }

    public function updateUser($user, $data)
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->repo->update($user, $data);
    }

    public function deleteUser($user)
    {
        return $this->repo->delete($user);
    }

    public function assignRole($user, $data)
    {
        return $user->roles()->syncWithoutDetaching([$data['role_id']]);
    }

    public function removeRole($user, $data)
    {
        return $user->roles()->detach($data['role_id']);
    }

    public function assignPermission($user, $data)
    {
        return $user->permissions()->syncWithoutDetaching([
            $data['permission_id'] => ['type' => $data['type']]
        ]);
    }
}