<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Gym;
use Illuminate\Http\Request;

class GymController extends Controller
{
    public function createGym(Request $request){
        
            $validated = $request->validate([
                'name'=>'required|string',
                'longitude'=>'required|string',
                'latitude'=>'required|string',
                'description'=>'string|max:1000',
            ]);

            $gym = new Gym();
            $gym->name = $validated['name'];
            $gym->longitude = $validated['longitude'];
            $gym->latitude = $validated['latitude'];
            $gym->description = $validated['description'];

            try{
                $gym->save();
                return response()->json($gym);
            }
            catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to Save Gym',
                    'message'=>$exception->getMessage()
                ]);
            }
    }
            public function readAllGyms(){
                try{
                    $gyms = Gym::all();
                    return response()->json($gyms);
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to fetch Gym',
                    'message'=>$exception->getMessage()
                ]);
                }
            }
                public function readGym($id){
                try{
                    $gyms = Gym::findOrfail($id);
                    return response()->json($gyms);
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to fetch Gym',
                    'message'=>$exception->getMessage()
                ]);
                }
            }
            public function updateGym(Request $request, $id){
               $validated = $request->validate([
                'name'=>'required|string',
                'longitude'=>'required|string',
                'latitude'=>'required|string',
                'description'=>'nullable|string|max:1000',
                ]);

                try{
                    $gym = Gym::findOrFail($id);
                    $gym->name = $validated['name'];
                    $gym->longitude = $validated['longitude'];
                    $gym->latitude = $validated['latitude'];
                    $gym->description = $validated['description'];
                    $gym->save();
                    return response()->json($gym);
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to Save Gym',
                    'message'=>$exception->getMessage()
                ]);
                }
            }

        public function deleteGym($id){
            try{
                 $gym = Gym::findOrFail($id);
                $gym->delete();
                 return response("Gym deleted successfully!");
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to delete the Gym.',
                    'message'=>$exception->getMessage()
                ]);
            }
        }
}
