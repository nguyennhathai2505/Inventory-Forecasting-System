<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ForecastController extends Controller
{
    //


    public function predict(Request $request){
        $product_id =  $request->input('product_id');
        $days = $request->input('days', 30);


        try{

        $response = Http::timeout(60)->post('http://localhost:8001/predict', [
            'product_id'=>$product_id,
            'days'=>(int)$days
        ]);

        if($response->successful()){
            return response()->json($response->json());
        }

        return response()->json([
            'error'=>"Python service Error",
            'detail'=>$response->body()
        ], $response->status());

        }catch(\Exception $e){
            return response()->json([
                   'error'=>"Cannot connect to prediction service",
                   'message'=>$e->getMessage() 
            ]);
        }
    }
}
