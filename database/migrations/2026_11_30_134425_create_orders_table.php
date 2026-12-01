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
    Schema::create('orders', function (Blueprint $t) {
        $t->id();
        $t->string('code')->unique();
        $t->foreignId('user_id')->constrained()->cascadeOnDelete();
        $t->string('order_type', 10)->default('katalog');
        $t->string('fulfillment', 10)->default('ambil');
        $t->dateTime('schedule_at')->nullable();
        $t->text('address')->nullable();
        $t->unsignedInteger('shipping_fee')->default(0);
        $t->unsignedInteger('total')->default(0);
        $t->unsignedInteger('paid_amount')->default(0);
        $t->string('payment_status', 10)->default('belum');
        $t->string('status', 40)->default('Menunggu Konfirmasi');
        $t->boolean('price_confirmed')->default(true);
        $t->boolean('dp_required')->default(false);
        $t->text('notes')->nullable();
        $t->string('card_message', 500)->nullable();
        $t->text('substitution_note')->nullable();
        $t->string('substitution_status', 12)->nullable();
        $t->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('orders');
}
};
