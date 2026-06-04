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
       Schema::create('pengajuan_peminjaman', function (Blueprint $table) {
    $table->id();

    // RELASI USER
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

    // STEP 1 - DATA DIRI & INSTANSI
    $table->string('nama_lengkap');
    $table->string('no_identitas'); // KTP / NIM / NIP
    $table->string('instansi');
    $table->string('alamat');
    $table->string('no_hp');

    // STEP 2 - KATEGORI
    $table->foreignId('category_id')->constrained('categories');

    // STEP 3 - PERSETUJUAN & SURAT
    $table->boolean('setuju_syarat')->default(false);
    $table->string('surat_pengajuan')->nullable(); // file pdf

    // STATUS
    $table->enum('status', ['draft', 'diajukan', 'disetujui', 'ditolak'])
          ->default('draft');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_peminjaman');
    }
};
