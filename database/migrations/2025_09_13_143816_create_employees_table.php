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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // FK to users
            $table->string('emp_id')->unique();
            $table->string('f_name');
            $table->string('l_name');
            $table->date('dob')->nullable();
            $table->text('address')->nullable();
            $table->string('primary_contact')->nullable();
            $table->string('secondary_contact')->nullable();
            $table->string('nic')->unique();
            $table->text('nic_address')->nullable();
            $table->date('hire_date')->nullable();
            $table->string('profile_img')->nullable();
            $table->string('nic_front_image')->nullable();
            $table->string('nic_back_image')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
