<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faculty_stats', function (Blueprint $table) {
            if (! Schema::hasColumn('faculty_stats', 'overlay_opacity')) {
                // Ketebalan lapisan warna tema di atas foto background (0 = foto polos, 100 = warna penuh)
                $table->unsignedTinyInteger('overlay_opacity')->default(75);
            }
        });
    }

    public function down(): void
    {
        Schema::table('faculty_stats', function (Blueprint $table) {
            if (Schema::hasColumn('faculty_stats', 'overlay_opacity')) {
                $table->dropColumn('overlay_opacity');
            }
        });
    }
};
