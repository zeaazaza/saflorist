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
    Schema::create('custom_options', function (Blueprint $t) {
        $t->id();
        $t->string('group', 30);
        $t->string('name');
        $t->unsignedInteger('extra_price')->default(0);
        $t->boolean('is_active')->default(true);
        $t->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('custom_options');
}
};
