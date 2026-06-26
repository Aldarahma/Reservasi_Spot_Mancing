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
        Schema::create('spots', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lapak');
            $table->text('deskripsi')->nullable();
            $table->integer('kapasitas_maksimal')->default(1);
            $table->integer('harga_dasar_per_orang')->default(0);
            $table->enum('status', ['tersedia', 'perbaikan'])->default('tersedia');
            $table->string('foto_lapak')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spots');
    }
};
