<?php


namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Requests\AssignRoleRequest;
use App\Http\Requests\AssignPermissionRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private UserService $service) {}

    // 📌 GET ALL USERS
    public function index()
    {
        $users = $this->service->getAllUsers();

        return UserResource::collection($users);
    }

    // 📌 STORE USER
    public function store(UserRequest $request)
    {
        $user = $this->service->createUser($request->validated());

        return new UserResource($user);
    }

    // 📌 SHOW USER
    public function show(User $user)
    {
        return new UserResource($user);
    }

    // 📌 UPDATE USER
    public function update(UserRequest $request, User $user)
    {
        $user = $this->service->updateUser($user, $request->validated());

        return new UserResource($user);
    }

    // 📌 DELETE USER
    public function destroy(User $user)
    {
        $this->service->deleteUser($user);

        return response()->json(['message' => 'User deleted']);
    }

    // 🔥 ASSIGN ROLE
    public function assignRole(AssignRoleRequest $request, User $user)
    {
        $this->service->assignRole($user, $request->validated());

        return response()->json(['message' => 'Role assigned']);
    }
    
    public function removeRole(AssignRoleRequest $request, User $user)
    {
        $this->service->removeRole($user, $request->validated());

        return response()->json(['message' => 'Role removed']);
    }
    
    public function assignPermission(AssignPermissionRequest $request, User $user)
    {
        $this->service->assignPermission($user, $request->validated());

        return response()->json(['message' => 'Permission assigned']);
    }
}