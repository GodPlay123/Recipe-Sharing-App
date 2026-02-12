<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Recipe;

class RecipeModel extends Model
{
    public static function RecipeData() {

        $recipe_data = Recipe::all();
        return $recipe_data;

    }

    public static function AddRecipe($request) {

        Recipe::insert([
            'title' => strtoupper($request->input('title')),
            'ingredients'   => $request->input('ingredients'),
            'instructions'  => $request->input('instructions'),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return "New Recipe have been added";

    }

    public static function UpdateDelete($request, $id){

        if($id === 'update'){
            Recipe::where('id', $request->input('id'))->update([
            'title'   => strtoupper($request->input('title')),
            'ingredients'   => $request->input('ingredients'),
            'instructions'  => $request->input('instructions'),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
        
            return 'User updated successfully';
        
        }

        elseif($id === 'delete'){

            Recipe::where('id', $request->input('RecipeId'))->delete();
            return 'Delete Successfully';

        }

    }
}
