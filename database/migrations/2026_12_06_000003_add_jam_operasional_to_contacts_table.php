<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('contacts', 'jam_operasional')) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->text('jam_operasional')->nullable()->after('alamat');
            });
        }
        // isi awal dari teks jam yang sebelumnya tertulis di footer
        DB::table('contacts')->whereNull('jam_operasional')->update(['jam_operasional' => 'Senin – Sabtu: 08.00 – 17.00 WIB']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('contacts', 'jam_operasional')) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->dropColumn('jam_operasional');
            });
        }
    }
};
