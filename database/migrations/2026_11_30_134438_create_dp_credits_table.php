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
    Schema::create('dp_credits', function (Blueprint $t) {
        $t->id();
        $t->foreignId('user_id')->constrained()->cascadeOnDelete();
        $t->foreignId('source_order_id')->nullable()->constrained('orders')->nullOnDelete();
        $t->unsignedInteger('amount');
        $t->unsignedInteger('used_amount')->default(0);
        $t->string('status', 10)->default('aktif');
        $t->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('dp_credits');
}
};
