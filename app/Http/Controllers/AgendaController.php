<?php

namespace App\Http\Controllers;

use App\Models\Agenda;   
use App\Models\Business; 
use App\Models\User;    

use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::included()->filter()->sort()->getOrPaginate();
        return response()->json($agendas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'horarios' => 'nullable|string',
            'activo' => 'boolean',
            'business_id' => 'required|exists:businesses,id',
            'user_id' => 'required|exists:users,id'
        ]);

        $agenda = Agenda::create($request->all());
        $agenda->load('business','user');

        return response()->json($agenda, 201);
    }

    public function show($id)
    {
        $agenda = Agenda::with('business','user')->findOrFail($id);
        return response()->json($agenda);
    }

    public function update(Request $request, Agenda $agenda)
    {
        $request->validate([
            'nombre' => 'required|string',
            'horarios' => 'nullable|string',
            'activo' => 'boolean',
            'business_id' => 'required|exists:businesses,id',
            'user_id' => 'required|exists:users,id'
        ]);

        $agenda->update($request->all());
        $agenda->load('business','user');

        return response()->json($agenda);
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->delete();
        return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
    }
}
