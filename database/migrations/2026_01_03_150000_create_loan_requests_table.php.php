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
        Schema::create('loan_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // STEP 1 - Data Diri & Instansi
            $table->string('nama_lengkap')->nullable();
            $table->string('no_identitas')->nullable();
            $table->string('instansi')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp')->nullable();

            // STEP 2 - Kategori
            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // STEP 3 - Surat Pengajuan
            $table->string('surat_pengajuan')->nullable();

            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending');

            $table->unsignedTinyInteger('current_step')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_requests');
    }
};
