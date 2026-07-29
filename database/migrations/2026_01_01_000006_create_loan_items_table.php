<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_items', function (Blueprint $table) {
            $table->id('loan_item_id'); // Primary Key Baru
            
            $table->foreignId('loan_id')
                  ->constrained('loans', 'loan_id')
                  ->cascadeOnDelete();
                  
            $table->foreignId('book_id')
                  ->constrained('books', 'book_id')
                  ->cascadeOnDelete();
            
            // Kolom-kolom yang tadinya tersebar di banyak migration
            $table->integer('qty')->default(1);
            $table->integer('qty_baik')->default(0);
            $table->integer('qty_rusak')->default(0);
            $table->integer('qty_hilang')->default(0);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_items');
    }
};