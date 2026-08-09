<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('name_bn')->nullable();
            $table->string('mobile', 15)->nullable();
            $table->foreignId('trade_id')->nullable()->constrained()->nullOnDelete();
            $table->date('joining_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['trade_id', 'is_active']);
            $table->index('mobile');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
