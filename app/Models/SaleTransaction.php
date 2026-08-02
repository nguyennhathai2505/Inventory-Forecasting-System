<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleTransaction extends Model
{
    //

    protected $fillable = ['product_id', 'quantity', 'unit_price', 'sale_date'];

    protected $casts = ['sale_date'=>'date'];

    public function product(){
        return $this->belongsTo(Product::class);
    }
}
