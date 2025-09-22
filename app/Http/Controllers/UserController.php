<?php

namespace App\Http\Controllers;

use App\Models\User;     
use App\Models\Status;   
use App\Models\Role;     
use App\Models\Business; 
use App\Models\Category; 
use App\Models\Agenda;   
use App\Models\Appointment; 



use Illuminate\Http\Request;

class UserController extends Controller
{

public function index()
    {
        $users = User::included()->filter()->sort()->getOrPaginate();
        return response()->json($users);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|string',
            'status_id' => 'required|exists:statuses,id',
            'role_id' => 'required|exists:roles,id',
            'business_id' => 'required|exists:businesses,id',
            'category_id' => 'required|exists:categories,id'
        ]);

        $user = User::create($request->all());
        $user->load('status','role','business','category','agendas','appointments');

        return response()->json($user, 201);
    }

    public function show($id)
    {
        $user = User::with('status','role','business','category','agendas','appointments')->findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'status_id' => 'required|exists:statuses,id',
            'role_id' => 'required|exists:roles,id',
            'business_id' => 'required|exists:businesses,id',
            'category_id' => 'required|exists:categories,id'
        ]);

        $user->update($request->all());
        $user->load('status','role','business','category','agendas','appointments');

        return response()->json($user);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
    }
}
