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
    Schema::create('custom_requests', function (Blueprint $t) {
        $t->id();
        $t->foreignId('order_id')->constrained()->cascadeOnDelete();
        $t->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
        $t->string('flower_type')->nullable();
        $t->string('color')->nullable();
        $t->string('size')->nullable();
        $t->string('paper')->nullable();
        $t->string('paper_color')->nullable();
        $t->string('ribbon')->nullable();
        $t->json('extras')->nullable();
        $t->text('description')->nullable();
        $t->string('reference_image')->nullable();
        $t->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('custom_requests');
}
};
