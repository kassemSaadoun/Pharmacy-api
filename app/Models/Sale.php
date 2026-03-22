<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model {
    protected $fillable = ['customer_id','date','total_amount','payment_method_id'];
    public function customer() { return $this->belongsTo(Customer::class); }
    public function paymentMethod() { return $this->belongsTo(PaymentMethod::class); }
    public function details() { return $this->hasMany(SaleDetail::class); }
}