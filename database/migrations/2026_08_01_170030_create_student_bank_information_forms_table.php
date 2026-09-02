<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_bank_information_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trade_id')->constrained()->restrictOnDelete();
            $table->string('student_name');
            $table->string('phone', 15);
            $table->string('nid', 25);
            $table->string('bank_name');
            $table->string('branch_name')->nullable();
            $table->string('account_holder');
            $table->string('account_number', 100);
            $table->string('routing_number', 50)->nullable();
            $table->timestamps();

            $table->index('trade_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_bank_information_forms');
    }
};
