<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('setoran_sampah', function (Blueprint $table) {
            // Menambahkan kolom status dengan nilai bawaan 'pending'
            $table->string('status')->default('pending')->after('total_harga');
        });
    }

    public function down(): void
    {
        Schema::table('setoran_sampah', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};