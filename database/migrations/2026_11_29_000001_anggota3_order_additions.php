<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Kolom tambahan di tabel orders milik Anggota 1 (dilewati jika sudah ada).
        Schema::table('orders', function (Blueprint $t) {
            if (!Schema::hasColumn('orders', 'subtotal')) {
                $t->unsignedBigInteger('subtotal')->default(0)->after('address');
            }
            if (!Schema::hasColumn('orders', 'shipping_fee')) {
                $t->unsignedBigInteger('shipping_fee')->default(0)->after('subtotal');
            }
            if (!Schema::hasColumn('orders', 'substitute_note')) {
                $t->text('substitute_note')->nullable();
            }
            if (!Schema::hasColumn('orders', 'substitute_status')) {
                $t->string('substitute_status')->nullable(); // menunggu|disetujui|ditolak
            }
        });

        // Dilewati jika Anggota 1 sudah membuat tabel ini.
        if (!Schema::hasTable('order_status_logs')) {
            Schema::create('order_status_logs', function (Blueprint $t) {
                $t->id();
                $t->foreignId('order_id')->constrained()->cascadeOnDelete();
                $t->string('status');
                $t->string('note')->nullable();
                $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $t->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            foreach (['subtotal', 'shipping_fee', 'substitute_note', 'substitute_status'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $t->dropColumn($col);
                }
            }
        });
    }
};