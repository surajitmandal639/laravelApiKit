<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\RoleService;
use App\Http\Requests\AssignPermissionRequest;
use App\Models\Role;

class RoleController extends Controller
{
    protected $service;

    public function __construct(RoleService $service)
    {
        $this->service = $service;
    }

    public function assignPermission(AssignPermissionRequest $request, Role $role)
    {
        $this->service->assignPermission($role, $request->validated());

        return response()->json(['message' => 'Permission assigned to role']);
    }
}