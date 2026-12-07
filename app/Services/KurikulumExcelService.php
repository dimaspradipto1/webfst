<?php

namespace App\Services;

use App\Models\Kurikulum;
use App\Models\Layanan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KurikulumExcelService
{
    public const SHEET_DATA = 'Data Kurikulum';

    private const MAROON = '9F1521';

    private const YELLOW = 'FED802';

    /** Kolom template: [judul, lebar, wajib] */
    private const COLUMNS = [
        'A' => ['Program Studi', 30, true],
        'B' => ['Semester', 11, true],
        'C' => ['Kode MK', 15, true],
        'D' => ['Nama Matakuliah', 42, true],
        'E' => ['SKS', 8, true],
        'F' => ['Kategori', 13, true],
        'G' => ['Link RPS (Google Drive)', 46, false],
        'H' => ['Deskripsi Singkat', 40, false],
        'I' => ['Status', 12, false],
    ];

    private const MAX_ROWS = 1000;

    public function downloadTemplate(): StreamedResponse
    {
        $prodis = $this->prodis()->pluck('judul')->all() ?: ['Teknik Informatika'];

        $book = new Spreadsheet;
        $book->getProperties()->setCreator('FST UIS')->setTitle('Template Import Kurikulum');

        // ── Sheet 1: Data (diisi pengguna) ──
        $data = $book->getActiveSheet()->setTitle(self::SHEET_DATA);
        $this->header($data);
        $last = self::MAX_ROWS + 1;
        $data->getStyle("A2:I{$last}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E4E7EC']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $data->getStyle("B2:B{$last}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $data->getStyle("E2:F{$last}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $data->getStyle("I2:I{$last}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $data->getStyle("C2:C{$last}")->getNumberFormat()->setFormatCode('@'); // kode MK sebagai teks
        $data->freezePane('A2');

        // ── Sheet referensi (tersembunyi) untuk dropdown ──
        $ref = $book->createSheet()->setTitle('Referensi');
        foreach ($prodis as $i => $p) {
            $ref->setCellValue('A'.($i + 1), $p);
        }
        $ref->setSheetState(Worksheet::SHEETSTATE_HIDDEN);

        $this->dropdown($data, "A2:A{$last}", "'Referensi'!\$A\$1:\$A\$".count($prodis), 'Program Studi', 'Pilih program studi dari daftar.');
        $this->dropdown($data, "B2:B{$last}", '"1,2,3,4,5,6,7,8"', 'Semester', 'Pilih semester 1 sampai 8.');
        $this->dropdown($data, "F2:F{$last}", '"Wajib,Pilihan"', 'Kategori', 'Pilih Wajib atau Pilihan.');
        $this->dropdown($data, "I2:I{$last}", '"Aktif,Nonaktif"', 'Status', 'Kosongkan = Aktif.', false);

        $sks = $data->getCell('E2')->getDataValidation();
        $sks->setType(DataValidation::TYPE_WHOLE)->setOperator(DataValidation::OPERATOR_BETWEEN)
            ->setFormula1('1')->setFormula2('12')->setAllowBlank(false)
            ->setShowErrorMessage(true)->setErrorTitle('SKS tidak valid')->setError('Isi angka SKS 1 sampai 12.')
            ->setShowInputMessage(true)->setPromptTitle('SKS')->setPrompt('Angka 1 – 12.');
        $data->setDataValidation("E2:E{$last}", $sks);

        $link = $data->getCell('G2')->getDataValidation();
        $link->setType(DataValidation::TYPE_CUSTOM)->setFormula1('LEFT(G2,4)="http"')->setAllowBlank(true)
            ->setShowErrorMessage(true)->setErrorTitle('Link tidak valid')->setError('Tempel link lengkap Google Drive, diawali https://')
            ->setShowInputMessage(true)->setPromptTitle('Link RPS')->setPrompt('Opsional. Tempel link Google Drive (akses: Siapa saja yang memiliki link).');
        $data->setDataValidation("G2:G{$last}", $link);

        // ── Sheet 2: Petunjuk ──
        $help = $book->createSheet()->setTitle('Petunjuk');
        $help->getColumnDimension('A')->setWidth(4);
        $help->getColumnDimension('B')->setWidth(26);
        $help->getColumnDimension('C')->setWidth(90);
        $help->setCellValue('B1', 'PETUNJUK IMPORT KURIKULUM — FAKULTAS SAINS DAN TEKNOLOGI');
        $help->mergeCells('B1:C1');
        $help->getStyle('B1')->applyFromArray(['font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::MAROON]]]);
        $help->getRowDimension(1)->setRowHeight(30);

        $rows = [
            ['Langkah', ''],
            ['1', 'Isi data pada sheet "'.self::SHEET_DATA.'" mulai baris ke-2. Jangan mengubah, menghapus, atau memindah baris judul (baris 1).'],
            ['2', 'Gunakan dropdown yang tersedia untuk Program Studi, Semester, Kategori, dan Status agar tidak salah ketik.'],
            ['3', 'Simpan file (.xlsx), lalu unggah melalui tombol "Import Excel" di menu Kurikulum.'],
            ['', ''],
            ['Kolom', 'Keterangan'],
            ['Program Studi *', 'Wajib. Pilih dari daftar: '.implode(', ', $prodis).'.'],
            ['Semester *', 'Wajib. Angka 1 – 8.'],
            ['Kode MK *', 'Wajib. Contoh: TIF101. Kode yang sudah ada pada prodi yang sama akan DIPERBARUI (tidak dobel).'],
            ['Nama Matakuliah *', 'Wajib. Contoh: Algoritma dan Pemrograman.'],
            ['SKS *', 'Wajib. Angka 1 – 12.'],
            ['Kategori *', 'Wajib. Wajib atau Pilihan.'],
            ['Link RPS (Google Drive)', 'Opsional. Tempel link Google Drive dokumen RPS. Pastikan akses berbagi: "Siapa saja yang memiliki link" agar mahasiswa bisa membukanya.'],
            ['Deskripsi Singkat', 'Opsional. Ringkasan isi matakuliah.'],
            ['Status', 'Opsional. Aktif (tampil di website) atau Nonaktif. Kosong = Aktif.'],
            ['', ''],
            ['Catatan', 'Baris yang tidak valid akan dilewati dan dilaporkan nomor barisnya setelah import; baris lain tetap tersimpan.'],
            ['', 'Lihat sheet "Contoh" untuk contoh pengisian. Sheet Contoh TIDAK ikut diimpor.'],
        ];
        foreach ($rows as $i => [$b, $c]) {
            $r = $i + 3;
            $help->setCellValue("B{$r}", $b);
            $help->setCellValue("C{$r}", $c);
            $help->getStyle("C{$r}")->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_TOP);
            $help->getStyle("B{$r}")->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
            if (in_array($b, ['Langkah', 'Kolom', 'Catatan'], true)) {
                $help->getStyle("B{$r}:C{$r}")->applyFromArray(['font' => ['bold' => true, 'color' => ['rgb' => '3B0A0F']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::YELLOW]]]);
            } elseif (str_ends_with($b, '*')) {
                $help->getStyle("B{$r}")->getFont()->setBold(true)->getColor()->setRGB(self::MAROON);
            } else {
                $help->getStyle("B{$r}")->getFont()->setBold(true);
            }
        }

        // ── Sheet 3: Contoh ──
        $ex = $book->createSheet()->setTitle('Contoh');
        $this->header($ex);
        $p1 = $prodis[0];
        $p2 = $prodis[1] ?? $prodis[0];
        $samples = [
            [$p1, 1, 'TIF101', 'Algoritma dan Pemrograman', 3, 'Wajib', 'https://drive.google.com/file/d/CONTOH-ID/view', 'Dasar logika, algoritma, dan pemrograman terstruktur.', 'Aktif'],
            [$p1, 1, 'TIF102', 'Matematika Diskrit', 3, 'Wajib', '', '', 'Aktif'],
            [$p1, 5, 'TIF305', 'Kecerdasan Buatan', 3, 'Pilihan', 'https://drive.google.com/file/d/CONTOH-ID/view', '', 'Aktif'],
            [$p2, 2, 'SIF201', 'Basis Data', 3, 'Wajib', '', 'Perancangan dan implementasi basis data relasional.', 'Nonaktif'],
        ];
        foreach ($samples as $i => $row) {
            $r = $i + 2;
            foreach (array_keys(self::COLUMNS) as $c => $col) {
                $ex->setCellValueExplicit($col.$r, $row[$c], is_int($row[$c]) ? \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC : \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            }
        }
        $ex->getStyle('A2:I'.(count($samples) + 1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E4E7EC']]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF8D6']],
        ]);
        $ex->getStyle('B2:B9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ex->getStyle('E2:F9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ex->setCellValue('A'.(count($samples) + 3), 'Ini hanya contoh — isi data asli pada sheet "'.self::SHEET_DATA.'".');
        $ex->getStyle('A'.(count($samples) + 3))->getFont()->setItalic(true)->getColor()->setRGB(self::MAROON);

        $book->setActiveSheetIndex(0);

        return response()->streamDownload(function () use ($book) {
            (new Xlsx($book))->save('php://output');
        }, 'Template_Import_Kurikulum_FST.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * @return array{created: int, updated: int, skipped: int, errors: array<int, string>, warnings: array<int, string>}
     */
    public function import(UploadedFile $file): array
    {
        $reader = IOFactory::createReaderForFile($file->getRealPath());
        $reader->setReadDataOnly(true);
        $book = $reader->load($file->getRealPath());
        $sheet = $book->getSheetByName(self::SHEET_DATA) ?? $book->getSheet(0);
        $rows = $sheet->toArray(null, true, false, true);

        $report = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => [], 'warnings' => []];
        if (! $rows) {
            return $report;
        }

        // cocokkan kolom berdasarkan judul (urutan boleh berbeda)
        $map = $this->mapHeader(array_shift($rows));
        foreach (['prodi', 'semester', 'kode', 'nama', 'sks', 'kategori'] as $need) {
            if (! isset($map[$need])) {
                throw new \RuntimeException('Format file tidak sesuai template: kolom "'.$this->label($need).'" tidak ditemukan. Silakan unduh template terbaru.');
            }
        }

        $prodis = $this->prodis();
        $cell = fn (array $row, string $key) => isset($map[$key]) ? trim((string) ($row[$map[$key]] ?? '')) : '';

        DB::transaction(function () use ($rows, $cell, $prodis, &$report) {
            $line = 1;
            foreach ($rows as $row) {
                $line++;
                if (implode('', array_map(fn ($v) => trim((string) $v), $row)) === '') {
                    continue; // baris kosong
                }

                $errs = [];
                $prodi = $this->findProdi($cell($row, 'prodi'), $prodis);
                if (! $prodi) {
                    $errs[] = $cell($row, 'prodi') === '' ? 'Program Studi kosong' : 'Program Studi "'.$cell($row, 'prodi').'" tidak dikenal';
                }
                $semester = $this->semester($cell($row, 'semester'));
                if (! $semester) {
                    $errs[] = 'Semester harus 1 – 8';
                }
                $kode = Str::upper(preg_replace('/\s+/', '', $cell($row, 'kode')));
                if ($kode === '' || strlen($kode) > 50) {
                    $errs[] = 'Kode MK kosong / terlalu panjang';
                }
                $nama = preg_replace('/\s+/u', ' ', $cell($row, 'nama'));
                if ($nama === '' || mb_strlen($nama) > 255) {
                    $errs[] = 'Nama Matakuliah kosong / terlalu panjang';
                }
                $sksRaw = $cell($row, 'sks');
                $sks = ctype_digit($sksRaw) ? (int) $sksRaw : (is_numeric($sksRaw) && floor((float) $sksRaw) == $sksRaw ? (int) $sksRaw : 0);
                if ($sks < 1 || $sks > 12) {
                    $errs[] = 'SKS harus angka 1 – 12';
                }
                $kategori = $this->kategori($cell($row, 'kategori'));
                if (! $kategori) {
                    $errs[] = 'Kategori harus Wajib / Pilihan';
                }

                if ($errs) {
                    $report['skipped']++;
                    $report['errors'][] = "Baris {$line}: ".implode('; ', $errs).'.';

                    continue;
                }

                $link = $cell($row, 'link');
                if ($link !== '' && ! preg_match('#^https?://\S+$#i', $link)) {
                    $report['warnings'][] = "Baris {$line}: Link RPS tidak valid (harus diawali https://), link dikosongkan.";
                    $link = '';
                }
                $status = Str::lower($cell($row, 'status'));

                $data = [
                    'prodi_nama' => $prodi->judul,
                    'semester' => $semester,
                    'nama_mk' => $nama,
                    'sks' => $sks,
                    'kategori' => $kategori,
                    'deskripsi' => $cell($row, 'deskripsi') ?: null,
                    'is_active' => ! in_array($status, ['nonaktif', 'tidak aktif', 'non aktif', '0', 'tidak'], true),
                ];
                if ($link !== '') {
                    $data['link_rps'] = Str::limit($link, 500, '');
                }

                $existing = Kurikulum::where('layanan_id', $prodi->id)->whereRaw('UPPER(kode_mk) = ?', [$kode])->first();
                if ($existing) {
                    if ($link !== '' && $existing->file_rps) {
                        Storage::disk('public')->delete($existing->file_rps);
                        $data['file_rps'] = null; // RPS beralih ke link Drive
                    }
                    $existing->update($data);
                    $report['updated']++;
                } else {
                    $urutan = (int) Kurikulum::where('layanan_id', $prodi->id)->where('semester', $semester)->max('urutan') + 1;
                    Kurikulum::create($data + ['layanan_id' => $prodi->id, 'kode_mk' => $kode, 'urutan' => $urutan]);
                    $report['created']++;
                }
            }
        });

        return $report;
    }

    private function header(Worksheet $sheet): void
    {
        foreach (self::COLUMNS as $col => [$title, $width, $required]) {
            $sheet->setCellValue($col.'1', $title.($required ? ' *' : ''));
            $sheet->getColumnDimension($col)->setWidth($width);
        }
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::MAROON]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '6D0D16']]],
        ]);
        $sheet->getStyle('G1:I1')->getFill()->getStartColor()->setRGB('7A0F19'); // kolom opsional
        $sheet->getRowDimension(1)->setRowHeight(30);
    }

    private function dropdown(Worksheet $sheet, string $range, string $formula, string $title, string $prompt, bool $required = true): void
    {
        $first = strtok($range, ':');
        $v = $sheet->getCell($first)->getDataValidation();
        $v->setType(DataValidation::TYPE_LIST)->setFormula1($formula)->setShowDropDown(true)
            ->setAllowBlank(! $required)->setShowErrorMessage(true)->setErrorStyle(DataValidation::STYLE_STOP)
            ->setErrorTitle($title.' tidak valid')->setError('Pilih salah satu nilai dari daftar dropdown.')
            ->setShowInputMessage(true)->setPromptTitle($title)->setPrompt($prompt);
        $sheet->setDataValidation($range, $v);
    }

    /**
     * @param  array<string, mixed>  $head
     * @return array<string, string>
     */
    private function mapHeader(array $head): array
    {
        $map = [];
        foreach ($head as $col => $title) {
            $t = Str::lower(trim(str_replace('*', '', (string) $title)));
            $key = match (true) {
                str_contains($t, 'prodi') || str_contains($t, 'program studi') => 'prodi',
                str_contains($t, 'semester') => 'semester',
                str_contains($t, 'kode') => 'kode',
                str_contains($t, 'nama') => 'nama',
                $t === 'sks' || str_starts_with($t, 'sks') => 'sks',
                str_contains($t, 'kategori') || str_contains($t, 'jenis') => 'kategori',
                str_contains($t, 'rps') || str_contains($t, 'link') => 'link',
                str_contains($t, 'deskripsi') => 'deskripsi',
                str_contains($t, 'status') => 'status',
                default => null,
            };
            if ($key && ! isset($map[$key])) {
                $map[$key] = $col;
            }
        }

        return $map;
    }

    private function label(string $key): string
    {
        return ['prodi' => 'Program Studi', 'semester' => 'Semester', 'kode' => 'Kode MK', 'nama' => 'Nama Matakuliah', 'sks' => 'SKS', 'kategori' => 'Kategori'][$key] ?? $key;
    }

    private function prodis()
    {
        return Layanan::where('aktif', true)->orderBy('urutan')->get(['id', 'judul']);
    }

    private function norm(string $s): string
    {
        $s = Str::lower(Str::ascii($s));
        $s = preg_replace('/\b(s1|s2|d3|d4|prodi|program studi|program|studi)\b/', ' ', $s);

        return trim(preg_replace('/[^a-z0-9]+/', ' ', $s));
    }

    private function findProdi(string $name, $prodis): ?Layanan
    {
        if ($name === '') {
            return null;
        }
        $n = $this->norm($name);

        return $prodis->first(fn ($p) => $this->norm($p->judul) === $n)
            ?? $prodis->first(fn ($p) => $n !== '' && (str_contains($this->norm($p->judul), $n) || str_contains($n, $this->norm($p->judul))));
    }

    private function semester(string $v): ?int
    {
        $v = Str::upper(trim(str_ireplace('semester', '', $v)));
        $roman = ['I' => 1, 'II' => 2, 'III' => 3, 'IV' => 4, 'V' => 5, 'VI' => 6, 'VII' => 7, 'VIII' => 8];
        $n = $roman[$v] ?? (is_numeric($v) ? (int) $v : 0);

        return $n >= 1 && $n <= 8 ? $n : null;
    }

    private function kategori(string $v): ?string
    {
        return match (Str::lower(trim($v))) {
            'wajib', 'w', 'mk wajib' => 'Wajib',
            'pilihan', 'p', 'mk pilihan' => 'Pilihan',
            default => null,
        };
    }
}
