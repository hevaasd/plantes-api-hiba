<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{

    public function index()
    {
        return Category::all();
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required'
        ]);

        $category = Category::create([
            'name'=>$request->name,
            'description'=>$request->description
        ]);

        return response()->json($category,201);
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);

        return response()->json($category);
    }

    public function update(Request $request,$id)
    {

        $category = Category::findOrFail($id);

        $category->update([
            'name'=>$request->name,
            'description'=>$request->description
        ]);

        return response()->json($category);
    }

    public function destroy($id)
    {

        $category = Category::findOrFail($id);

        $category->delete();

        return response()->json([
            'message'=>'Category deleted successfully'
        ]);
    }

}
