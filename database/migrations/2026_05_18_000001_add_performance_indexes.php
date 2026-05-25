<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->addIndex('books', 'kategori', 'books_kategori_index');
        $this->addIndex('books', 'created_at', 'books_created_at_index');
        $this->addIndex('genres', 'created_at', 'genres_created_at_index');
        $this->addIndex('loans', 'status', 'loans_status_index');
        $this->addIndex('loans', 'return_status', 'loans_return_status_index');
        $this->addIndex('loans', 'tanggal_pinjam', 'loans_tanggal_pinjam_index');
        $this->addIndex('loans', 'created_at', 'loans_created_at_index');
        $this->addIndex('reviews', 'rating', 'reviews_rating_index');
        $this->addIndex('reviews', 'created_at', 'reviews_created_at_index');
        $this->addIndex('users', 'role', 'users_role_index');
        $this->addIndex('users', 'alamat', 'users_alamat_index');
        $this->addIndex('users', 'created_at', 'users_created_at_index');
    }

    public function down(): void
    {
        $this->dropIndex('users', 'users_role_index');
        $this->dropIndex('users', 'users_alamat_index');
        $this->dropIndex('users', 'users_created_at_index');
        $this->dropIndex('reviews', 'reviews_rating_index');
        $this->dropIndex('reviews', 'reviews_created_at_index');
        $this->dropIndex('loans', 'loans_status_index');
        $this->dropIndex('loans', 'loans_return_status_index');
        $this->dropIndex('loans', 'loans_tanggal_pinjam_index');
        $this->dropIndex('loans', 'loans_created_at_index');
        $this->dropIndex('genres', 'genres_created_at_index');
        $this->dropIndex('books', 'books_kategori_index');
        $this->dropIndex('books', 'books_created_at_index');
    }

    private function addIndex(string $tableName, string $column, string $indexName): void
    {
        if ($this->indexExists($tableName, $indexName)) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($column, $indexName) {
            $table->index($column, $indexName);
        });
    }

    private function dropIndex(string $tableName, string $indexName): void
    {
        if (! $this->indexExists($tableName, $indexName)) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($indexName) {
            $table->dropIndex($indexName);
        });
    }

    private function indexExists(string $tableName, string $indexName): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', $tableName)
            ->where('index_name', $indexName)
            ->exists();
    }
};
