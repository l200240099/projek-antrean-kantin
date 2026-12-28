<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('order_details')) {
            Schema::create('order_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')
                    ->constrained('orders')
                    ->cascadeOnDelete();
                $table->unsignedBigInteger('menu_id')->nullable();
                $table->string('menu_name');
                $table->decimal('price', 12, 2);
                $table->integer('quantity');
                $table->decimal('subtotal', 12, 2);
                $table->timestamps();
            });
        } else {
            $foreignKey = DB::selectOne(
                "SELECT COUNT(*) AS total
                 FROM information_schema.KEY_COLUMN_USAGE
                 WHERE TABLE_SCHEMA = ?
                 AND TABLE_NAME = 'order_details'
                 AND COLUMN_NAME = 'order_id'
                 AND REFERENCED_TABLE_NAME = 'orders'",
                [DB::getDatabaseName()]
            );

            if ($foreignKey->total == 0) {
                Schema::table('order_details', function (Blueprint $table) {
                    $table->foreign('order_id')
                        ->references('id')
                        ->on('orders')
                        ->cascadeOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        // Mempertahankan tabel dan data detail pesanan.
    }
};
