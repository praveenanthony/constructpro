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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('client_id')->unique();

            // Link to user
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // General Information
            $table->string('nic_no')->nullable();
            $table->string('f_name')->nullable();
            $table->string('l_name')->nullable();
            $table->date('dob')->nullable();
            $table->string('address')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('primary_contact')->nullable();
            $table->string('secondary_contact')->nullable();

            // Profile image
            $table->string('profile_img')->nullable();

            // Documents & Attachments
            $table->string('nic_img')->nullable();
            $table->string('bank_img')->nullable();

            // Notes
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
