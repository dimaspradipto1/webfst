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
        Schema::create('sambutan_dekans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_dekan')->nullable();
            $table->string('jabatan_dekan')->nullable()->default('Dekan Fakultas Sains dan Teknologi UIS');
            $table->string('foto_dekan')->nullable();
            $table->text('kutipan_singkat')->nullable();
            $table->longText('sambutan_dekan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sambutan_dekans');
    }
};
