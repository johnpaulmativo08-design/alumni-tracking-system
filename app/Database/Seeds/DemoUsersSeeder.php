<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Entities\User;

/**
 * One demo account per role, for local testing and demos only (fictional people, fake domain).
 * All share DEMO_PASSWORD below. Safe to re-run: existing emails are skipped.
 */
class DemoUsersSeeder extends Seeder
{
    public const DEMO_PASSWORD = 'Northbridge#Demo2026';

    private const ACCOUNTS = [
        ['superadmin', 'admin',      'superadmin@northbridge.test'], // Super Admin demo login
        ['admin',      'admin',      'admin@northbridge.test'],
        ['officer',    'admin',      'officer@northbridge.test'], // a second Alumni Office admin
        ['registrar',  'registrar',  'registrar@northbridge.test'],
        // One dean per campus (5th value = campus code they are assigned to)
        ['dean.ccs',        'dean', 'dean.ccs@northbridge.test', 'MAIN'],
        ['dean.bacoor',     'dean', 'dean.bacoor@northbridge.test', 'BACOOR'],
        ['dean.carmona',    'dean', 'dean.carmona@northbridge.test', 'CARMONA'],
        ['dean.cavitecity', 'dean', 'dean.cavitecity@northbridge.test', 'CAVITE-CITY'],
        ['dean.gentrias',   'dean', 'dean.gentrias@northbridge.test', 'GEN-TRIAS'],
        ['dean.imus',       'dean', 'dean.imus@northbridge.test', 'IMUS'],
        ['maria.santos', 'alumni',   'maria.santos@example.test'],
    ];

    public function run(): void
    {
        $users = auth()->getProvider();
        $now   = date('Y-m-d H:i:s');

        foreach (self::ACCOUNTS as $row) {
            [$username, $group, $email] = $row;
            if ($users->findByCredentials(['email' => $email]) !== null) {
                continue;
            }

            $user = new User(['username' => $username, 'email' => $email, 'password' => self::DEMO_PASSWORD]);
            $users->save($user);
            $user = $users->findById($users->getInsertID());
            $user->addGroup($group);
            $user->activate();

            if ($group === 'dean') {
                $campus = $this->db->table('colleges')->where('code', $row[3] ?? 'MAIN')->get()->getRow();
                $this->db->table('dean_assignments')->insert(['user_id' => $user->id, 'college_id' => $campus->id]);
            }

            if ($group === 'alumni') {
                $this->createDemoAlumnus($user->id, $now);
            }
        }
    }

    private function createDemoAlumnus(int $userId, string $now): void
    {
        $program = $this->db->table('programs')->where('code', 'BSIT')->get()->getRow();
        $grad = [
            'student_no' => '2018-00123', 'last_name' => 'Santos', 'first_name' => 'Maria', 'middle_name' => 'Reyes',
            'sex' => 'female', 'birthdate' => '2000-03-14', 'program_id' => $program->id, 'year_graduated' => 2022,
            'semester' => '2nd', 'honors' => 'Cum Laude', 'email' => 'maria.santos@example.test',
            'created_at' => $now, 'updated_at' => $now,
        ];
        $this->db->table('graduate_records')->insert($grad);
        $gradId = $this->db->insertID();

        $this->db->table('alumni_profiles')->insert([
            'user_id' => $userId, 'graduate_record_id' => $gradId, 'student_no' => $grad['student_no'],
            'last_name' => 'Santos', 'first_name' => 'Maria', 'middle_name' => 'Reyes', 'sex' => 'female',
            'birthdate' => '2000-03-14', 'contact_no' => '0917 000 0123', 'city' => 'Angeles City', 'province' => 'Pampanga',
            'program_id' => $program->id, 'batch_year' => 2022, 'verification_status' => 'verified', 'verified_at' => $now,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $alumniId = $this->db->insertID();

        $industry = $this->db->table('industries')->where('name', 'Information Technology and BPO')->get()->getRow();
        $this->db->table('employment_records')->insert([
            'alumni_id' => $alumniId, 'employment_status' => 'employed', 'employer_name' => 'Clarkfield Software Solutions',
            'position' => 'Junior Web Developer', 'industry_id' => $industry->id, 'employment_type' => 'regular',
            'job_level' => 'rank_and_file', 'monthly_income_range' => '20k_30k', 'is_course_related' => 1,
            'location_type' => 'local', 'country' => 'Philippines', 'city' => 'Clark, Mabalacat',
            'months_to_first_job' => 3, 'start_date' => '2022-10-03', 'is_current' => 1, 'created_at' => $now, 'updated_at' => $now,
        ]);

        $this->db->table('consents')->insert(['user_id' => $userId, 'version' => '2026-11', 'accepted_at' => $now, 'ip_address' => '127.0.0.1']);
    }
}
