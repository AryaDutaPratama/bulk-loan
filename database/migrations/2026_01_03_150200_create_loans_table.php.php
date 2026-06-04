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
            Schema::create('loans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('loan_request_id')->constrained()->cascadeOnDelete();
        $table->date('tanggal_pinjam');
        $table->date('tanggal_jatuh_tempo');
        $table->string('bast_admin')->nullable();
        $table->enum('status', [
        'pending',
        'approved',
        'on_loan',
        'returned',
        'rejected'
    ])->default('pending');

        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
