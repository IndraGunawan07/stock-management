<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMutation extends Model
{
    protected $fillable = [
        'stock_id',
        'quantity_in',
        'quantity_out',
    ];
    

    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }
}
