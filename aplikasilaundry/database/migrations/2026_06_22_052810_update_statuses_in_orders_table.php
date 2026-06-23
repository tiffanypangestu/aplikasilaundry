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
        // 1. Tambahkan kolom payment_type jika belum ada
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'payment_type')) {
                $table->enum('payment_type', ['prepaid', 'postpaid'])
                      ->default('prepaid')
                      ->after('status');
            }
        });

        // 2. Ubah kolom status menjadi enum sementara yang berisi semua nilai lama dan baru
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM(
                'pending', 'waiting_payment', 'waiting_verification', 'paid', 'received', 'washing', 'ironing', 'finished', 'ready_for_payment', 'completed', 'cancelled', 'delivered'
            ) NOT NULL DEFAULT 'pending'");
        }

        // 3. Migrasikan data status 'delivered' ke 'completed'
        DB::table('orders')->where('status', 'delivered')->update(['status' => 'completed']);

        // 4. Ubah kolom status menjadi enum final (tanpa 'delivered')
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM(
                'pending', 'waiting_payment', 'waiting_verification', 'paid', 'received', 'washing', 'ironing', 'finished', 'ready_for_payment', 'completed', 'cancelled'
            ) NOT NULL DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Ubah kembali ke enum sementara untuk menampung 'delivered'
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM(
                'pending', 'waiting_payment', 'waiting_verification', 'paid', 'received', 'washing', 'ironing', 'finished', 'ready_for_payment', 'completed', 'cancelled', 'delivered'
            ) NOT NULL DEFAULT 'pending'");
        }

        // 2. Balikkan status 'completed' ke 'delivered'
        DB::table('orders')->where('status', 'completed')->update(['status' => 'delivered']);

        // 3. Ubah kolom status ke enum original
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM(
                'pending', 'received', 'washing', 'ironing', 'finished', 'delivered'
            ) NOT NULL DEFAULT 'pending'");
        }
    }
};
