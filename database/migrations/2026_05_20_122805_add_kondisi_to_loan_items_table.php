<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('loan_items', function (Blueprint $table) {
            $table->integer('qty_baik')->default(0)->after('qty');
            $table->integer('qty_rusak')->default(0)->after('qty_baik');
            $table->integer('qty_hilang')->default(0)->after('qty_rusak');
        });
    }
    public function down(): void
    {
        Schema::table('loan_items', function (Blueprint $table) {
            $table->dropColumn(['qty_baik', 'qty_rusak', 'qty_hilang']);
        });
    }
};
