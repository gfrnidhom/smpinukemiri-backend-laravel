<?php

namespace App\Actions\Students;

use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\Student;
use App\Models\StudentClassHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class ImportStudentsFromSpreadsheetAction
{
    /**
     * All columns matching the `students` database table (with human-friendly `class_name` support).
     *
     * @return array<int, string>
     */
    public static function templateHeaders(): array
    {
        return [
            'nis',
            'first_name',
            'last_name',
            'class_name',
            'gender',
            'date_of_birth',
            'email',
            'phone',
            'address',
            'status',
            'qr_token',
        ];
    }

    /**
     * Import students from an uploaded `.xlsx` or `.csv` file path.
     * Automatically generates a unique `qr_token` for every student so QR ID Cards & Scanner work immediately.
     *
     * @return array{created: int, updated: int, qr_generated: int, skipped: int, errors: array<int, string>}
     */
    public function execute(string $filePath, string $extension): array
    {
        $ext = strtolower(trim($extension));
        $rows = $ext === 'xlsx'
            ? $this->parseXlsx($filePath)
            : $this->parseCsv($filePath);

        if (count($rows) < 2) {
            return [
                'created' => 0,
                'updated' => 0,
                'qr_generated' => 0,
                'skipped' => 0,
                'errors' => ['File kosong atau hanya berisi baris header.'],
            ];
        }

        $rawHeaders = array_shift($rows);
        $headers = array_map(fn ($h) => $this->normalizeHeader((string) $h), $rawHeaders);

        $created = 0;
        $updated = 0;
        $qrGenerated = 0;
        $skipped = 0;
        $errors = [];

        $classesByName = Classes::query()
            ->get()
            ->keyBy(fn (Classes $c) => mb_strtolower(trim($c->name)));
        $activeYearId = AcademicYear::active()?->id;

        DB::transaction(function () use (
            $rows,
            $headers,
            &$created,
            &$updated,
            &$qrGenerated,
            &$skipped,
            &$errors,
            &$classesByName,
            $activeYearId
        ): void {
            foreach ($rows as $index => $rawRow) {
                $rowNum = $index + 2;
                $assoc = [];

                foreach ($headers as $colIdx => $colKey) {
                    if ($colKey === '') {
                        continue;
                    }
                    $assoc[$colKey] = isset($rawRow[$colIdx]) ? trim((string) $rawRow[$colIdx]) : '';
                }

                // Skip completely empty rows
                if (implode('', $assoc) === '') {
                    continue;
                }

                $nis = $assoc['nis'] ?? '';
                $firstName = $assoc['first_name'] ?? '';
                $lastName = $assoc['last_name'] ?? '';

                // Support single `full_name` / `nama` column if admin used that
                if ($firstName === '' && ! empty($assoc['full_name'])) {
                    $parts = preg_split('/\s+/', $assoc['full_name'], 2);
                    $firstName = $parts[0] ?? '';
                    $lastName = $parts[1] ?? '';
                }

                if ($nis === '' || $firstName === '') {
                    $skipped++;
                    $errors[] = "Baris {$rowNum}: NIS dan Nama Depan (first_name) wajib diisi.";
                    continue;
                }

                // Resolve class by class_id or class_name (auto-create class if name provided & missing)
                $classId = $this->resolveClassId($assoc, $classesByName);
                if (! $classId) {
                    $skipped++;
                    $errors[] = "Baris {$rowNum} (NIS {$nis}): Kelas (class_name / class_id) wajib diisi.";
                    continue;
                }

                $gender = $this->normalizeGender($assoc['gender'] ?? '');
                $status = $this->normalizeStatus($assoc['status'] ?? '');
                $dob = $this->normalizeDate($assoc['date_of_birth'] ?? '');
                $incomingQr = trim((string) ($assoc['qr_token'] ?? ''));

                $existing = Student::query()->where('nis', $nis)->first();

                if ($existing) {
                    $hadQr = ! empty($existing->qr_token);
                    $qrToken = $incomingQr !== ''
                        ? $incomingQr
                        : ($existing->qr_token ?: Student::generateQrToken($nis));

                    $existing->update([
                        'first_name' => $firstName,
                        'last_name' => $lastName !== '' ? $lastName : $existing->last_name,
                        'class_id' => $classId,
                        'gender' => $gender ?? $existing->gender,
                        'date_of_birth' => $dob ?? $existing->date_of_birth,
                        'email' => ($assoc['email'] ?? '') !== '' ? $assoc['email'] : $existing->email,
                        'phone' => ($assoc['phone'] ?? '') !== '' ? $assoc['phone'] : $existing->phone,
                        'address' => ($assoc['address'] ?? '') !== '' ? $assoc['address'] : $existing->address,
                        'status' => $status,
                        'qr_token' => $qrToken,
                    ]);

                    if (! $hadQr) {
                        $qrGenerated++;
                    }
                    $updated++;
                } else {
                    $qrToken = ($incomingQr !== '' && ! Student::where('qr_token', $incomingQr)->exists())
                        ? $incomingQr
                        : Student::generateQrToken($nis);

                    $student = Student::create([
                        'nis' => $nis,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'class_id' => $classId,
                        'gender' => $gender,
                        'date_of_birth' => $dob,
                        'email' => ($assoc['email'] ?? '') !== '' ? $assoc['email'] : null,
                        'phone' => ($assoc['phone'] ?? '') !== '' ? $assoc['phone'] : null,
                        'address' => ($assoc['address'] ?? '') !== '' ? $assoc['address'] : null,
                        'status' => $status,
                        'qr_token' => $qrToken,
                    ]);

                    StudentClassHistory::create([
                        'student_id' => $student->id,
                        'class_id' => $classId,
                        'academic_year_id' => $activeYearId,
                        'status' => StudentClassHistory::STATUS_ACTIVE,
                        'note' => 'Import Excel Siswa',
                    ]);

                    $qrGenerated++;
                    $created++;
                }
            }
        });

        return [
            'created' => $created,
            'updated' => $updated,
            'qr_generated' => $qrGenerated,
            'skipped' => $skipped,
            'errors' => array_slice($errors, 0, 10),
        ];
    }

    /**
     * Build a real `.xlsx` Excel template file containing ALL `students` columns + 2 example rows.
     */
    public static function buildTemplateXlsxBinary(): string
    {
        $sampleClass = Classes::query()->orderBy('name')->value('name') ?: 'VII A';

        $rows = [
            self::templateHeaders(),
            [
                '20270001',
                'Ahmad',
                'Fauzi',
                $sampleClass,
                'male',
                '2013-05-14',
                'ahmad.fauzi@siswa.sch.id',
                '081234567890',
                'Desa Kemiri RT 01/RW 02, Kec. Malo',
                'active',
                '',
            ],
            [
                '20270002',
                'Siti',
                'Aisyah',
                $sampleClass,
                'female',
                '2013-08-22',
                'siti.aisyah@siswa.sch.id',
                '085678901234',
                'Desa Kemiri RT 03/RW 01, Kec. Malo',
                'active',
                '',
            ],
        ];

        $tmpFile = tempnam(sys_get_temp_dir(), 'tpl_students_') . '.xlsx';
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Data Siswa" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '</Relationships>');

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';

        foreach ($rows as $rIdx => $row) {
            $rowNum = $rIdx + 1;
            $sheetXml .= '<row r="' . $rowNum . '">';
            foreach ($row as $cIdx => $val) {
                $colLetter = self::columnLetter($cIdx);
                $escaped = htmlspecialchars((string) $val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $sheetXml .= '<c r="' . $colLetter . $rowNum . '" t="inlineStr"><is><t>' . $escaped . '</t></is></c>';
            }
            $sheetXml .= '</row>';
        }

        $sheetXml .= '</sheetData></worksheet>';
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $binary = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $binary;
    }

    protected static function columnLetter(int $index): string
    {
        $letter = '';
        $index++;
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $index = (int) (($index - $mod) / 26);
        }

        return $letter;
    }

    /**
     * @return array<int, array<int, string>>
     */
    protected function parseCsv(string $filePath): array
    {
        $content = (string) file_get_contents($filePath);
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $firstLine = strtok($content, "\r\n") ?: '';
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $rows = [];
        $handle = fopen('php://memory', 'r+');
        fwrite($handle, $content);
        rewind($handle);

        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rows[] = array_map(fn ($v) => (string) ($v ?? ''), $data);
        }

        fclose($handle);

        return $rows;
    }

    /**
     * Native OOXML (.xlsx) parser using PHP ZipArchive + SimpleXMLElement.
     *
     * @return array<int, array<int, string>>
     */
    protected function parseXlsx(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return [];
        }

        $sharedStrings = [];
        $ssXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $xml = @simplexml_load_string($ssXml);
            if ($xml !== false) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $parts = [];
                        foreach ($si->r as $r) {
                            $parts[] = (string) $r->t;
                        }
                        $sharedStrings[] = implode('', $parts);
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            return [];
        }

        $sheet = @simplexml_load_string($sheetXml);
        if ($sheet === false || ! isset($sheet->sheetData)) {
            return [];
        }

        $rows = [];
        foreach ($sheet->sheetData->row as $rowNode) {
            $rowValues = [];
            foreach ($rowNode->c as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                $colLetters = preg_replace('/[0-9]/', '', $ref);
                $colIndex = $this->colLettersToIndex($colLetters);
                $type = (string) ($cell['t'] ?? '');

                if ($type === 's') {
                    $val = $sharedStrings[(int) $cell->v] ?? '';
                } elseif ($type === 'inlineStr') {
                    $val = (string) ($cell->is->t ?? '');
                } else {
                    $val = (string) ($cell->v ?? '');
                }

                while (count($rowValues) < $colIndex) {
                    $rowValues[] = '';
                }
                $rowValues[$colIndex] = $val;
            }
            $rows[] = $rowValues;
        }

        return $rows;
    }

    protected function colLettersToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - 64);
        }

        return max(0, $index - 1);
    }

    protected function normalizeHeader(string $header): string
    {
        $key = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '_', $header), '_'));

        return match ($key) {
            'nama_depan', 'first_name' => 'first_name',
            'nama_belakang', 'last_name' => 'last_name',
            'nama', 'nama_lengkap', 'full_name' => 'full_name',
            'nis', 'nisn', 'nomor_induk' => 'nis',
            'kelas', 'nama_kelas', 'class', 'class_name' => 'class_name',
            'class_id', 'id_kelas' => 'class_id',
            'jenis_kelamin', 'jk', 'gender' => 'gender',
            'tanggal_lahir', 'tgl_lahir', 'date_of_birth', 'dob' => 'date_of_birth',
            'email' => 'email',
            'hp', 'no_hp', 'wa', 'no_wa', 'telepon', 'phone' => 'phone',
            'alamat', 'address' => 'address',
            'status' => 'status',
            'qr', 'qr_code', 'qr_token' => 'qr_token',
            default => $key,
        };
    }

    protected function resolveClassId(array $assoc, &$classesByName): ?int
    {
        if (! empty($assoc['class_id']) && is_numeric($assoc['class_id'])) {
            $byId = Classes::find((int) $assoc['class_id']);
            if ($byId) {
                return $byId->id;
            }
        }

        $name = trim((string) ($assoc['class_name'] ?? ''));
        if ($name === '') {
            return null;
        }

        $lookup = mb_strtolower($name);
        if (isset($classesByName[$lookup])) {
            return $classesByName[$lookup]->id;
        }

        $createdClass = Classes::create([
            'name' => $name,
            'description' => "Kelas {$name}",
        ]);
        $classesByName[$lookup] = $createdClass;

        return $createdClass->id;
    }

    protected function normalizeGender(string $raw): ?string
    {
        $val = strtolower(trim($raw));

        return match (true) {
            in_array($val, ['male', 'm', 'l', 'laki-laki', 'laki laki', 'lk', 'pria'], true) => 'male',
            in_array($val, ['female', 'f', 'p', 'perempuan', 'pr', 'wanita'], true) => 'female',
            default => null,
        };
    }

    protected function normalizeStatus(string $raw): string
    {
        $val = strtolower(trim($raw));

        return match (true) {
            in_array($val, ['inactive', 'nonaktif', 'tidak aktif', '0'], true) => 'inactive',
            in_array($val, ['graduated', 'lulus', 'alumni'], true) => 'graduated',
            default => 'active',
        };
    }

    protected function normalizeDate(string $raw): ?string
    {
        $val = trim($raw);
        if ($val === '') {
            return null;
        }

        // Excel serial date (e.g. 41408)
        if (is_numeric($val) && (float) $val > 10000 && (float) $val < 100000) {
            return Carbon::create(1899, 12, 30)->addDays((int) $val)->toDateString();
        }

        try {
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $val)) {
                return Carbon::createFromFormat('d/m/Y', $val)->toDateString();
            }

            return Carbon::parse($val)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }
}
