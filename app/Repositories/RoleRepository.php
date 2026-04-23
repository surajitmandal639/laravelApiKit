<?php

namespace App\Repositories;

class RoleRepository
{
    public function assignPermission($role, $data)
    {
        return $role->permissions()->syncWithoutDetaching([
            $data['permission_id'] => ['type' => $data['type']]
        ]);
    }
}