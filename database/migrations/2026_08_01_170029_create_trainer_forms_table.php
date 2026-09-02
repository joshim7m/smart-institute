<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainer_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trade_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('phone', 15);
            $table->string('email')->nullable();
            $table->string('nsda_level')->nullable();
            $table->string('qualification')->nullable();
            $table->text('experience')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('address')->nullable();
            $table->string('nid', 50)->nullable();
            $table->date('join_date')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('nid_path')->nullable();
            $table->string('signature_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();

            // Indexes
            $table->index(['trade_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainer_forms');
    }
};