<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_loan_request', function (Blueprint $table) {
            $table->id(); 
            
            // Menghubungkan ke tabel loan_requests dengan kolom loan_request_id
            $table->foreignId('loan_request_id')
                  ->constrained('loan_requests', 'loan_request_id')
                  ->cascadeOnDelete();
                  
            // Menghubungkan ke tabel categories dengan kolom category_id
            $table->foreignId('category_id')
                  ->constrained('categories', 'category_id')
                  ->cascadeOnDelete();
                  
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_loan_request');
    }
};