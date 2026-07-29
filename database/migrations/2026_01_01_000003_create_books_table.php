<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id('book_id'); // <--- Diubah
            $table->string('judul');
            $table->string('penulis');
            
            // Menentukan Foreign Key dengan kolom referensi yang jelas
            $table->foreignId('category_id')
                  ->constrained('categories', 'category_id') // Merujuk ke table categories, kolom category_id
                  ->cascadeOnDelete();
            
            $table->integer('jumlah_total');
            $table->integer('jumlah_dipinjam')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};