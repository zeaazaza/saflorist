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
Schema::create('custom_orders', function (Blueprint $table) {
    $table->id();
    $table->string('order_code')->unique()->nullable(); // diisi Anggota 3
    $table->unsignedBigInteger('user_id')->nullable();
    $table->unsignedBigInteger('product_id')->nullable(); // FK ditambah nanti
    $table->string('flower_type')->nullable();
    $table->string('color')->nullable();
    $table->string('size')->nullable();
    $table->string('paper')->nullable();
    $table->string('ribbon')->nullable();
    $table->text('extras')->nullable();
    $table->text('greeting_card')->nullable();
    $table->string('reference_image')->nullable();
    $table->string('delivery_method')->default('pickup'); // pickup / delivery
    $table->dateTime('schedule_at')->nullable();
    $table->text('address')->nullable();
    $table->text('notes')->nullable();
    $table->string('status')->default('pending');
    $table->unsignedInteger('final_price')->nullable(); // ditetapkan admin
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_orders');
    }
};
