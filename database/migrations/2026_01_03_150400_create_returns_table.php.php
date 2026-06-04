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
            Schema::create('returns', function (Blueprint $table) {
        $table->id();
        $table->foreignId('loan_id')->constrained()->cascadeOnDelete();
        $table->date('tanggal_kembali');
        $table->integer('jumlah_rusak')->default(0);
        $table->integer('jumlah_hilang')->default(0);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};
