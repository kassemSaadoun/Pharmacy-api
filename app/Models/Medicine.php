<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model {
    protected $fillable = [
        'trade_name','generic_name','composition',
        'dosage_form_id','unit_id','therapeutic_class_id',
        'manufacturer_id','supplier_id','location_id',
        'country_of_origin','controlled_drug_flag'
    ];

    public function dosageForm() { return $this->belongsTo(DosageForm::class); }
    public function unit() { return $this->belongsTo(Unit::class); }
    public function therapeuticClass() { return $this->belongsTo(TherapeuticClass::class); }
    public function manufacturer() { return $this->belongsTo(Manufacturer::class); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function location() { return $this->belongsTo(DrugLocation::class); }
    public function barcodes() { return $this->hasMany(MedicineBarcode::class); }
    public function batches() { return $this->hasMany(Batch::class); }
}