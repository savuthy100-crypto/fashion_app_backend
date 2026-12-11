<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // get all category
    public function index(){
        $categories = Category::with('products')->get();
        return response()->json(
            [
                'success' => true,
                'message' => 'Categories retrieved successfully.',
                'data' => $categories
            ],200
        );
    }
    // get many pruducts hasMany one category
    public function products(string $id){
        $category = Category::find($id);

        if(!$category){
            return response()->json([
                'success'=>false,
                'message'=>'Category not found.'
            ],404);
        }

        $product = $category->products()
            ->where('is_active',true)
            ->with('variants')
            ->get();
        return response()->json(
            [
                'success' => true,
                'data'=> $product
            ],200
        );
    }

    // Create category
    public function store(Request $request){
        $validated = $request->validate([
            'name'=>['required','string' ,'max:255' ,'unique:tb_categories,name'],
            'description' => ['nullable','string']
        ]);

        $category = Category::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category add successfully',
            'data' => $category
        ],201);
    }

    // get one category
    public function show(string $id){
        $category = Category::find($id);

        if(!$category){
            return response()->json([
                'success' => false,
                'message' => 'Category not found.'
            ],404);
        }

        return response()-> json([
            'success' => true,
            'data' => $category
        ],200);
    }

    //update category 

    public function update(Request $request,string $id){
        $category = Category::find($id);

        if(!$category){
            return response()->json([
                'success' => false,
                'message' => 'Category not found.'
            ],404);
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tb_categories','name')->ignore($category->id),
            ],
            'description' => ['nullable','string']
        ],);

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category update successfully.',
            'data' => $category
        ],200);
    }

    //delete category
    public function destroy(string $id){
        $category = Category::find($id);
        if(!$category){
            return response()->json([
                'success' => false,
                'message' => 'Category not found.'
            ],404);
        }

        if($category->products()->exists()){
            return response()->json([
                'seccces' => false,
                'message' => 'Cannot delete category with existsing product.'
            ],409);
        }

        $category->delete();
        return response()->json([
            'success' => true,
            'message' => 'Category Delete successfully.',
            'data' => $category
        ],200);
    }
}
