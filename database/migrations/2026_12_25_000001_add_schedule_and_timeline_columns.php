<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('starts_at', 5)->nullable();
            $table->string('tagline')->nullable();
        });
        Schema::table('product_images', fn (Blueprint $table) => $table->string('color')->nullable());
        Schema::table('orders', function (Blueprint $table) {
            $table->dateTime('shipped_at')->nullable();
            $table->dateTime('completed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('categories', fn (Blueprint $table) => $table->dropColumn(['starts_at', 'tagline']));
        Schema::table('product_images', fn (Blueprint $table) => $table->dropColumn('color'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['shipped_at', 'completed_at']));
    }
};
