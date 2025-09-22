<?php

namespace App\Http\Controllers;

use App\Models\Category; 
use App\Models\Status;   
use App\Models\Business; 
use App\Models\User;     
use App\Models\Service;  

use Illuminate\Http\Request;

class CategoryController extends Controller
{
     public function index()
    {
        $categories = Category::included()->filter()->sort()->getOrPaginate();
        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'abreviatura' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'grupo' => 'nullable|string',
            'status_id' => 'required|exists:statuses,id'
        ]);

        $category = Category::create($request->all());
        $category->load('status','businesses','users','services');

        return response()->json($category, 201);
    }

    public function show($id)
    {
        $category = Category::with('status','businesses','users','services')->findOrFail($id);
        return response()->json($category);
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'nombre' => 'required|string',
            'abreviatura' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'grupo' => 'nullable|string',
            'status_id' => 'required|exists:statuses,id'
        ]);

        $category->update($request->all());
        $category->load('status','businesses','users','services');

        return response()->json($category);
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
    }
}
