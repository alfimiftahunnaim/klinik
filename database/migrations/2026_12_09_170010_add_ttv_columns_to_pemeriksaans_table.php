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
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->string('tekanan_darah')->nullable()->after('waktu_pemeriksaan');
            $table->decimal('suhu_tubuh', 4, 1)->nullable()->after('tekanan_darah');
            $table->integer('nadi')->nullable()->after('suhu_tubuh');
            $table->decimal('berat_badan', 5, 2)->nullable()->after('nadi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->dropColumn(['tekanan_darah', 'suhu_tubuh', 'nadi', 'berat_badan']);
        });
    }
};
