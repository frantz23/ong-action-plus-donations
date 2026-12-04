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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique(); // ex: DON-2026-XXXX
            $table->string('donor_name');
            $table->string('donor_email');
            $table->string('donor_country');
            $table->decimal('amount', 12, 2);
            $table->string('currency', 5)->default('EUR'); // EUR, USD, XOF
            $table->string('payment_method'); // boa_wire, card_gateway
            $table->string('bank_reference')->nullable(); // Référence saisie par le donateur
            $table->string('status')->default('pending'); // pending, declared, paid, failed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
