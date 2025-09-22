<?php

namespace App\Http\Controllers;

use App\Models\Service;   
use App\Models\Status;    
use App\Models\Business;  
use App\Models\Category;  
use App\Models\Appointment; 

use Illuminate\Http\Request;

class ServiceController extends Controller
{
     public function index()
    {
        $services = Service::included()->filter()->sort()->getOrPaginate();
        return response()->json($services);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'abreviatura' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'tiempo_estimado' => 'nullable|integer',
            'precio' => 'nullable|integer',
            'requiere_cita' => 'boolean',
            'status_id' => 'required|exists:statuses,id',
            'business_id' => 'required|exists:businesses,id',
            'category_id' => 'required|exists:categories,id'
        ]);

        $service = Service::create($request->all());
        $service->load('status','business','category','appointments');

        return response()->json($service, 201);
    }

    public function show($id)
    {
        $service = Service::with('status','business','category','appointments')->findOrFail($id);
        return response()->json($service);
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'nombre' => 'required|string',
            'abreviatura' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'tiempo_estimado' => 'nullable|integer',
            'precio' => 'nullable|integer',
            'requiere_cita' => 'boolean',
            'status_id' => 'required|exists:statuses,id',
            'business_id' => 'required|exists:businesses,id',
            'category_id' => 'required|exists:categories,id'
        ]);

        $service->update($request->all());
        $service->load('status','business','category','appointments');

        return response()->json($service);
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
    }
}
