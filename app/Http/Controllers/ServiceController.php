<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index(){ return response()->json(Service::all()); }

    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);
        $service = Service::create(['name'=>$request->name]);
        return response()->json($service);
    }

    public function destroy($id)
    {
        $s = Service::find($id);
        if(!$s) return response()->json(['error'=>'Service not found'],404);
        $s->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
