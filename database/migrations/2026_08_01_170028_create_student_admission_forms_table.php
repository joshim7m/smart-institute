<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_admission_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trade_id')->constrained()->restrictOnDelete();
            
            // Personal Information
            $table->string('name');
            $table->string('name_bn');
            $table->enum('gender', ['Male', 'Female', 'Others']);
            $table->enum('marital_status', ['Single', 'Married', 'Divorced']);
            $table->string('education')->nullable();
            $table->string('mobile', 15);
            $table->date('date_of_birth')->nullable();
            $table->string('nid', 50)->nullable();
            
            // Family & Contact
            $table->string('father_name')->nullable();
            $table->string('father_bn')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('mother_bn')->nullable();
            $table->string('guardian_mobile', 15)->nullable();
            $table->text('address')->nullable();
            
            // File Attachments
            $table->string('photo_path')->nullable();
            $table->string('nid_path')->nullable();
            $table->string('signature_path')->nullable();
            
            // Management
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();

            // Indexes
            $table->index(['trade_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_admission_forms');
    }
};