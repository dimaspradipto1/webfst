<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('theme_settings', 'hero_slider_effect')) {
                $table->string('hero_slider_effect', 30)->default('fade');
            }
            if (! Schema::hasColumn('theme_settings', 'hero_slider_interval')) {
                $table->unsignedInteger('hero_slider_interval')->default(5000);
            }
            if (! Schema::hasColumn('theme_settings', 'hero_slider_speed')) {
                $table->unsignedInteger('hero_slider_speed')->default(900);
            }
        });
    }

    public function down(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            foreach (['hero_slider_effect', 'hero_slider_interval', 'hero_slider_speed'] as $col) {
                if (Schema::hasColumn('theme_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
