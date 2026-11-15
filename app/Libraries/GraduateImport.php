<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Reads a graduate list (xlsx/xls/csv), validates each row, and classifies it as new / update /
 * unchanged / error against existing graduate_records (matched by student_no).
 */
class GraduateImport
{
    public const COLUMNS = ['student_no', 'last_name', 'first_name', 'middle_name', 'sex', 'birthdate', 'program_code', 'year_graduated', 'semester', 'honors', 'email'];
    private const REQUIRED = ['student_no', 'last_name', 'first_name', 'sex', 'birthdate', 'program_code', 'year_graduated'];
    private const MAX_ROWS = 5000;

    public function parse(string $path, string $ext): array
    {
        $reader = IOFactory::createReader(match (strtolower($ext)) { 'csv' => 'Csv', 'xls' => 'Xls', default => 'Xlsx' });
        $reader->setReadDataOnly(true);
        $sheet = $reader->load($path)->getActiveSheet()->toArray(null, false, false, false);

        $header = array_map(static fn ($h) => strtolower(trim(str_replace([' ', '.'], ['_', ''], (string) $h))), array_shift($sheet) ?? []);
        $missing = array_diff(self::REQUIRED, $header);
        if ($missing) {
            return ['fatal' => 'Missing column(s): ' . implode(', ', $missing) . '. Download the template to see the expected headers.'];
        }
        if (count($sheet) > self::MAX_ROWS) {
            return ['fatal' => 'Too many rows (max ' . self::MAX_ROWS . ' per file). Split the file and import in parts.'];
        }

        $db       = db_connect();
        $programs = array_change_key_case(array_column($db->table('programs')->get()->getResultArray(), 'id', 'code'), CASE_UPPER);
        $existing = [];
        foreach ($db->table('graduate_records')->get()->getResultArray() as $g) {
            $existing[$g['student_no']] = $g;
        }

        $rows = [];
        $seen = [];
        $counts = ['new' => 0, 'update' => 0, 'same' => 0, 'error' => 0];
        foreach ($sheet as $i => $raw) {
            if (! array_filter($raw, static fn ($v) => $v !== null && trim((string) $v) !== '')) {
                continue; // blank line
            }
            $r = [];
            foreach ($header as $idx => $col) {
                if (in_array($col, self::COLUMNS, true)) {
                    $r[$col] = is_string($raw[$idx] ?? null) ? trim($raw[$idx]) : ($raw[$idx] ?? null);
                }
            }
            [$clean, $errors] = $this->validateRow($r, $programs);
            if (! $errors && isset($seen[$clean['student_no']])) {
                $errors[] = 'Duplicate student no. in this file (row ' . $seen[$clean['student_no']] . ')';
            }
            $line = $i + 2;
            if (! $errors) {
                $seen[$clean['student_no']] = $line;
            }

            $status = 'error';
            $changes = [];
            if (! $errors) {
                $old = $existing[$clean['student_no']] ?? null;
                if (! $old) {
                    $status = 'new';
                } else {
                    // Blank optional cells keep what's already on record (don't wipe emails etc.)
                    foreach (['middle_name', 'honors', 'email'] as $opt) {
                        if ($clean[$opt] === null && ($old[$opt] ?? null) !== null) {
                            $clean[$opt] = $old[$opt];
                        }
                    }
                    foreach ($clean as $k => $v) {
                        if ((string) ($old[$k] ?? '') !== (string) ($v ?? '')) {
                            $changes[] = $k;
                        }
                    }
                    $status = $changes ? 'update' : 'same';
                }
            }
            $counts[$status]++;
            $rows[] = ['line' => $line, 'status' => $status, 'errors' => $errors, 'changes' => $changes, 'data' => $clean, 'raw' => $r];
        }

        return ['rows' => $rows, 'counts' => $counts];
    }

