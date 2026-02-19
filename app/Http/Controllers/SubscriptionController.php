<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function createSubscription(Request $request){
        
            $validated = $request->validate([
                
                'user_id'=>'integer|exists:users,id',
                'bundle_id'=>'integer|exists:bundles,id'
            ]);

            $subscription = new Subscription();
            
            $subscription->user_id = $validated['user_id'];
            $subscription->bundle_id = $validated['bundle_id'];

            try{
                $subscription->save();
                return response()->json($subscription);
            }
            catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to Save Subscription',
                    'message'=>$exception->getMessage()
                ]);
            }
    }
            public function readAllSubscriptions(){
                try{
                    $subscriptions = Subscription::join('categories', 'subscriptions.category_id', '=', 'categories.id',)
                    ->select('subscriptions.*', 'categories.name as category_name')
                    ->get();
                    return response()->json($subscriptions);
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to fetch Subscription',
                    'message'=>$exception->getMessage()
                ]);
                }
            }
                public function readSubscription($id){
                try{
                    // $subscriptions = Subscription::findOrfail($id);
                    $subscription = Subscription::join('categories', 'subscriptions.category_id', '=', 'category.id',)
                    ->select('subscriptions.*', 'categories.name as category_name')
                    ->where('subscriptions.id', $id)
                    ->first();
                    return response()->json($subscription);
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to fetch Subscription',
                    'message'=>$exception->getMessage()
                ]);
                }
            }
            public function updateSubscription(Request $request, $id){
                $validated = $request->validate([

                'user_id'=>'integer|exists:users,id',
                'bundle_id'=>'integer|exists:bundles,id'

                ]);

                try{
                    $subscription = Subscription::findOrfail($id);

                        $subscription->user_id = $validated['user_id'];
                        $subscription->bundle_id = $validated['bundle_id'];
                    return response()->json($subscription);
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to Save Subscription',
                    'message'=>$exception->getMessage()
                ]);
                }
            }

        public function deleteSubscription($id){
            try{
                 $subscription = Subscription::findOrFail($id);
                $subscription->delete();
                 return response("Subscription deleted successfully!");
                }
                catch(\Exception $exception){
                return response()->json([
                    'error'=>'Failed to delete the Subscription.',
                    'message'=>$exception->getMessage()
                ]);
            }
        }
}
