<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

/**
 * The registrar's official graduate list for batches 2018–2025 (~1,800 fake graduates).
 * Deterministic (fixed Faker seed), so re-running produces the same people; existing
 * student numbers are skipped.
 *
 * Student no. = entry year + 5-digit sequence (e.g. 2018-00412). Five-year programs
 * (engineering) enter a year earlier.
 */
class GraduateRecordsSeeder extends Seeder
{
    /** Typical graduating class size per program per year. */
    private const CLASS_SIZE = [
        'BSIT' => 34, 'BSCS' => 14, 'BSA' => 18, 'BSBA-MM' => 26, 'BSBA-FM' => 16, 'BSHM' => 22,
        'BEEd' => 18, 'BSEd-ENG' => 12, 'BSEd-MATH' => 10, 'BSCE' => 15, 'BSEE' => 10,
        'BSN' => 24, 'BSPsych' => 14, 'BSCrim' => 26,
    ];

    private const FIVE_YEAR = ['BSCE', 'BSEE'];

    public function run(): void
    {
        $faker = Factory::create('en_PH');
        $faker->seed(20261115);

        $programs = array_column($this->db->table('programs')->get()->getResultArray(), 'id', 'code');
        $existing = array_flip(array_column($this->db->table('graduate_records')->select('student_no')->get()->getResultArray(), 'student_no'));
        $seq      = [];
        $now      = date('Y-m-d H:i:s');
        $rows     = [];

        foreach (range(2018, 2025) as $year) {
            foreach (self::CLASS_SIZE as $code => $size) {
                if (! isset($programs[$code])) {
                    continue;
                }
                $count = max(4, $size + $faker->numberBetween(-4, 4));

                for ($i = 0; $i < $count; $i++) {
                    $entry           = $year - (in_array($code, self::FIVE_YEAR, true) ? 5 : 4);
                    $seq[$entry]     = ($seq[$entry] ?? 0) + $faker->numberBetween(1, 3);
                    $studentNo       = sprintf('%d-%05d', $entry, $seq[$entry]);
                    $sex             = $this->sexFor($code, $faker);
                    $first           = $faker->randomElement($sex === 'female' ? FilipinoNames::FEMALE : FilipinoNames::MALE);
                    $last            = $faker->randomElement(FilipinoNames::SURNAMES);
                    $roll            = $faker->randomFloat(3, 0, 1);
                    $honors          = $roll < 0.004 ? 'Summa Cum Laude' : ($roll < 0.025 ? 'Magna Cum Laude' : ($roll < 0.10 ? 'Cum Laude' : null));
                    $semester        = $faker->randomFloat(2, 0, 1) < 0.85 ? '2nd' : ($faker->boolean() ? '1st' : 'summer');
                    $age             = $faker->numberBetween(21, 24);

                    if (isset($existing[$studentNo])) {
                        continue;
                    }
                    $existing[$studentNo] = true;

                    $rows[] = [
                        'student_no'     => $studentNo,
                        'last_name'      => $last,
                        'first_name'     => $first,
                        'middle_name'    => $faker->randomElement(FilipinoNames::SURNAMES),
                        'sex'            => $sex,
                        'birthdate'      => $faker->dateTimeBetween(($year - $age) . '-01-01', ($year - $age) . '-12-31')->format('Y-m-d'),
                        'program_id'     => $programs[$code],
                        'year_graduated' => $year,
                        'semester'       => $semester,
                        'honors'         => $honors,
                        'email'          => $faker->boolean(60) ? $this->email($first, $last, $faker) : $this->fallbackEmail($first, $last, $studentNo),
                        'created_at'     => $now,
                        'updated_at'     => $now,
                    ];
                }
            }
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            $this->db->table('graduate_records')->insertBatch($chunk);
        }
    }

    /** Some programs skew male/female, like real enrollment. */
    private function sexFor(string $code, $faker): string
    {
        $femaleShare = ['BSN' => 0.8, 'BEEd' => 0.85, 'BSEd-ENG' => 0.75, 'BSHM' => 0.6, 'BSPsych' => 0.75, 'BSA' => 0.7,
            'BSCE' => 0.25, 'BSEE' => 0.15, 'BSCrim' => 0.3, 'BSIT' => 0.35, 'BSCS' => 0.3][$code] ?? 0.5;

        return $faker->randomFloat(3, 0, 1) < $femaleShare ? 'female' : 'male';
    }

    /** Every graduate has an email on file; built from the name + student number so the random sequence stays the same. */
    private function fallbackEmail(string $first, string $last, string $studentNo): string
    {
        return strtolower(preg_replace("/[^a-z]/i", "", $first) . "." . preg_replace("/[^a-z]/i", "", $last)) . substr($studentNo, -4) . "@example.test";
    }

    private function email(string $first, string $last, $faker): string
    {
        $base = strtolower(preg_replace('/[^a-z]/i', '', $first) . '.' . preg_replace('/[^a-z]/i', '', $last));

        return $base . $faker->numberBetween(1, 99) . '@example.test';
    }
}
