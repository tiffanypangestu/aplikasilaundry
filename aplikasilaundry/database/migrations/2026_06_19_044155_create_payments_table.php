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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->enum('payment_method', [
                'cash',
                'bank_transfer',
                'qris',
                'ewallet'
            ]);
            $table->decimal('amount', 12, 2);
            $table->string('proof_image')->nullable();
            $table->enum('payment_status', [
                'unpaid',
                'pending',
                'verified',
                'rejected'
            ])->default('unpaid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
