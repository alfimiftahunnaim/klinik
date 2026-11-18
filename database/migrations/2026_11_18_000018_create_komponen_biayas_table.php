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
        Schema::create('komponen_biayas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembayaran_id')->constrained('pembayarans')->cascadeOnDelete();
            $table->enum('jenis', ['pendaftaran', 'pemeriksaan', 'tindakan', 'obat']);
            $table->decimal('jumlah', 12, 2);
            $table->decimal('ditanggung_asuransi', 12, 2)->default(0);
            $table->decimal('ditanggung_pasien', 12, 2)->default(0);
            $table->enum('status_bayar', ['belum_lunas', 'lunas'])->default('belum_lunas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komponen_biayas');
    }
};
