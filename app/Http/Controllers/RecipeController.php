<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RecipeModel;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recipe_data = RecipeModel::RecipeData();
        return response()->json($recipe_data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $add_recipe = RecipeModel::AddRecipe($request);
        return response()->json($add_recipe);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $receipt_data_updatedelete = RecipeModel::UpdateDelete($request, $id);
        return response()->json($receipt_data_updatedelete);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
