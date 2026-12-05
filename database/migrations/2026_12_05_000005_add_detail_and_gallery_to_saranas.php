<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('saranas', function (Blueprint $table) {
            if (! Schema::hasColumn('saranas', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('nama');
            }
            if (! Schema::hasColumn('saranas', 'konten')) {
                $table->longText('konten')->nullable()->after('deskripsi');
            }
        });

        if (! Schema::hasTable('sarana_images')) {
            Schema::create('sarana_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sarana_id')->constrained('saranas')->cascadeOnDelete();
                $table->string('path');
                $table->string('caption', 200)->nullable();
                $table->unsignedSmallInteger('urutan')->default(0);
                $table->timestamps();
            });
        }

        // Isi slug untuk data yang sudah ada
        foreach (DB::table('saranas')->whereNull('slug')->get(['id', 'nama']) as $row) {
            $base = Str::slug($row->nama) ?: 'fasilitas';
            $slug = $base;
            $i = 2;
            while (DB::table('saranas')->where('slug', $slug)->where('id', '!=', $row->id)->exists()) {
                $slug = $base.'-'.$i++;
            }
            DB::table('saranas')->where('id', $row->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sarana_images');
        Schema::table('saranas', function (Blueprint $table) {
            if (Schema::hasColumn('saranas', 'slug')) {
                $table->dropUnique(['slug']);
                $table->dropColumn('slug');
            }
            if (Schema::hasColumn('saranas', 'konten')) {
                $table->dropColumn('konten');
            }
        });
    }
};
