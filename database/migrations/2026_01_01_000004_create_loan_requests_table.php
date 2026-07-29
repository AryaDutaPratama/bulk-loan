<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_requests', function (Blueprint $table) {
            $table->id('loan_request_id'); // <--- Primary Key Baru
            
            $table->foreignId('user_id')
                ->constrained('users', 'user_id') // <--- Relasi ke user_id
                ->cascadeOnDelete();

            // STEP 1 - Data Diri & Instansi
            $table->string('nama_lengkap', 30);
            $table->string('email_peminjam', 60);
            $table->string('no_identitas', 30);
            $table->string('no_hp', 20);
            $table->string('jabatan_peminjam', 30)->nullable();
            $table->string('nama_instansi', 60);
            $table->enum('jenis_instansi', ['Sekolah', 'Perusahaan', 'Pemerintahan', 'Organisasi']);
            $table->text('alamat_instansi');
            $table->string('email_instansi', 60)->nullable();
            $table->string('telepon_instansi', 20)->nullable();

            // STEP 2 - Detail Peminjaman
            $table->date('tanggal_pinjam')->nullable();
            $table->integer('durasi_peminjaman')->nullable();
            $table->integer('jumlah_buku')->nullable();

            // STEP 3 - Surat & Status
            $table->string('surat_pengajuan')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('approved_at')->nullable();
            $table->unsignedTinyInteger('current_step')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_requests');
    }
};