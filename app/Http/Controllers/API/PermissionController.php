<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    // 📌 LIST
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Permission::all()
        ]);
    }

    // 📌 CREATE
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:permissions,name',
            'slug' => 'nullable|string|unique:permissions,slug'
        ]);

        // 🔥 auto slug
        if (!isset($data['slug'])) {
            $data['slug'] = str_replace(' ', '-', strtolower($data['name']));
        }

        $permission = Permission::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Permission created',
            'data' => $permission
        ]);
    }

    // 📌 UPDATE
    public function update(Request $request, Permission $permission)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:permissions,name,' . $permission->id,
            'slug' => 'nullable|string|unique:permissions,slug,' . $permission->id
        ]);

        $permission->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Permission updated',
            'data' => $permission
        ]);
    }

    // 📌 DELETE
    public function destroy(Permission $permission)
    {
        $permission->delete();

        return response()->json([
            'status' => true,
            'message' => 'Permission deleted'
        ]);
    }
}