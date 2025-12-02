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
        Schema::create('project_documents', function (Blueprint $table) {
            $table->id();

            // FK to projects
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');

            // FK to employees (the user who uploaded/created the document)
            $table->foreignId('created_by')->constrained('employees')->onDelete('cascade');

            $table->string('document_name');
            $table->string('document_path');

            // Enum with default value
            $table->enum('document_category', [
                'plan',
                'agreement',
                'invoice',
                'permit',
                'drawing',
                'specification',
                'estimated',
                'actual'
            ])->default('plan');

            $table->string('document_type')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_documents');
    }
};
