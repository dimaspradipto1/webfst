<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('navbar_settings') && Schema::hasColumn('navbar_settings', 'menu_fakultas_label')) {
            DB::table('navbar_settings')->where('menu_fakultas_label', 'Fakultas')->update(['menu_fakultas_label' => 'Program Studi']);
        }
    }

    public function down(): void
    {
    }
};
