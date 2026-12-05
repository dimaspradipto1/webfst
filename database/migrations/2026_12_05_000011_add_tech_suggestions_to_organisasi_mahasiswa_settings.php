<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('organisasi_mahasiswa_settings') && ! Schema::hasColumn('organisasi_mahasiswa_settings', 'tech_suggestions')) {
            Schema::table('organisasi_mahasiswa_settings', function (Blueprint $table) {
                $table->text('tech_suggestions')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('organisasi_mahasiswa_settings', 'tech_suggestions')) {
            Schema::table('organisasi_mahasiswa_settings', function (Blueprint $table) {
                $table->dropColumn('tech_suggestions');
            });
        }
    }
};
