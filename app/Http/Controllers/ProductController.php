<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    //


        public function show(Product $product){
        $salesData = $product->transaction()
                             ->where('sale_date','>=', now()->subDays(90) )
                                ->orderBy('sale_date')
                                ->get(['sale_date', 'quantity']);

        return view('products.show', compact('product', 'salesData'));
    }


    public function getSalesData(Product $product){
        $data = $product->transaction()
                        ->where('sale_date','>=', now()->subDays(365))
                        ->orderBy('sale_date')
                        ->get(['sale_date', 'quantity'])    
                        ->map(fn($item)=>[
                            'date'=>$item->sale_date->format('Y-m-d'),
                            'quantity'=>$item->quantity
                        ]);

        return response()->json($data);

    }
}
