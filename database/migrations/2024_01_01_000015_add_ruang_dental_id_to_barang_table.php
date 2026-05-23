<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('barang', function (Blueprint $table) {
            $table->foreignId('ruang_dental_id')->nullable()->after('supplier_id')
                  ->constrained('ruang_dental')->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::table('barang', function (Blueprint $table) {
            $table->dropForeign(['ruang_dental_id']);
            $table->dropColumn('ruang_dental_id');
        });
    }
};
