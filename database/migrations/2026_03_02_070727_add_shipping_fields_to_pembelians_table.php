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
        Schema::table('pembelians', function (Blueprint $table) {
            $table->string('nama_penerima')->nullable()->after('status');
            $table->string('telepon')->nullable()->after('nama_penerima');
            $table->text('alamat')->nullable()->after('telepon');
            $table->text('catatan')->nullable()->after('alamat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembelians', function (Blueprint $table) {
            $table->dropColumn(['nama_penerima', 'telepon', 'alamat', 'catatan']);
        });
    }
};
