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
    Schema::table('books', function (Blueprint $table) {
        $table->text('ringkasan')->nullable()->after('penulis');
        $table->string('kategori')->nullable()->after('ringkasan');
        $table->dropColumn('penerbit');
    });
}

public function down(): void
{
    Schema::table('books', function (Blueprint $table) {
        $table->string('penerbit')->nullable()->after('penulis');
        $table->dropColumn(['ringkasan', 'kategori']);
    });
}
};
