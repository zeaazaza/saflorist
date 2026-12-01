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
    Schema::create('packages', function (Blueprint $t) {
        $t->id();
        $t->string('name');
        $t->unsignedInteger('price');
        $t->string('flower_type');
        $t->string('paper')->nullable();
        $t->string('paper_color')->nullable();
        $t->string('size')->nullable();
        $t->text('description')->nullable();
        $t->boolean('is_active')->default(true);
        $t->timestamps();
    });
}

    public function down(): void
{
    Schema::dropIfExists('packages');
}
};
