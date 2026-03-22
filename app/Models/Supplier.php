<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model {
    protected $fillable = ['name','address','phone','email'];
    public function medicines() {
        return $this->hasMany(Medicine::class);
    }
    public function inventoryTransactions() {
        return $this->hasMany(InventoryTransaction::class);
    }
}