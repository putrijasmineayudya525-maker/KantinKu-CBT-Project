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
        Schema::create('petugas_p5', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nis', 30)->unique();
            $table->string('rayon', 100);
            $table->string('rombel', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('petugas_p5');
    }
};
