<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Small, fast dataset for PHPUnit: reference data, one account per role, and a few graduates.
 */
class TestSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ReferenceSeeder::class);
        $this->call(DemoUsersSeeder::class);
        $bsit = $this->db->table('programs')->where('code', 'BSIT')->get()->getRow()->id;
        $now  = date('Y-m-d H:i:s');
        $this->db->table('graduate_records')->insertBatch([
            ['student_no' => '2020-00001', 'last_name' => 'Dizon', 'first_name' => 'Paolo', 'middle_name' => null, 'sex' => 'male', 'birthdate' => '2002-05-01', 'program_id' => $bsit, 'year_graduated' => 2024, 'semester' => '2nd', 'honors' => null, 'email' => 'paolo.dizon@example.test', 'created_at' => $now, 'updated_at' => $now],
            ['student_no' => '2020-00002', 'last_name' => 'Galang', 'first_name' => 'Lea', 'middle_name' => null, 'sex' => 'female', 'birthdate' => '2002-08-09', 'program_id' => $bsit, 'year_graduated' => 2024, 'semester' => '2nd', 'honors' => null, 'email' => null, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
