<?php

namespace App\Http\Controllers;

use App\Models\Appointment; 
use App\Models\Status;      
use App\Models\User;        
use App\Models\Business;    
use App\Models\Service;    

use Illuminate\Http\Request;

class AppointementController extends Controller
{
     public function index()
    {
        $appointments = Appointment::included()->filter()->sort()->getOrPaginate();
        return response()->json($appointments);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nota' => 'nullable|string',
            'tiempo_estimado' => 'nullable|integer',
            'descripcion_cancelacion' => 'nullable|string',
            'status_id' => 'required|exists:statuses,id',
            'user_id' => 'required|exists:users,id',
            'business_id' => 'required|exists:businesses,id',
            'service_id' => 'required|exists:services,id'
        ]);

        $appointment = Appointment::create($request->all());
        $appointment->load('status','user','business','service');

        return response()->json($appointment, 201);
    }

    public function show($id)
    {
        $appointment = Appointment::with('status','user','business','service')->findOrFail($id);
        return response()->json($appointment);
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'nota' => 'nullable|string',
            'tiempo_estimado' => 'nullable|integer',
            'descripcion_cancelacion' => 'nullable|string',
            'status_id' => 'required|exists:statuses,id',
            'user_id' => 'required|exists:users,id',
            'business_id' => 'required|exists:businesses,id',
            'service_id' => 'required|exists:services,id'
        ]);

        $appointment->update($request->all());
        $appointment->load('status','user','business','service');

        return response()->json($appointment);
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
    }
}
