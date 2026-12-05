<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('prestasis', 'link_sosmed')) {
            Schema::table('prestasis', function (Blueprint $table) {
                $table->string('link_sosmed', 500)->nullable()->after('penyelenggara');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('prestasis', 'link_sosmed')) {
            Schema::table('prestasis', function (Blueprint $table) {
                $table->dropColumn('link_sosmed');
            });
        }
    }
};
