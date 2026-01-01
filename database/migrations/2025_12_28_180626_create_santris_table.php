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
    Schema::create('santris', function (Blueprint $table) {
        $table->id();
        $table->string('nis')->unique();
        $table->string('nama');
        $table->string('password');
        $table->string('kelas')->nullable();
        
        // Tambahkan kolom baru di sini:
        $table->integer('nilai_rata_rata')->default(0); // Untuk nilai
        $table->integer('poin_pelanggaran')->default(0); // Untuk pelanggaran
        $table->decimal('tagihan_spp', 15, 2)->default(0); // Untuk keuangan (nominal uang)
        $table->string('status_pembayaran')->default('Belum Lunas');
        
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('santris');
    }
};
