<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model {
    protected $fillable = [
        'medicine_id','batch_number','expiry_date',
        'manufacture_date','quantity','cost_price','location_id'
    ];
    public function medicine() { return $this->belongsTo(Medicine::class); }
    public function location() { return $this->belongsTo(DrugLocation::class); }
}