<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
            public function createCategory(Request $request){
        
                $validated = $request->validate([
                    'name'=>'required|string|unique:categories, name',
                    'description'=>'nullable|string|max:1000',
                ]);

                $category = new Category();
                $category->name = $validated['name'];
                $category->description = $validated['name'];

                try{
                    $category->save();
                    return response()->json($category);
                }
                catch(\Exception $exception){
                    return response()->json([
                        'error'=>'Failed to Save Category',
                        'message'=>$exception->getMessage()
                    ]);
                    }
            }
            public function readAllCategories(){
                try{
                    $categories = Category::all();
                    return response()->json($categories);
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to fetch Category',
                    'message'=>$exception->getMessage()
                ]);
                }
            }

            public function readCategory($id){
                try{
                    $categories = Category::findOrfail($id);
                    return response()->json($categories);
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to fetch Category',
                    'message'=>$exception->getMessage()
                ]);
                }
            }

            public function updateCategory(Request $request, $id){
                $validated = $request->validate([
                'name'=>'required|string',
                'description'=>'nullable|string|max:1000',
                ]);

                try{
                    $existingCategory = Category::findOrfail($id);

                    $existingCategory->name = $validated['name'];
                    $existingCategory->description = $validated['description'];
                    $existingCategory->save();
                    return response()->json($existingCategory);
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to Save Category',
                    'message'=>$exception->getMessage()
                ]);
                }
            }

            public function deleteCategory($id){
                try{
                 $category = Category::findOrFail($id);
                $category->delete();
                 return response("Category deleted successfully!");
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to delete the Category.',
                    'message'=>$exception->getMessage()
                ]);
                }
            }
}
