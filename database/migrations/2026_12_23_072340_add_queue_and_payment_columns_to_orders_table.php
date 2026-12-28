<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'queue_number')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('queue_number')->nullable()->unique();
            });
        }

        if (!Schema::hasColumn('orders', 'payment_method')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('payment_method')->nullable();
            });
        }

        if (!Schema::hasColumn('orders', 'payment_status')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('payment_status')->default('belum_dibayar');
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data pesanan tetap aman.
    }
};
