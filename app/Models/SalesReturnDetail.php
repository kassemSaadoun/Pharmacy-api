<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesReturnDetail extends Model
{
    protected $fillable = [
        'sales_return_id',
        'medicine_id',
        'batch_id',
        'quantity',
        'unit_price',
        'total_price'
    ];

    public function return()
    {
        return $this->belongsTo(SalesReturn::class, 'sales_return_id');
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}