<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable = ['name', 'category', 'current_stock','min_stock_threshold'];

    public function transaction(){
        return $this->hasMany(SaleTransaction::class);
    }
}
