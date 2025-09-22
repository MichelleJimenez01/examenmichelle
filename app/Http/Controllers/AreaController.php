<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $areas = Area::query()
            ->included()
            ->filter()
            ->sort()
            ->getOrPaginate();

        return response()->json($areas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $area = Area::create($request->all());
        return response()->json($area, 201);
    }

    public function show($id)
    {
        $area = Area::find($id);
        
        if (!$area) {
            return response()->json(['message' => 'Área no encontrada'], 404);
        }

        return response()->json($area);
    }

    public function update(Request $request, $id)
    {
        $area = Area::find($id);
        
        if (!$area) {
            return response()->json(['message' => 'Área no encontrada'], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255'
        ]);

        $area->update($request->all());
        return response()->json($area);
    }

    public function destroy($id)
    {
        $area = Area::find($id);
        
        if (!$area) {
            return response()->json(['message' => 'Área no encontrada'], 404);
        }

        $area->delete();
        return response()->json(['message' => 'Área eliminada correctamente']);
    }
}