<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kode memakai kolom `url_struktur`, sedangkan tabel dibuat dengan `url_struktur_organisasi`.
     * Samakan nama kolom tanpa kehilangan data.
     */
    public function up(): void
    {
        if (! Schema::hasTable('struktur_organisasis')) {
            return;
        }

        if (! Schema::hasColumn('struktur_organisasis', 'url_struktur')) {
            Schema::table('struktur_organisasis', function (Blueprint $table) {
                $table->string('url_struktur')->nullable()->after('id');
            });
        }

        if (Schema::hasColumn('struktur_organisasis', 'url_struktur_organisasi')) {
            DB::table('struktur_organisasis')
                ->whereNull('url_struktur')
                ->update(['url_struktur' => DB::raw('url_struktur_organisasi')]);

            Schema::table('struktur_organisasis', function (Blueprint $table) {
                $table->dropColumn('url_struktur_organisasi');
            });
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan: kolom lama tidak dipakai oleh kode.
    }
};
