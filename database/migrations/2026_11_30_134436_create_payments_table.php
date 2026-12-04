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
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $t) {
                $t->id();
                $t->foreignId('order_id')->constrained()->cascadeOnDelete();
                $t->unsignedInteger('amount');
                $t->string('method', 12);
                $t->string('midtrans_order_id')->nullable();
                $t->string('status', 12)->default('berhasil');
                $t->string('note')->nullable();
                $t->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
                $t->timestamp('paid_at')->nullable();
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};