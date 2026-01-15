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
        Schema::table('relasi_id', function (Blueprint $table) {
            // Drop foreign key first
            $table->dropForeign(['wali_id']);
            
            // Change column to nullable
            $table->foreignId('wali_id')->nullable()->change();
            
            // Re-add foreign key
            $table->foreign('wali_id')->references('id')->on('wali_murid')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('relasi_id', function (Blueprint $table) {
            // Drop foreign key
            $table->dropForeign(['wali_id']);
            
            // Change column back to not nullable
            $table->foreignId('wali_id')->nullable(false)->change();
            
            // Re-add foreign key
            $table->foreign('wali_id')->references('id')->on('wali_murid')->onDelete('cascade');
        });
    }
};
