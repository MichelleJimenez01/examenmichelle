<?php

namespace App\Http\Controllers;

use App\Models\Status;   
use App\Models\Category; 
use App\Models\Plan;     
use App\Models\Role;     
use App\Models\Business; 
use App\Models\User;     
use App\Models\Service;  
use App\Models\Appointment; 


use Illuminate\Http\Request;

class StatusController extends Controller
{
       public function index()
    {
        $statuses = Status::query()
            ->included()
            ->filter()
            ->sort()
            ->getOrPaginate();

        return response()->json($statuses);
    }

    public function show($id)
    {
        $status = Status::find($id);
        if (!$status) {
            return response()->json(['message' => 'Status no encontrado'], 404);
        }
        return response()->json($status);
    }
}
