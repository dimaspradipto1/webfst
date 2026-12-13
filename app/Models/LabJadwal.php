<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Jadwal praktikum rutin mingguan di sebuah laboratorium (per TA & semester). */
class LabJadwal extends Model
{
    protected $table = 'lab_jadwals';

    public const HARI = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

    protected $fillable = ['sarana_id', 'kalender_akademik_id', 'semester', 'hari', 'jam_mulai', 'jam_selesai', 'mata_kuliah', 'kelas', 'prodi', 'dosen', 'keterangan'];

    protected $casts = ['semester' => 'integer', 'hari' => 'integer'];

    public function sarana(): BelongsTo
    {
        return $this->belongsTo(Sarana::class);
    }

    public function kalender(): BelongsTo
    {
        return $this->belongsTo(KalenderAkademik::class, 'kalender_akademik_id');
    }

    public function getNamaHariAttribute(): string
    {
        return self::HARI[$this->hari] ?? '-';
    }

    /** "08:00 – 10:30" */
    public function getJamAttribute(): string
    {
        return substr($this->jam_mulai, 0, 5) . ' – ' . substr($this->jam_selesai, 0, 5);
    }

    public function getPeriodeAttribute(): string
    {
        return $this->kalender ? 'TA ' . $this->kalender->label . ' · ' . KalenderAkademik::namaSemester($this->semester) : 'Semester ' . KalenderAkademik::namaSemester($this->semester);
    }
}
