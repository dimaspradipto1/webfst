<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            if (! Schema::hasColumn('layanans', 'profil_lulusan')) {
                $table->longText('profil_lulusan')->nullable()->after('tujuan');
            }
            if (! Schema::hasColumn('layanans', 'akreditasi_link')) {
                $table->string('akreditasi_link')->nullable()->after('akreditasi_sk');
            }
            if (! Schema::hasColumn('layanans', 'konsentrasi')) {
                $table->longText('konsentrasi')->nullable()->after('masa_studi');
            }
            if (! Schema::hasColumn('layanans', 'kontak_email')) {
                $table->string('kontak_email')->nullable()->after('info_kontak_deskripsi');
            }
            if (! Schema::hasColumn('layanans', 'kontak_telepon')) {
                $table->string('kontak_telepon')->nullable()->after('kontak_email');
            }
            if (! Schema::hasColumn('layanans', 'cta_deskripsi')) {
                $table->text('cta_deskripsi')->nullable()->after('cta_judul');
            }
        });
    }

    public function down(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            foreach (['profil_lulusan', 'akreditasi_link', 'konsentrasi', 'kontak_email', 'kontak_telepon', 'cta_deskripsi'] as $col) {
                if (Schema::hasColumn('layanans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
