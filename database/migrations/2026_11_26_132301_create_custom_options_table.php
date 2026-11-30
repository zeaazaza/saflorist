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
        Schema::create('custom_options', function (Blueprint $table) {
            $table->id();
            $table->string('type');                          // bunga, warna, ukuran, kertas, pita, tambahan
            $table->string('name');                          // contoh: Lily, Pink, Medium, Kertas Cokelat
            $table->unsignedInteger('extra_price')->default(0); // tambahan biaya, 0 jika tidak ada
            $table->boolean('is_active')->default(true);     // false = disembunyikan dari form
            $table->timestamps();

            $table->unique(['type', 'name']);                // cegah pilihan ganda yang sama
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_options');
    }
};