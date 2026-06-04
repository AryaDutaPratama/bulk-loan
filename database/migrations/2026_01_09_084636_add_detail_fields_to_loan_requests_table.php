<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('loan_requests', function (Blueprint $table) {

            // DATA DIRI
            $table->string('email_peminjam')->after('nama_lengkap');
            $table->string('jabatan_peminjam')->nullable()->after('email_peminjam');

            // DATA INSTANSI
            $table->string('nama_instansi')->after('jabatan_peminjam');
            $table->enum('jenis_instansi', [
                'Sekolah',
                'Perusahaan',
                'Pemerintahan',
                'Organisasi'
            ])->after('nama_instansi');

            $table->text('alamat_instansi')->after('jenis_instansi');
            $table->string('email_instansi')->nullable()->after('alamat_instansi');
            $table->string('telepon_instansi')->nullable()->after('email_instansi');
        });
    }

    public function down(): void
    {
        Schema::table('loan_requests', function (Blueprint $table) {
            $table->dropColumn([
                'email_peminjam',
                'jabatan_peminjam',
                'nama_instansi',
                'jenis_instansi',
                'alamat_instansi',
                'email_instansi',
                'telepon_instansi',
            ]);
        });
    }
};
