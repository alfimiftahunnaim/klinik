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
        Schema::table('obats', function (Blueprint $table) {
            if (Schema::hasColumn('obats', 'satuan')) {
                $table->string('satuan')->default('Strip/Tablet')->change();
            } else {
                $table->string('satuan')->default('Strip/Tablet')->after('nama_obat');
            }

            if (! Schema::hasColumn('obats', 'stok_minimum')) {
                $table->integer('stok_minimum')->default(10)->after('stok');
            }
        });

        Schema::create('stok_obat_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obat_id')->constrained('obats')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tipe'); // masuk / keluar
            $table->integer('jumlah');
            $table->integer('stok_sebelum');
            $table->integer('stok_sesudah');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['obat_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_obat_logs');

        Schema::table('obats', function (Blueprint $table) {
            if (Schema::hasColumn('obats', 'stok_minimum')) {
                $table->dropColumn('stok_minimum');
            }
        });
    }
};
