<?php

namespace App\Http\Controllers;

use App\Models\Customization; 
use App\Models\Business;      

use Illuminate\Http\Request;

class CustomizationController extends Controller
{
    public function index()
    {
        $customizations = Customization::included()->filter()->sort()->getOrPaginate();
        return response()->json($customizations);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'slogan' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'color' => 'nullable|string',
            'business_id' => 'required|exists:businesses,id'
        ]);

        $customization = Customization::create($request->all());
        $customization->load('business');

        return response()->json($customization, 201);
    }

    public function show($id)
    {
        $customization = Customization::with('business')->findOrFail($id);
        return response()->json($customization);
    }

    public function update(Request $request, Customization $customization)
    {
        $request->validate([
            'nombre' => 'required|string',
            'slogan' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'color' => 'nullable|string',
            'business_id' => 'required|exists:businesses,id'
        ]);

        $customization->update($request->all());
        $customization->load('business');

        return response()->json($customization);
    }

    public function destroy(Customization $customization)
    {
        $customization->delete();
        return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
    }
}
