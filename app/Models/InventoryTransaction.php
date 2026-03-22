<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class InventoryTransaction extends Model {
    protected $fillable = [
        'medicine_id','batch_id','supplier_id',
        'transaction_type','quantity','date'
    ];
    public function medicine() { return $this->belongsTo(Medicine::class); }
    public function batch() { return $this->belongsTo(Batch::class); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
}