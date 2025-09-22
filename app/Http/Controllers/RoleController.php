<?php

namespace App\Http\Controllers;

use App\Models\Role;   
use App\Models\Status;
use App\Models\User;   

use Illuminate\Http\Request;

class RoleController extends Controller
{
     public function index()
    {
        $roles = Role::included()->filter()->sort()->getOrPaginate();
        return response()->json($roles);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'status_id' => 'required|exists:statuses,id'
        ]);

        $role = Role::create($request->all());
        $role->load('status','users');

        return response()->json($role, 201);
    }

    public function show($id)
    {
        $role = Role::with('status','users')->findOrFail($id);
        return response()->json($role);
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'status_id' => 'required|exists:statuses,id'
        ]);

        $role->update($request->all());
        $role->load('status','users');

        return response()->json($role);
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
    }
}
