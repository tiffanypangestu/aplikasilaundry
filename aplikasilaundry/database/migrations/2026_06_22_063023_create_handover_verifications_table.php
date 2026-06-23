<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('handover_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('verified_by')->constrained('users')->cascadeOnDelete();

            // 'masuk' = saat laundry diterima dari customer
            // 'keluar' = saat laundry dikembalikan ke customer
            $table->enum('type', ['masuk', 'keluar']);

            $table->integer('expected_pieces');   // total_pieces dari order
            $table->integer('actual_pieces');     // yang dihitung pegawai
            $table->boolean('is_match');          // actual === expected
            $table->text('notes')->nullable();    // catatan jika ada selisih
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('handover_verifications');
    }
};