    /** @return array{0:int,1:int} [inserted, updated] */
    public function apply(array $rows, int $userId): array
    {
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');
        $ins = $upd = 0;
        $db->transStart();
        foreach ($rows as $row) {
            if ($row['status'] === 'new') {
                $db->table('graduate_records')->insert($row['data'] + ['imported_by' => $userId, 'created_at' => $now, 'updated_at' => $now]);
                $ins++;
            } elseif ($row['status'] === 'update') {
                $db->table('graduate_records')->where('student_no', $row['data']['student_no'])->update($row['data'] + ['imported_by' => $userId, 'updated_at' => $now]);
                $upd++;
            }
        }
        $db->transComplete();

        return [$ins, $upd];
    }

    private function validateRow(array $r, array $programs): array
    {
        $e = [];
        foreach (self::REQUIRED as $col) {
            if (($r[$col] ?? null) === null || $r[$col] === '') {
                $e[] = "{$col} is required";
            }
        }

        $studentNo = (string) ($r['student_no'] ?? '');
        if ($studentNo !== '' && ! preg_match('/^\d{4}-\d{5}$/', $studentNo)) {
            $e[] = 'student_no must look like 2018-00123';
        }
        $sex = strtolower((string) ($r['sex'] ?? ''));
        $sex = ['m' => 'male', 'f' => 'female'][$sex] ?? $sex;
        if ($sex !== '' && ! in_array($sex, ['male', 'female'], true)) {
            $e[] = 'sex must be male or female';
        }
        $birth = $this->date($r['birthdate'] ?? null);
        if (($r['birthdate'] ?? '') !== '' && ! $birth) {
            $e[] = 'birthdate is not a valid date (use YYYY-MM-DD)';
        }
        $prog = strtoupper((string) ($r['program_code'] ?? ''));
        if ($prog !== '' && ! isset($programs[$prog])) {
            $e[] = "unknown program_code {$prog}";
        }
        $year = (int) ($r['year_graduated'] ?? 0);
        if (($r['year_graduated'] ?? '') !== '' && ($year < 1950 || $year > (int) date('Y') + 1)) {
            $e[] = 'year_graduated looks wrong';
        }
        $sem = strtolower((string) ($r['semester'] ?? '')) ?: '2nd';
        if (! in_array($sem, ['1st', '2nd', 'summer'], true)) {
            $e[] = 'semester must be 1st, 2nd or summer';
        }
        $email = strtolower((string) ($r['email'] ?? ''));
        if ($email !== '' && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $e[] = 'email is not valid';
        }
        foreach (['last_name' => 80, 'first_name' => 80, 'middle_name' => 80, 'honors' => 40] as $col => $max) {
            if (mb_strlen((string) ($r[$col] ?? '')) > $max) {
                $e[] = "{$col} is too long";
            }
        }

        return [[
            'student_no'     => $studentNo,
            'last_name'      => (string) ($r['last_name'] ?? ''),
            'first_name'     => (string) ($r['first_name'] ?? ''),
            'middle_name'    => ($r['middle_name'] ?? '') !== '' ? (string) $r['middle_name'] : null,
            'sex'            => $sex,
            'birthdate'      => $birth,
            'program_id'     => $programs[$prog] ?? null,
            'year_graduated' => $year,
            'semester'       => $sem,
            'honors'         => ($r['honors'] ?? '') !== '' ? (string) $r['honors'] : null,
            'email'          => $email !== '' ? $email : null,
        ], $e];
    }

    private function date($v): ?string
    {
        if ($v === null || $v === '') {
            return null;
        }
        if (is_numeric($v)) {
            return ExcelDate::excelToDateTimeObject((float) $v)->format('Y-m-d');
        }
        foreach (['Y-m-d', 'm/d/Y', 'n/j/Y', 'd-M-Y', 'F j, Y'] as $fmt) {
            $d = \DateTime::createFromFormat('!' . $fmt, (string) $v);
            if ($d && $d->format($fmt) === (string) $v) {
                return $d->format('Y-m-d');
            }
        }

        return null;
    }
}
