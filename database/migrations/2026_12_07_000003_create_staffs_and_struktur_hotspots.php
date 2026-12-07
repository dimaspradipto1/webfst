<?php

use Database\Seeders\StaffSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staffs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('jabatan')->nullable();
            $table->string('unit')->nullable();
            $table->string('foto')->nullable();
            $table->string('email')->nullable();
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        if (Schema::hasTable('struktur_organisasis') && ! Schema::hasColumn('struktur_organisasis', 'hotspots')) {
            Schema::table('struktur_organisasis', function (Blueprint $table) {
                $table->json('hotspots')->nullable();
            });
        }

        (new StaffSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('staffs');
        if (Schema::hasColumn('struktur_organisasis', 'hotspots')) {
            Schema::table('struktur_organisasis', fn (Blueprint $t) => $t->dropColumn('hotspots'));
        }
    }
};
