<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trade_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trade_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('trainer_id')->constrained()->restrictOnDelete();
            $table->timestamps();

            $table->index('trainer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trade_details');
    }
};
