<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Kategori "Lainnya": keterangan kategori yang diketik pelapor. Hanya menambah kolom. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sarans') && ! Schema::hasColumn('sarans', 'kategori_lain')) {
            Schema::table('sarans', function (Blueprint $t) {
                $t->string('kategori_lain', 60)->nullable()->after('kategori');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('sarans', 'kategori_lain')) {
            Schema::table('sarans', fn (Blueprint $t) => $t->dropColumn('kategori_lain'));
        }
    }
};
