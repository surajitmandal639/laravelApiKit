<?php 

namespace App\Services;

use App\Repositories\RoleRepository;

class RoleService
{
    protected $repo;

    public function __construct(RoleRepository $repo)
    {
        $this->repo = $repo;
    }

    public function assignPermission($role, $data)
    {
        return $this->repo->assignPermission($role, $data['permission_id']);
    }
}