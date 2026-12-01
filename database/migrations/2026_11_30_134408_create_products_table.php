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
    Schema::create('products', function (Blueprint $t) {
        $t->id();
        $t->foreignId('category_id')->constrained()->cascadeOnDelete();
        $t->string('name');
        $t->string('slug')->unique();
        $t->text('description')->nullable();
        $t->unsignedInteger('price_start')->default(0);
        $t->string('image')->nullable();
        $t->boolean('is_ready')->default(false);
        $t->boolean('is_active')->default(true);
        $t->unsignedInteger('sold_count')->default(0);
        $t->timestamps();
    });
}
};
