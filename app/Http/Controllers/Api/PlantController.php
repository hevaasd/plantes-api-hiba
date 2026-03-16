<?php

namespace App\Http\Controllers\Api;

use App\Models\Plant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PlantController extends Controller
{

    public function index()
    {
        return Plant::with('category')->get();
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required',
            'category_id' => 'required'
        ]);

        $plant = Plant::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id
        ]);

        return response()->json($plant,201);
    }

    public function show($id)
    {
        $plant = Plant::with('category')->findOrFail($id);

        return response()->json($plant);
    }

    public function update(Request $request,$id)
    {

        $plant = Plant::findOrFail($id);

        $plant->update([
            'name'=>$request->name,
            'description'=>$request->description,
            'price'=>$request->price,
            'category_id'=>$request->category_id
        ]);

        return response()->json($plant);
    }

    public function destroy($id)
    {

        $plant = Plant::findOrFail($id);

        $plant->delete();

        return response()->json([
            'message' => 'Plant deleted successfully'
        ]);
    }

}
