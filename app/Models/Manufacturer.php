<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Manufacturer extends Model {
    protected $fillable = ['name','address','country','contact_info'];
    public function medicines() {
        return $this->hasMany(Medicine::class);
    }
}