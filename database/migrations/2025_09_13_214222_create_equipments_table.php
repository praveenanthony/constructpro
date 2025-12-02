<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_name_id')->constrained('equipment_name')->onDelete('cascade');
            $table->string('equipment_model')->nullable();
            $table->string('number')->unique();
            $table->date('borrow_date')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->enum('equipment_condition', ['Excellent', 'Good', 'Poor', 'Broken']);
            $table->string('equipment_img')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
