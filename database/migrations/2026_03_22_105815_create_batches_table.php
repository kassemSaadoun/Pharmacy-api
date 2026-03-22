<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->constrained('medicines');
            $table->string('batch_number');
            $table->date('expiry_date');
            $table->date('manufacture_date')->nullable();
            $table->integer('quantity');
            $table->decimal('cost_price', 10, 2);
            $table->foreignId('location_id')->nullable()->constrained('drug_locations');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('batches');
    }
};