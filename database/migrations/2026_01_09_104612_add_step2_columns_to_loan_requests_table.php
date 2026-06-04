<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('loan_requests', function (Blueprint $table) {
            $table->date('tanggal_pinjam')->nullable()->after('telepon_instansi');
            $table->integer('durasi_peminjaman')->nullable()->after('tanggal_pinjam'); // hari
            $table->integer('jumlah_buku')->nullable()->after('durasi_peminjaman');
        });
    }

    public function down(): void
    {
        Schema::table('loan_requests', function (Blueprint $table) {
            $table->dropColumn([
                'tanggal_pinjam',
                'durasi_peminjaman',
                'jumlah_buku'
            ]);
        });
    }
};
