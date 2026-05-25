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
        Schema::table('loans', function (Blueprint $table) {
            $table->date('tanggal_dikembalikan')->nullable()->after('tanggal_pengembalian');
            $table->text('catatan_pengembalian')->nullable()->after('tanggal_dikembalikan');
            $table->boolean('buku_rusak')->default(false)->after('catatan_pengembalian');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn([
                'tanggal_dikembalikan',
                'catatan_pengembalian',
                'buku_rusak'
            ]);
        });
    }
};
