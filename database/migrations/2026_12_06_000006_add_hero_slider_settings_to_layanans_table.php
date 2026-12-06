<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            if (! Schema::hasColumn('layanans', 'hero_effect')) {
                $table->string('hero_effect', 30)->nullable()->after('hero_banners');
            }
            if (! Schema::hasColumn('layanans', 'hero_interval')) {
                $table->unsignedInteger('hero_interval')->nullable()->after('hero_effect');
            }
            if (! Schema::hasColumn('layanans', 'hero_speed')) {
                $table->unsignedInteger('hero_speed')->nullable()->after('hero_interval');
            }
        });
    }

    public function down(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            foreach (['hero_effect', 'hero_interval', 'hero_speed'] as $col) {
                if (Schema::hasColumn('layanans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
