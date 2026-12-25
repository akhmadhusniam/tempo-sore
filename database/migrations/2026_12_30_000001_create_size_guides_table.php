<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('size_guides', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            // Teks, bukan JSON: MySQL mengurutkan ulang kunci JSON sehingga S, M, L, XL jadi acak.
            $table->text('measurements');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('size_guides');
    }
};
