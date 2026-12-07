<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Agenda extends Model
{
    protected $table = 'agendas';

    /** Agenda dicatat dalam waktu lokal Batam. */
    public const TZ = 'Asia/Jakarta';

    public const KATEGORI = [
        'Akademik' => 'bi-mortarboard',
        'Seminar & Workshop' => 'bi-easel',
        'Kemahasiswaan' => 'bi-people',
        'Rapat & Pertemuan' => 'bi-chat-square-text',
        'Wisuda & Seremonial' => 'bi-stars',
        'Lainnya' => 'bi-calendar-event',
    ];

    public const MODE = [
        'luring' => ['Luring (Tatap Muka)', 'bi-geo-alt'],
        'daring' => ['Daring (Online)', 'bi-camera-video'],
        'hybrid' => ['Hybrid', 'bi-broadcast'],
    ];

    protected $fillable = [
        'judul', 'slug', 'kategori', 'ringkasan', 'deskripsi', 'tanggal_mulai', 'tanggal_selesai',
        'waktu_mulai', 'waktu_selesai', 'mode', 'lokasi', 'link_daring', 'link_pendaftaran',
        'penyelenggara', 'kontak', 'poster', 'is_penting', 'status', 'dilihat', 'user_id',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_penting' => 'boolean',
        'dilihat' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('status', 'terbit');
    }

    /** Belum selesai (mendatang / sedang berlangsung), berdasarkan tanggal lokal. */
    public function scopeBelumSelesai(Builder $q): Builder
    {
        $today = now(self::TZ)->toDateString();

        return $q->where(fn ($w) => $w->whereDate('tanggal_selesai', '>=', $today)
            ->orWhere(fn ($x) => $x->whereNull('tanggal_selesai')->whereDate('tanggal_mulai', '>=', $today)));
    }

    public function scopeSudahSelesai(Builder $q): Builder
    {
        $today = now(self::TZ)->toDateString();

        return $q->where(fn ($w) => $w->whereDate('tanggal_selesai', '<', $today)
            ->orWhere(fn ($x) => $x->whereNull('tanggal_selesai')->whereDate('tanggal_mulai', '<', $today)));
    }

    // ── Waktu ──

    public function mulai(): Carbon
    {
        $t = $this->waktu_mulai ? substr($this->waktu_mulai, 0, 5) : '00:00';

        return Carbon::parse($this->tanggal_mulai->format('Y-m-d').' '.$t, self::TZ);
    }

    public function selesai(): Carbon
    {
        $date = ($this->tanggal_selesai ?? $this->tanggal_mulai)->format('Y-m-d');
        $t = $this->waktu_selesai ? substr($this->waktu_selesai, 0, 5) : '23:59';

        return Carbon::parse($date.' '.$t, self::TZ);
    }

    public function getSehariPenuhAttribute(): bool
    {
        return ! $this->waktu_mulai;
    }

    /** mendatang | berlangsung | selesai */
    public function getStatusWaktuAttribute(): string
    {
        $now = now(self::TZ);

        return $now->lt($this->mulai()) ? 'mendatang' : ($now->gt($this->selesai()) ? 'selesai' : 'berlangsung');
    }

    public function getStatusLabelAttribute(): array
    {
        return match ($this->status_waktu) {
            'mendatang' => ['Akan Datang', 'upcoming'],
            'berlangsung' => ['Sedang Berlangsung', 'live'],
            default => ['Selesai', 'done'],
        };
    }

    /** Contoh: "20 – 31 Juli 2026", "31 Agustus – 05 September 2026", "05 Agustus 2026". */
    public function getRentangTanggalAttribute(): string
    {
        $a = $this->tanggal_mulai;
        $b = $this->tanggal_selesai;
        if (! $b || $b->isSameDay($a)) {
            return $a->translatedFormat('d F Y');
        }
        if ($a->isSameMonth($b)) {
            return $a->format('d').' – '.$b->translatedFormat('d F Y');
        }
        if ($a->isSameYear($b)) {
            return $a->translatedFormat('d F').' – '.$b->translatedFormat('d F Y');
        }

        return $a->translatedFormat('d F Y').' – '.$b->translatedFormat('d F Y');
    }

    /** Contoh: "08.00 – 12.00 WIB" atau null bila sehari penuh. */
    public function getRentangWaktuAttribute(): ?string
    {
        if (! $this->waktu_mulai) {
            return null;
        }
        $f = fn ($t) => str_replace(':', '.', substr($t, 0, 5));

        return $f($this->waktu_mulai).($this->waktu_selesai ? ' – '.$f($this->waktu_selesai) : ' – selesai').' WIB';
    }

    public function getDurasiHariAttribute(): int
    {
        return $this->tanggal_selesai ? $this->tanggal_mulai->diffInDays($this->tanggal_selesai) + 1 : 1;
    }

    public function getIkonAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? 'bi-calendar-event';
    }

    public function getModeLabelAttribute(): array
    {
        return self::MODE[$this->mode] ?? self::MODE['luring'];
    }

    public function getPosterUrlAttribute(): ?string
    {
        return $this->poster ? asset('storage/'.$this->poster) : null;
    }

    public function getCuplikanAttribute(): string
    {
        $text = $this->ringkasan ?: trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $this->deskripsi))));

        return Str::limit($text, 180);
    }

    // ── Kalender ──

    public function googleCalendarUrl(): string
    {
        if ($this->sehari_penuh) {
            $dates = $this->tanggal_mulai->format('Ymd').'/'.($this->tanggal_selesai ?? $this->tanggal_mulai)->copy()->addDay()->format('Ymd');
        } else {
            $dates = $this->mulai()->utc()->format('Ymd\THis\Z').'/'.$this->selesai()->utc()->format('Ymd\THis\Z');
        }

        return 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE',
            'text' => $this->judul,
            'dates' => $dates,
            'details' => trim($this->cuplikan."\n\n".route('homepage.agenda.detail', $this->slug)),
            'location' => $this->lokasi ?: ($this->link_daring ?: ''),
            'ctz' => self::TZ,
        ]);
    }

    public function toIcs(): string
    {
        $esc = fn ($s) => str_replace(["\\", ';', ',', "\r\n", "\n"], ['\\\\', '\;', '\,', '\n', '\n'], (string) $s);
        $lines = [
            'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//FST UIS//Agenda//ID', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:agenda-'.$this->id.'@'.parse_url(config('app.url'), PHP_URL_HOST),
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
        ];
        if ($this->sehari_penuh) {
            $lines[] = 'DTSTART;VALUE=DATE:'.$this->tanggal_mulai->format('Ymd');
            $lines[] = 'DTEND;VALUE=DATE:'.($this->tanggal_selesai ?? $this->tanggal_mulai)->copy()->addDay()->format('Ymd');
        } else {
            $lines[] = 'DTSTART:'.$this->mulai()->utc()->format('Ymd\THis\Z');
            $lines[] = 'DTEND:'.$this->selesai()->utc()->format('Ymd\THis\Z');
        }
        $lines[] = 'SUMMARY:'.$esc($this->judul);
        $lines[] = 'DESCRIPTION:'.$esc($this->cuplikan);
        if ($this->lokasi || $this->link_daring) {
            $lines[] = 'LOCATION:'.$esc($this->lokasi ?: $this->link_daring);
        }
        $lines[] = 'URL:'.route('homepage.agenda.detail', $this->slug);
        $lines[] = 'END:VEVENT';
        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", $lines)."\r\n";
    }

    public static function uniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($judul), 90, '') ?: 'agenda';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
