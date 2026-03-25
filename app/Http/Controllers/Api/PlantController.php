<?php

namespace App\Http\Controllers\Api;

use App\Models\Plant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PlantController extends Controller
{
    // GET ALL PLANTS
    public function index()
    {
        return Plant::with('category', 'location')->get();
    }

    // GET SINGLE PLANT
    public function show($id)
    {
        return Plant::with('category', 'location')
            ->findOrFail($id);
    }

    // CREATE PLANT (ADMIN)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
        ]);

        $plant = Plant::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'location_id' => $request->location_id,
        ]);

        return response()->json([
            'message' => 'Plant created successfully',
            'plant' => $plant
        ], 201);
    }

    // UPDATE PLANT (ADMIN)
    public function update(Request $request, $id)
    {
        $plant = Plant::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
        ]);

        $plant->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'location_id' => $request->location_id,
        ]);

        return response()->json([
            'message' => 'Plant updated successfully',
            'plant' => $plant
        ]);
    }

    // DELETE PLANT (ADMIN)
    public function destroy($id)
    {
        $plant = Plant::findOrFail($id);
        $plant->delete();

        return response()->json([
            'message' => 'Plant deleted successfully'
        ]);
    }
}