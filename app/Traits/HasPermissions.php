<?php

namespace App\Traits;

trait HasPermissions
{
    public function hasPermission($permissionName)
    {
        // Super Admin bypass
        if ($this->roles()->where('name', 'super-admin')->exists()) {
            return true;
        }

        // 1. Direct permission
        $permission = $this->permissions()
            ->where('name', $permissionName)
            ->first();

        if ($permission) {
            return $permission->pivot->type === 'allow';
        }

        // 2. Role permission
        foreach ($this->roles as $role) {
            if ($role->permissions->contains('name', $permissionName)) {
                return true;
            }
        }

        return false;
    }

    public function checkPermission($permissionName)
    {
        // Super Admin bypass (optional but recommended)
        if ($this->roles()->where('name', 'super-admin')->exists()) {
            return true;
        }

        if (!$this->hasPermission($permissionName)) {
            abort(403, 'You do not have permission: ' . $permissionName);
        }

        return true;
    }
}