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
            $table->string('name');
            $table->string('name_bn');
            $table->string('father_name')->nullable();
            $table->string('father_bn')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('mother_bn')->nullable();
            $table->text('address')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('religion', 100)->nullable();
            $table->string('nationality', 100)->nullable();
            $table->string('guardian_mobile', 15)->nullable();
            $table->string('nid', 50)->nullable();
            $table->string('photo_path')->nullable();
            $table->string('nid_path')->nullable();
            $table->string('signature_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();

            $table->index(['trade_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_admission_forms');
    }
};
