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
        Schema::table('loan_requests', function (Blueprint $table) {
        // 1. Putuskan dulu rantai foreign key-nya
        // Nama constraint biasanya: nama_tabel_nama_kolom_foreign
        $table->dropForeign(['category_id']); 

        // 2. Baru setelah itu hapus kolomnya
        $table->dropColumn('category_id');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loan_requests', function (Blueprint $table) {
        // Jika rollback, kembalikan kolom dan foreign key-nya
        $table->foreignId('category_id')->nullable()->constrained();
    });
    }
};
