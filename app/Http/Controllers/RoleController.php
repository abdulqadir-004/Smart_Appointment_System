<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        return Role::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles'
        ]);

        $role = Role::create(['name' => $request->name]);

        return response()->json([
            "message" => "Role created",
            "role" => $role
        ]);
    }

    public function destroy($id)
    {
        Role::destroy($id);
        return response()->json(["message" => "Role deleted"]);
    }
}
