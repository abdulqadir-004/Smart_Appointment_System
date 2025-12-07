<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->get()->map(function($u){
            return [
                'id'=>$u->id,
                'name'=>$u->name,
                'email'=>$u->email,
                'role'=>$u->role->name
            ];
        });
        return response()->json($users);
    }

    public function show($id)
    {
        $u = User::with('role')->find($id);
        if(!$u) return response()->json(['error'=>'User not found'], 404);
        return response()->json([
            'id'=>$u->id,
            'name'=>$u->name,
            'email'=>$u->email,
            'role'=>$u->role->name
        ]);
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if(!$user) return response()->json(['error'=>'User not found'], 404);
        $user->delete();
        return response()->json(['message'=>'User deleted']);
    }
}
