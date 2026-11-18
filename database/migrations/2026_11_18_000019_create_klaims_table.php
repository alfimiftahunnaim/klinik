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
        Schema::create('klaims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembayaran_id')->constrained('pembayarans')->cascadeOnDelete();
            $table->foreignId('perusahaan_asuransi_id')->constrained('perusahaan_asuransis')->cascadeOnDelete();
            $table->enum('prioritas', ['1', '2'])->default('1');
            $table->decimal('jumlah_diajukan', 12, 2);
            $table->decimal('jumlah_disetujui', 12, 2)->default(0);
            $table->enum('status', ['diajukan', 'disetujui', 'sebagian', 'ditolak'])->default('diajukan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('klaims');
    }
};
