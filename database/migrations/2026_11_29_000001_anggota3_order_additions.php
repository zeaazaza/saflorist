<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Kolom tambahan di tabel orders milik Anggota 1.
        Schema::table('orders', function (Blueprint $t) {
            $t->unsignedBigInteger('subtotal')->default(0)->after('address');
            $t->unsignedBigInteger('shipping_fee')->default(0)->after('subtotal');
            $t->text('substitute_note')->nullable();
            $t->string('substitute_status')->nullable(); // menunggu|disetujui|ditolak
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
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['subtotal', 'shipping_fee', 'substitute_note', 'substitute_status']));
    }
};
