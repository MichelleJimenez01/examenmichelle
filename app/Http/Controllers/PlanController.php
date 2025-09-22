<?php

namespace App\Http\Controllers;

use App\Models\Plan;     
use App\Models\Status;   
use App\Models\Business; 

use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::included()->filter()->sort()->getOrPaginate();
        return response()->json($plans);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'caracteristicas' => 'nullable|string',
            'descuentos' => 'nullable|integer',
            'status_id' => 'required|exists:statuses,id'
        ]);

        $plan = Plan::create($request->all());
        $plan->load('status','businesses');

        return response()->json($plan, 201);
    }

    public function show($id)
    {
        $plan = Plan::with('status','businesses')->findOrFail($id);
        return response()->json($plan);
    }

    public function update(Request $request, Plan $plan)
    {
        $request->validate([
            'nombre' => 'required|string',
            'caracteristicas' => 'nullable|string',
            'descuentos' => 'nullable|integer',
            'status_id' => 'required|exists:statuses,id'
        ]);

        $plan->update($request->all());
        $plan->load('status','businesses');

        return response()->json($plan);
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
    }
}
