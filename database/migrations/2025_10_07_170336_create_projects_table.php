<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_id')->unique();
            $table->string('project_name')->unique();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->string('project_type');
            $table->string('project_location');
            $table->date('start_date');
            $table->date('finish_date');
            $table->enum('status', ['complete', 'ongoing', 'overdue'])->default('ongoing');
            $table->decimal('project_size', 10, 2)->nullable();
            $table->decimal('contract_value', 15, 2)->nullable();
            $table->decimal('estimated_value', 15, 2)->nullable();
            $table->decimal('actual_value', 15, 2)->nullable();
            $table->decimal('paid', 15, 2)->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
