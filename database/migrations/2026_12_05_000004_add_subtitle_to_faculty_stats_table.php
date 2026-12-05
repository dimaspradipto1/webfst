<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faculty_stats', function (Blueprint $table) {
            if (! Schema::hasColumn('faculty_stats', 'subtitle')) {
                $table->string('subtitle', 300)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('faculty_stats', function (Blueprint $table) {
            if (Schema::hasColumn('faculty_stats', 'subtitle')) {
                $table->dropColumn('subtitle');
            }
        });
    }
};
