<?php

use Database\Seeders\PimpinanSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pimpinans', function (Blueprint $table) {
            $table->id();
            $table->string('kelompok', 30)->default('fakultas'); // universitas | fakultas | prodi
            $table->string('nama');
            $table->string('slug')->unique();
            $table->text('jabatan')->nullable();
            $table->string('unit')->nullable();
            $table->string('foto')->nullable();
            $table->longText('profil')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        (new PimpinanSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('pimpinans');
    }
};
