<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('trade_id')->unique()->constrained()->restrictOnDelete();
            $table->string('qualification')->nullable();
            $table->date('joining_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('trade_id');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainers');
    }
};
