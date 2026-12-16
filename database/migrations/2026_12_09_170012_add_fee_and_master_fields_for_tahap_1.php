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
        Schema::table('dokters', function (Blueprint $table) {
            if (! Schema::hasColumn('dokters', 'persentase_fee_dokter')) {
                $table->decimal('persentase_fee_dokter', 5, 2)->default(60.00)->after('no_telepon');
            }
        });

        Schema::table('katalog_tindakans', function (Blueprint $table) {
            if (! Schema::hasColumn('katalog_tindakans', 'aktif')) {
                $table->boolean('aktif')->default(true)->after('tarif');
            }
        });

        Schema::create('pengaturan_kliniks', function (Blueprint $table) {
            $table->id();
            $table->string('kunci')->unique();
            $table->string('nilai');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturan_kliniks');

        Schema::table('katalog_tindakans', function (Blueprint $table) {
            if (Schema::hasColumn('katalog_tindakans', 'aktif')) {
                $table->dropColumn('aktif');
            }
        });

        Schema::table('dokters', function (Blueprint $table) {
            if (Schema::hasColumn('dokters', 'persentase_fee_dokter')) {
                $table->dropColumn('persentase_fee_dokter');
            }
        });
    }
};
