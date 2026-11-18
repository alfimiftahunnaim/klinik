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
        Schema::create('katalog_tindakans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tindakan')->unique();
            $table->string('nama_tindakan');
            $table->decimal('tarif', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('katalog_tindakans');
    }
};
