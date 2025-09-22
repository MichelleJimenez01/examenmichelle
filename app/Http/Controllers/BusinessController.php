<?php

namespace App\Http\Controllers;

use App\Models\Business;   
use App\Models\Status;     
use App\Models\Plan;       
use App\Models\Category;   
use App\Models\Customization; 
use App\Models\User;       
use App\Models\Service;    
use App\Models\Agenda;     
use App\Models\Appointment; 

use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function index()
    {
        $businesses = Business::included()->filter()->sort()->getOrPaginate();
        return response()->json($businesses);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string',
            'status_id' => 'required|exists:statuses,id',
            'plan_id' => 'required|exists:plans,id',
            'category_id' => 'required|exists:categories,id'
        ]);

        $business = Business::create($request->all());
        $business->load('status','plan','category','customizations','users','services','agendas','appointments');

        return response()->json($business, 201);
    }

    public function show($id)
    {
        $business = Business::with('status','plan','category','customizations','users','services','agendas','appointments')->findOrFail($id);
        return response()->json($business);
    }

    public function update(Request $request, Business $business)
    {
        $request->validate([
            'nombre' => 'required|string',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string',
            'status_id' => 'required|exists:statuses,id',
            'plan_id' => 'required|exists:plans,id',
            'category_id' => 'required|exists:categories,id'
        ]);

        $business->update($request->all());
        $business->load('status','plan','category','customizations','users','services','agendas','appointments');

        return response()->json($business);
    }

    public function destroy(Business $business)
    {
        $business->delete();
        return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
    }
}
