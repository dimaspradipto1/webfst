<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('organisasi_mahasiswa_settings', 'terminal_host')) {
            DB::table('organisasi_mahasiswa_settings')
                ->where(function ($q) {
                    $q->where('terminal_host', 'ormawa@fst-uis')->orWhereNull('terminal_host');
                })
                ->update(['terminal_host' => 'prestasi@fst-uis']);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('organisasi_mahasiswa_settings', 'terminal_host')) {
            DB::table('organisasi_mahasiswa_settings')
                ->where('terminal_host', 'prestasi@fst-uis')
                ->update(['terminal_host' => 'ormawa@fst-uis']);
        }
    }
};
