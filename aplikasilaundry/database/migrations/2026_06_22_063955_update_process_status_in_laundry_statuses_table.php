<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ubah kolom process_status dari ENUM terbatas ke VARCHAR(50)
     * agar semua status order (pending, waiting_payment, paid, received,
     * washing, ironing, finished, ready_for_payment, completed, cancelled,
     * delivered, dll.) bisa dicatat sebagai riwayat.
     */
    public function up(): void
    {
        Schema::table('laundry_statuses', function (Blueprint $table) {
            $table->string('process_status', 50)->change();
        });
    }

    public function down(): void
    {
        Schema::table('laundry_statuses', function (Blueprint $table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->enum('process_status', [
                    'received',
                    'washing',
                    'ironing',
                    'finished'
                ])->change();
            }
        });
    }
};
