<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('custom_requests')) {
            Schema::table('custom_requests', function (Blueprint $table) {
                if (!Schema::hasColumn('custom_requests', 'flower')) {
                    $table->string('flower')->nullable()->after('flower_type');
                }
                if (!Schema::hasColumn('custom_requests', 'satin_color')) {
                    $table->string('satin_color')->nullable()->after('color');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('custom_requests')) {
            $cols = array_filter(
                ['flower', 'satin_color'],
                fn ($col) => Schema::hasColumn('custom_requests', $col)
            );
            if (!empty($cols)) {
                Schema::table('custom_requests', fn (Blueprint $table) => $table->dropColumn($cols));
            }
        }
    }
};