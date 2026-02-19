<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function createEquipment(Request $request){
        
            $validated = $request->validate([
                'name'=>'required|string',
                'usage'=>'required|string|max:1000',
                'model_no'=>'required|string',
                'value'=>'required|double',
                'status'=>'required|string'
            ]);

            $equipment = new Equipment();
            $equipment->name = $validated['name'];
            $equipment->usage = $validated['usage'];
            $equipment->model_no = $validated['model_no'];
            $equipment->value = $validated['value'];
            $equipment->status = $validated['status'];

            try{
                $equipment->save();
                return response()->json($equipment);
            }
            catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to Save Equipment',
                    'message'=>$exception->getMessage()
                ]);
            }
    }
            public function readAllEquipments(){
                try{
                    $equipments = Equipment::all();
                    return response()->json($equipments);
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to fetch Equipment',
                    'message'=>$exception->getMessage()
                ]);
                }
            }
                public function readEquipment($id){
                try{
                    $equipments = Equipment::findOrfail($id);
                    return response()->json($equipments);
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to fetch Equipment',
                    'message'=>$exception->getMessage()
                ]);
                }
            }
            public function updateEquipment(Request $request, $id){
                $validated = $request->validate([
                'name'=>'required|string',
                'usage'=>'required|string|max:1000',
                'model_no'=>'required|string',
                'value'=>'required|double',
                'status'=>'required|string'
                ]);

                try{
                    $equipment = Equipment::findOrfail($id);

                    // $equipment = new Equipment();

                   $equipment->name = $validated['name'];
                   $equipment->usage = $validated['usage'];
                   $equipment->model_no = $validated['model_no'];
                   $equipment->value = $validated['value'];
                   $equipment->status = $validated['status'];
                    $equipment->save();
                    return response()->json($equipment);
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to Save Equipment',
                    'message'=>$exception->getMessage()
                ]);
                }
            }

        public function deleteEquipment($id){
            try{
                 $equipment = Equipment::findOrFail($id);
                $equipment->delete();
                 return response("Equipment deleted successfully!");
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to delete the Equipment.',
                    'message'=>$exception->getMessage()
                ]);
            }
        }

}
