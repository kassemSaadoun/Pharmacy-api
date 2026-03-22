<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MedicineBarcode extends Model {
    protected $fillable = ['medicine_id','barcode'];
    public function medicine() {
        return $this->belongsTo(Medicine::class);
    }
}