<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('trade_name');
            $table->string('generic_name');
            $table->text('composition')->nullable();
            $table->foreignId('dosage_form_id')->constrained('dosage_forms');
            $table->foreignId('unit_id')->constrained('units');
            $table->foreignId('therapeutic_class_id')->constrained('therapeutic_classes');
            $table->foreignId('manufacturer_id')->constrained('manufacturers');
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->foreignId('location_id')->nullable()->constrained('drug_locations');
            $table->string('country_of_origin')->nullable();
            $table->boolean('controlled_drug_flag')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('medicines');
    }
};