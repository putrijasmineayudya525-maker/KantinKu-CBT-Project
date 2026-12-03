<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->foreignId('kategori_id')
                ->nullable()
                ->after('kategori')
                ->constrained('kategoris')
                ->nullOnDelete();
        });

        // Buat kategori Makanan dan Minuman
        $makananId = DB::table('kategoris')->insertGetId([
            'nama_kategori' => 'Makanan',
            'deskripsi' => 'Menu makanan kantin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $minumanId = DB::table('kategoris')->insertGetId([
            'nama_kategori' => 'Minuman',
            'deskripsi' => 'Menu minuman kantin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Hubungkan menu lama dengan kategori baru
        DB::table('menus')
            ->where('kategori', 'Makanan')
            ->update(['kategori_id' => $makananId]);

        DB::table('menus')
            ->where('kategori', 'Minuman')
            ->update(['kategori_id' => $minumanId]);
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_id');
        });
    }
};
