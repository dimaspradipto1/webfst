<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Banner hero berjalan ke samping (slide), bukan zoom/fade. */
    public function up(): void
    {
        if (Schema::hasTable('theme_settings') && Schema::hasColumn('theme_settings', 'hero_slider_effect')) {
            DB::table('theme_settings')->update(['hero_slider_effect' => 'slide']);
        }
    }

    public function down(): void
    {
        //
    }
};
