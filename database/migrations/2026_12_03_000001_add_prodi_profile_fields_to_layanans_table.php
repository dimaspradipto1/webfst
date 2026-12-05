<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            if (! Schema::hasColumn('layanans', 'gambar_banner')) {
                $table->string('gambar_banner')->nullable()->after('rincian');
            }
            if (! Schema::hasColumn('layanans', 'layanan_kami')) {
                $table->json('layanan_kami')->nullable()->after('gambar_banner');
            }
            if (! Schema::hasColumn('layanans', 'foto_kaprodi')) {
                $table->string('foto_kaprodi')->nullable()->after('layanan_kami');
            }
            if (! Schema::hasColumn('layanans', 'nama_kaprodi')) {
                $table->string('nama_kaprodi')->nullable()->after('foto_kaprodi');
            }
            if (! Schema::hasColumn('layanans', 'jabatan_kaprodi')) {
                $table->string('jabatan_kaprodi')->nullable()->after('nama_kaprodi');
            }
            if (! Schema::hasColumn('layanans', 'sambutan_kaprodi')) {
                $table->longText('sambutan_kaprodi')->nullable()->after('jabatan_kaprodi');
            }
            if (! Schema::hasColumn('layanans', 'visi')) {
                $table->longText('visi')->nullable()->after('sambutan_kaprodi');
            }
            if (! Schema::hasColumn('layanans', 'misi')) {
                $table->longText('misi')->nullable()->after('visi');
            }
            if (! Schema::hasColumn('layanans', 'tujuan')) {
                $table->longText('tujuan')->nullable()->after('misi');
            }
            if (! Schema::hasColumn('layanans', 'akreditasi_status')) {
                $table->string('akreditasi_status')->nullable()->after('tujuan');
            }
            if (! Schema::hasColumn('layanans', 'akreditasi_sk')) {
                $table->string('akreditasi_sk')->nullable()->after('akreditasi_status');
            }
            if (! Schema::hasColumn('layanans', 'jenjang')) {
                $table->string('jenjang')->nullable()->after('akreditasi_sk');
            }
            if (! Schema::hasColumn('layanans', 'gelar')) {
                $table->string('gelar')->nullable()->after('jenjang');
            }
            if (! Schema::hasColumn('layanans', 'masa_studi')) {
                $table->string('masa_studi')->nullable()->after('gelar');
            }
            if (! Schema::hasColumn('layanans', 'peluang_karir')) {
                $table->longText('peluang_karir')->nullable()->after('masa_studi');
            }
            if (! Schema::hasColumn('layanans', 'info_kontak_deskripsi')) {
                $table->text('info_kontak_deskripsi')->nullable()->after('peluang_karir');
            }
            if (! Schema::hasColumn('layanans', 'link_pendaftaran')) {
                $table->string('link_pendaftaran')->nullable()->after('info_kontak_deskripsi');
            }
            if (! Schema::hasColumn('layanans', 'keunggulan_strip')) {
                $table->json('keunggulan_strip')->nullable()->after('link_pendaftaran');
            }
            if (! Schema::hasColumn('layanans', 'cta_judul')) {
                $table->string('cta_judul')->nullable()->after('keunggulan_strip');
            }
            if (! Schema::hasColumn('layanans', 'cta_button_text')) {
                $table->string('cta_button_text')->nullable()->after('cta_judul');
            }
            if (! Schema::hasColumn('layanans', 'cta_button_url')) {
                $table->string('cta_button_url')->nullable()->after('cta_button_text');
            }
            if (! Schema::hasColumn('layanans', 'fasilitas_judul')) {
                $table->string('fasilitas_judul')->nullable()->after('cta_button_url');
            }
            if (! Schema::hasColumn('layanans', 'fasilitas_deskripsi')) {
                $table->text('fasilitas_deskripsi')->nullable()->after('fasilitas_judul');
            }
            if (! Schema::hasColumn('layanans', 'fasilitas_items')) {
                $table->json('fasilitas_items')->nullable()->after('fasilitas_deskripsi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            $cols = [
                'gambar_banner', 'layanan_kami', 'foto_kaprodi', 'nama_kaprodi',
                'jabatan_kaprodi', 'sambutan_kaprodi', 'visi', 'misi', 'tujuan',
                'akreditasi_status', 'akreditasi_sk', 'jenjang', 'gelar', 'masa_studi',
                'peluang_karir', 'info_kontak_deskripsi', 'link_pendaftaran',
                'keunggulan_strip', 'cta_judul', 'cta_button_text', 'cta_button_url',
                'fasilitas_judul', 'fasilitas_deskripsi', 'fasilitas_items',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('layanans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
