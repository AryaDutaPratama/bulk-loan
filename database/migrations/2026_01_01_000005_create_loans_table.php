<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id('loan_id'); // Primary Key Baru
            
            $table->foreignId('loan_request_id')
                  ->constrained('loan_requests', 'loan_request_id')
                  ->cascadeOnDelete();
            
            // Foreign Key ke tabel admins menggunakan admin_id
            $table->foreignId('admin_id')
                  ->nullable()
                  ->constrained('admins', 'admin_id')
                  ->onDelete('set null');

            $table->date('tanggal_pinjam');
            $table->date('tanggal_jatuh_tempo');
            $table->string('bast_admin')->nullable();
            
            $table->enum('status', [
                'pending', 'approved', 'on_loan', 'returned', 'rejected'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};