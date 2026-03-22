<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model {
    protected $fillable = ['name','phone','address','date_of_birth'];
    public function sales() {
        return $this->hasMany(Sale::class);
    }
}