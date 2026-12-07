<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('kalender_akademiks', 'bulan_genap')) {
            Schema::table('kalender_akademiks', function (Blueprint $table) {
                // Bulan awal Semester Genap (kosong = 6 bulan setelah awal Semester Gasal)
                $table->unsignedTinyInteger('bulan_genap')->nullable()->after('bulan_mulai');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kalender_akademiks', 'bulan_genap')) {
            Schema::table('kalender_akademiks', fn (Blueprint $t) => $t->dropColumn('bulan_genap'));
        }
    }
};
