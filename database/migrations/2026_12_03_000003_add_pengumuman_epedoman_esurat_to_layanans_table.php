<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            if (! Schema::hasColumn('layanans', 'pengumuman_items')) {
                $table->json('pengumuman_items')->nullable()->after('profil_lulusan');
            }
            if (! Schema::hasColumn('layanans', 'epedoman_items')) {
                $table->json('epedoman_items')->nullable()->after('pengumuman_items');
            }
            if (! Schema::hasColumn('layanans', 'esurat_judul')) {
                $table->string('esurat_judul')->nullable()->after('epedoman_items');
            }
            if (! Schema::hasColumn('layanans', 'esurat_deskripsi')) {
                $table->text('esurat_deskripsi')->nullable()->after('esurat_judul');
            }
            if (! Schema::hasColumn('layanans', 'esurat_button_text')) {
                $table->string('esurat_button_text')->nullable()->after('esurat_deskripsi');
            }
            if (! Schema::hasColumn('layanans', 'esurat_url')) {
                $table->string('esurat_url')->nullable()->after('esurat_button_text');
            }
        });
    }

    public function down(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            foreach (['pengumuman_items', 'epedoman_items', 'esurat_judul', 'esurat_deskripsi', 'esurat_button_text', 'esurat_url'] as $col) {
                if (Schema::hasColumn('layanans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
