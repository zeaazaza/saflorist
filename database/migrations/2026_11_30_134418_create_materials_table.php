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
        if (!Schema::hasTable('materials')) {
            Schema::create('materials', function (Blueprint $t) {
                $t->id();
                $t->string('name');
                $t->string('unit', 20)->default('pcs');
                $t->integer('stock')->default(0);
                $t->integer('min_stock')->default(5);
                $t->unsignedInteger('price')->default(0);
                $t->boolean('is_empty')->default(false);
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};