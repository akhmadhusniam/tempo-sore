<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('material')->nullable();
            $table->string('fit')->nullable();
            $table->text('care')->nullable();
            $table->string('size_guide', 50)->nullable();
        });
        Schema::table('categories', fn (Blueprint $table) => $table->string('photo')->nullable());

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_variant_id')->constrained()->restrictOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('change');
            $table->unsignedInteger('stock_after');
            $table->string('reason');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('order_number')->nullable();
            $table->text('body');
            $table->dateTime('handled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('stock_movements');
        Schema::table('categories', fn (Blueprint $table) => $table->dropColumn('photo'));
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn(['material', 'fit', 'care', 'size_guide']));
    }
};
