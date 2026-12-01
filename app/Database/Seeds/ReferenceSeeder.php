<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Colleges, programs and industries for the fictional Northbridge State University.
 * Safe to re-run: skips rows whose code/name already exists.
 */
class ReferenceSeeder extends Seeder
{
    public const COLLEGES = [
        'MAIN' => ['Main Campus (Don Severino de las Alas Campus)', [
            'BSIT' => 'Bachelor of Science in Information Technology',
            'BSCS' => 'Bachelor of Science in Computer Science',
        ]],
        'BACOOR' => ['Bacoor Campus', [
            'BSA'     => 'Bachelor of Science in Accountancy',
            'BSBA-MM' => 'Bachelor of Science in Business Administration major in Marketing Management',
            'BSBA-FM' => 'Bachelor of Science in Business Administration major in Financial Management',
            'BSHM'    => 'Bachelor of Science in Hospitality Management',
        ]],
        'CARMONA' => ['Carmona Campus', [
            'BEEd'      => 'Bachelor of Elementary Education',
            'BSEd-ENG'  => 'Bachelor of Secondary Education major in English',
            'BSEd-MATH' => 'Bachelor of Secondary Education major in Mathematics',
        ]],
        'CAVITE-CITY' => ['Cavite City Campus', [
            'BSCE' => 'Bachelor of Science in Civil Engineering',
            'BSEE' => 'Bachelor of Science in Electrical Engineering',
        ]],
        'GEN-TRIAS' => ['General Trias City Campus', [
            'BSN'     => 'Bachelor of Science in Nursing',
            'BSPsych' => 'Bachelor of Science in Psychology',
        ]],
        'IMUS' => ['Imus Campus', [
            'BSCrim' => 'Bachelor of Science in Criminology',
        ]],
    ];

    public const INDUSTRIES = [
        'Information Technology and BPO', 'Banking and Finance', 'Accounting and Audit', 'Education',
        'Healthcare', 'Construction and Real Estate', 'Manufacturing', 'Retail and Wholesale Trade',
        'Hospitality and Tourism', 'Government and Public Administration', 'Law Enforcement and Security',
        'Telecommunications', 'Energy and Utilities', 'Transportation and Logistics', 'Media and Advertising',
        'Agriculture', 'Non-profit and NGOs', 'Others',
    ];

    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        foreach (self::COLLEGES as $code => [$name, $programs]) {
            $college = $this->db->table('colleges')->where('code', $code)->get()->getRow();
            if (! $college) {
                $this->db->table('colleges')->insert(['code' => $code, 'name' => $name, 'created_at' => $now, 'updated_at' => $now]);
                $collegeId = $this->db->insertID();
            } else {
                $collegeId = $college->id;
            }

            foreach ($programs as $pCode => $pName) {
                if ($this->db->table('programs')->where('code', $pCode)->countAllResults() === 0) {
                    $this->db->table('programs')->insert([
                        'college_id' => $collegeId, 'code' => $pCode, 'name' => $pName,
                        'degree_level' => 'bachelor', 'created_at' => $now, 'updated_at' => $now,
                    ]);
                }
            }
        }

        foreach (self::INDUSTRIES as $name) {
            if ($this->db->table('industries')->where('name', $name)->countAllResults() === 0) {
                $this->db->table('industries')->insert(['name' => $name]);
            }
        }
    }
}
