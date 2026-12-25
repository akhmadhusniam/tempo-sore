<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kosong untuk pesanan lama: harga normalnya saat itu tidak tercatat.
        Schema::table('order_items', fn (Blueprint $table) => $table->unsignedInteger('normal_price')->nullable());
    }

    public function down(): void
    {
        Schema::table('order_items', fn (Blueprint $table) => $table->dropColumn('normal_price'));
    }
};
