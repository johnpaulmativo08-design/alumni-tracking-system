<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

/**
 * Fake alumni accounts for ~65% of the graduate list, with believable verification states and
 * career data shaped per program (employment rate, abroad share, course relevance, income, time to
 * first job, board exams). Recent batches have lower employment and more pending sign-ups.
 *
 * Fast: inserts Shield rows directly with ONE shared password hash (DemoUsersSeeder::DEMO_PASSWORD).
 * Runs once — skipped if seeded alumni already exist.
 */
class AlumniAccountsSeeder extends Seeder
{
    /** program => [employed rate, abroad share, course-related share, typical industries, positions, board exam, exam pass share] */
    private const PROFILE = [
        'BSIT'      => [0.82, 0.06, 0.75, ['Information Technology and BPO', 'Telecommunications', 'Banking and Finance'], ['Web Developer', 'IT Support Specialist', 'Software Engineer', 'QA Tester', 'Network Administrator', 'Technical Support Representative'], null, 0],
        'BSCS'      => [0.85, 0.08, 0.80, ['Information Technology and BPO', 'Banking and Finance', 'Telecommunications'], ['Software Engineer', 'Data Analyst', 'Backend Developer', 'Systems Analyst'], null, 0],
        'BSA'       => [0.88, 0.08, 0.82, ['Accounting and Audit', 'Banking and Finance', 'Government and Public Administration'], ['Audit Associate', 'Staff Accountant', 'Tax Associate', 'Bookkeeper'], 'Certified Public Accountant (CPA)', 0.5],
        'BSBA-MM'   => [0.78, 0.05, 0.60, ['Retail and Wholesale Trade', 'Media and Advertising', 'Information Technology and BPO'], ['Marketing Assistant', 'Sales Associate', 'Brand Coordinator', 'Customer Service Representative'], null, 0],
        'BSBA-FM'   => [0.80, 0.05, 0.62, ['Banking and Finance', 'Retail and Wholesale Trade', 'Information Technology and BPO'], ['Bank Teller', 'Loan Officer', 'Financial Analyst', 'Credit Collection Officer'], null, 0],
        'BSHM'      => [0.75, 0.20, 0.65, ['Hospitality and Tourism', 'Retail and Wholesale Trade'], ['Front Desk Agent', 'Food and Beverage Attendant', 'Cruise Ship Steward', 'Commis Chef'], null, 0],
        'BEEd'      => [0.80, 0.03, 0.88, ['Education'], ['Teacher I', 'Private School Teacher', 'Tutor'], 'Licensure Examination for Teachers (LET)', 0.75],
        'BSEd-ENG'  => [0.80, 0.05, 0.85, ['Education', 'Information Technology and BPO'], ['Teacher I', 'English Instructor', 'ESL Teacher'], 'Licensure Examination for Teachers (LET)', 0.72],
        'BSEd-MATH' => [0.82, 0.03, 0.85, ['Education'], ['Teacher I', 'Mathematics Teacher'], 'Licensure Examination for Teachers (LET)', 0.70],
        'BSCE'      => [0.84, 0.15, 0.85, ['Construction and Real Estate', 'Government and Public Administration'], ['Site Engineer', 'Junior Civil Engineer', 'Quantity Surveyor', 'Project Engineer'], 'Civil Engineer Licensure', 0.6],
        'BSEE'      => [0.83, 0.15, 0.85, ['Energy and Utilities', 'Manufacturing', 'Construction and Real Estate'], ['Electrical Engineer', 'Maintenance Engineer', 'Design Engineer'], 'Registered Electrical Engineer', 0.6],
        'BSN'       => [0.85, 0.35, 0.90, ['Healthcare'], ['Staff Nurse', 'Clinic Nurse', 'Company Nurse', 'ICU Nurse'], 'Nurse Licensure Examination', 0.85],
        'BSPsych'   => [0.72, 0.05, 0.55, ['Information Technology and BPO', 'Healthcare', 'Education'], ['HR Assistant', 'Recruitment Specialist', 'Guidance Associate', 'Psychometrician'], 'Psychometrician Licensure', 0.45],
        'BSCrim'    => [0.70, 0.02, 0.60, ['Law Enforcement and Security', 'Government and Public Administration'], ['Police Officer I', 'Security Supervisor', 'Jail Officer I', 'Fire Officer I'], 'Criminologist Licensure', 0.5],
    ];

    private const EMPLOYERS = [
        'Information Technology and BPO'        => ['Clarkfield Software Solutions', 'Pampanga Data Systems', 'Accenture Philippines', 'Concentrix', 'TaskUs', 'Teleperformance', 'Globe Telecom'],
        'Banking and Finance'                    => ['BDO Unibank', 'Bank of the Philippine Islands', 'Metrobank', 'Landbank of the Philippines', 'Security Bank', 'RCBC'],
        'Accounting and Audit'                   => ['SGV & Co.', 'P&A Grant Thornton', 'Isla Lipana & Co.', 'R.G. Manabat & Co.', 'Navarro Amper & Co.'],
        'Education'                              => ['DepEd Schools Division of Pampanga', 'DepEd Angeles City', 'Holy Angel University', 'Systems Plus College', 'Mabalacat City College'],
        'Healthcare'                             => ['The Medical City Clark', 'Angeles University Foundation Medical Center', 'Jose B. Lingad Memorial Hospital', "St. Luke's Medical Center", 'Al Noor Specialist Hospital', 'King Faisal Specialist Hospital', 'NHS Trust UK', 'Mount Elizabeth Hospital'],
        'Construction and Real Estate'           => ['Megawide Construction', 'DMCI Homes', 'Ayala Land', 'Clark Development Corporation', 'EEI Corporation'],
        'Manufacturing'                          => ['Yokohama Tire Philippines', 'Texas Instruments Clark', 'San Miguel Corporation', 'Nestle Philippines'],
        'Retail and Wholesale Trade'             => ['SM Supermalls', 'Robinsons Retail', 'Puregold', 'Jollibee Foods Corporation', 'Mercury Drug'],
        'Hospitality and Tourism'                => ['Hilton Clark Sun Valley', 'Royal Caribbean International', 'Marriott Hotel Manila', 'Quest Hotel Clark', 'Okada Manila'],
        'Government and Public Administration'   => ['City Government of Mabalacat', 'Provincial Government of Pampanga', 'Bureau of Internal Revenue', 'Commission on Audit', 'DPWH Region III'],
        'Law Enforcement and Security'           => ['Philippine National Police', 'Bureau of Jail Management and Penology', 'Bureau of Fire Protection', 'Lockheed Security Agency'],
        'Telecommunications'                     => ['PLDT', 'Globe Telecom', 'Converge ICT', 'DITO Telecommunity'],
        'Energy and Utilities'                   => ['Angeles Electric Corporation', 'Meralco', 'Pampanga II Electric Cooperative', 'First Gen Corporation'],
        'Media and Advertising'                  => ['ABS-CBN Regional', 'Pampanga Star Media', 'Dentsu Philippines'],
    ];

    private const ABROAD = ['Saudi Arabia', 'United Arab Emirates', 'Qatar', 'Singapore', 'United Kingdom', 'United States', 'Canada', 'Australia', 'Japan'];
    private const CITIES = ['Mabalacat City', 'Angeles City', 'City of San Fernando', 'Clark Freeport Zone', 'Makati City', 'Taguig City', 'Quezon City', 'Tarlac City', 'Mexico', 'Magalang', 'Porac'];
    private const PROVINCE = ['Mabalacat City' => 'Pampanga', 'Angeles City' => 'Pampanga', 'City of San Fernando' => 'Pampanga', 'Mexico' => 'Pampanga', 'Magalang' => 'Pampanga', 'Porac' => 'Pampanga', 'Tarlac City' => 'Tarlac'];

    public function run(): void
    {
        if ($this->db->table('alumni_profiles')->countAllResults() > 50) {
            return;
        }

        $faker = Factory::create('en_PH');
        $faker->seed(4242);

        $hash       = service('passwords')->hash(DemoUsersSeeder::DEMO_PASSWORD);
        $officerId  = (int) ($this->db->table('users')->where('username', 'officer')->get()->getRow()->id ?? 0) ?: null;
        $industries = array_column($this->db->table('industries')->get()->getResultArray(), 'id', 'name');
        $programs   = array_column($this->db->table('programs')->get()->getResultArray(), 'code', 'id');
        $usedEmails = array_flip(array_column($this->db->table('auth_identities')->select('secret')->where('type', 'email_password')->get()->getResultArray(), 'secret'));
        $grads      = $this->db->query('SELECT g.* FROM graduate_records g LEFT JOIN alumni_profiles ap ON ap.graduate_record_id = g.id WHERE ap.id IS NULL ORDER BY g.id')->getResult();

        $this->db->transStart();
        foreach ($grads as $g) {
            $code   = $programs[$g->program_id];
            $recent = $g->year_graduated >= 2025 ? 2 : ($g->year_graduated >= 2024 ? 1 : 0);
            if (! $faker->boolean($recent === 2 ? 50 : 66)) {
                continue; // never signed up
            }

            // Verification state: recent sign-ups are more often still pending
            $roll   = $faker->randomFloat(3, 0, 1);
            $status = $roll < ($recent ? 0.22 : 0.06) ? 'pending' : ($roll < ($recent ? 0.26 : 0.10) ? 'rejected' : 'verified');

            $email = $g->email ?? strtolower(preg_replace('/[^a-z]/i', '', $g->first_name) . '.' . preg_replace('/[^a-z]/i', '', $g->last_name)) . $faker->numberBetween(100, 999) . '@example.test';
            while (isset($usedEmails[$email])) {
                $email = preg_replace('/@/', $faker->randomDigit() . '@', $email, 1);
            }
            $usedEmails[$email] = true;

            // Pending sign-ups are recent (the office clears the queue within weeks)
            $signup = $status === 'pending'
                ? $faker->dateTimeBetween('2026-10-20', '2026-11-14')->format('Y-m-d H:i:s')
                : $faker->dateTimeBetween(max($g->year_graduated, 2019) . '-07-01', '2026-10-31')->format('Y-m-d H:i:s');

            $this->db->table('users')->insert(['username' => null, 'active' => 1, 'created_at' => $signup, 'updated_at' => $signup]);
            $userId = $this->db->insertID();
            $this->db->table('auth_identities')->insert(['user_id' => $userId, 'type' => 'email_password', 'secret' => $email, 'secret2' => $hash, 'force_reset' => 0, 'created_at' => $signup, 'updated_at' => $signup]);
            $this->db->table('auth_groups_users')->insert(['user_id' => $userId, 'group' => 'alumni', 'created_at' => $signup]);
            $this->db->table('consents')->insert(['user_id' => $userId, 'version' => '2026-11', 'accepted_at' => $signup, 'ip_address' => null]);

            $city = $faker->randomElement(self::CITIES);
            $this->db->table('alumni_profiles')->insert([
                'user_id' => $userId, 'graduate_record_id' => $g->id, 'student_no' => $g->student_no,
                'last_name' => $g->last_name, 'first_name' => $g->first_name, 'middle_name' => $g->middle_name,
                'sex' => $g->sex, 'birthdate' => $g->birthdate,
                'civil_status' => $faker->boolean(max(5, (2026 - $g->year_graduated) * 6)) ? 'married' : 'single',
                'contact_no' => '09' . $faker->numberBetween(15, 99) . ' ' . $faker->numerify('### ####'),
                'city' => $city, 'province' => self::PROVINCE[$city] ?? 'Metro Manila', 'country' => 'Philippines',
                'program_id' => $g->program_id, 'batch_year' => $g->year_graduated,
                'verification_status' => $status,
                'verified_by' => $status === 'pending' ? null : $officerId,
                'verified_at' => $status === 'pending' ? null : $faker->dateTimeBetween($signup, '+5 days')->format('Y-m-d H:i:s'),
                'rejection_reason' => $status === 'rejected' ? $faker->randomElement(['Details do not match the Registrar\'s records.', 'Duplicate account — please use your existing login.', 'Could not confirm identity; please visit the Alumni Office with a valid ID.']) : null,
                'privacy_show_in_directory' => (int) $faker->boolean(80), 'privacy_show_contact' => (int) $faker->boolean(25),
                'created_at' => $signup, 'updated_at' => $signup,
            ]);
            $alumniId = $this->db->insertID();

            if ($status !== 'rejected') {
                $this->careerFor($alumniId, $g, $code, $recent, $faker, $industries, $signup);
            }
        }
        $this->db->transComplete();
    }

    private function careerFor(int $alumniId, object $g, string $code, int $recent, $faker, array $industries, string $now): void
    {
        [$rate, $abroadShare, $related, $inds, $positions, $exam, $examShare] = self::PROFILE[$code];
        $rate -= [0, 0.10, 0.28][$recent];
        $gradDate = sprintf('%d-%s', $g->year_graduated, $g->semester === '1st' ? '11-15' : ($g->semester === 'summer' ? '08-15' : '05-30'));
        $monthsToFirst = (int) min(24, round(abs($faker->randomFloat(2, 0, 1) ** 2 * 14)) + ($recent === 2 ? 0 : 1));

        $working = $faker->randomFloat(3, 0, 1) < $rate;
        $rows    = [];

        if ($working) {
            $firstStart = date('Y-m-d', strtotime("{$gradDate} +{$monthsToFirst} months"));
            if ($firstStart > '2026-11-01') {
                $firstStart = '2026-10-01';
            }
            $years = (2026 - $g->year_graduated);
            // Older alumni often changed jobs once
            if ($years >= 3 && $faker->boolean(45)) {
                $switch = date('Y-m-d', strtotime("{$firstStart} +" . $faker->numberBetween(12, 30) . ' months'));
                $rows[] = $this->job($faker, $industries, $inds, $positions, $related, $abroadShare * 0.5, $firstStart, $switch, false, $monthsToFirst, $years - 2);
                $rows[] = $this->job($faker, $industries, $inds, $positions, $related, $abroadShare, $switch, null, true, null, $years);
            } else {
                $rows[] = $this->job($faker, $industries, $inds, $positions, $related, $abroadShare, $firstStart, null, true, $monthsToFirst, $years);
            }
        } else {
            $state  = $faker->randomElement(['unemployed', 'unemployed', 'unemployed', 'further_studies', 'further_studies', 'not_seeking']);
            $rows[] = ['employment_status' => $state, 'start_date' => date('Y-m-d', strtotime("{$gradDate} +1 month")), 'is_current' => 1];
            if ($state === 'further_studies') {
                $this->db->table('further_education')->insert([
                    'alumni_id' => $alumniId, 'school' => $faker->randomElement(['Holy Angel University', 'University of the Philippines Diliman', 'Pampanga State Agricultural University', 'Angeles University Foundation', 'University of Santo Tomas']),
                    'degree' => $faker->randomElement(['Master of Arts in Education', 'Juris Doctor', 'Master in Business Administration', 'Doctor of Medicine', 'Master in Information Technology']),
                    'start_year' => min(2026, $g->year_graduated + 1), 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }

        foreach ($rows as $r) {
            $this->db->table('employment_records')->insert($r + ['alumni_id' => $alumniId, 'created_at' => $now, 'updated_at' => $now]);
        }

        if ($exam && $faker->randomFloat(3, 0, 1) < $examShare) {
            $this->db->table('eligibilities')->insert([
                'alumni_id' => $alumniId, 'name' => $exam,
                'date_passed' => date('Y-m-d', strtotime("{$gradDate} +" . $faker->numberBetween(4, 10) . ' months')),
                'rating' => $faker->randomFloat(2, 75, 92), 'created_at' => $now, 'updated_at' => $now,
            ]);
        } elseif ($faker->boolean(12)) {
            $this->db->table('eligibilities')->insert([
                'alumni_id' => $alumniId, 'name' => 'Civil Service Professional',
                'date_passed' => date('Y-m-d', strtotime("{$gradDate} +" . $faker->numberBetween(3, 18) . ' months')),
                'rating' => $faker->randomFloat(2, 80, 90), 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    private function job($faker, array $industries, array $inds, array $positions, float $related, float $abroadShare, string $start, ?string $end, bool $current, ?int $monthsToFirst, int $years): array
    {
        $isRelated = $faker->randomFloat(3, 0, 1) < $related;
        $industry  = $isRelated ? $faker->randomElement($inds) : $faker->randomElement(['Information Technology and BPO', 'Retail and Wholesale Trade', 'Government and Public Administration', 'Others']);
        $abroad    = $faker->randomFloat(3, 0, 1) < $abroadShare;
        $self      = $faker->boolean(8);
        $employer  = $self ? $faker->randomElement(['Own online store', 'Family business', 'Freelance practice', 'Own food stall']) : $faker->randomElement(self::EMPLOYERS[$industry] ?? ['Private company']);
        $position  = $self ? 'Owner' : ($isRelated ? $faker->randomElement($positions) : $faker->randomElement(['Customer Service Representative', 'Sales Associate', 'Administrative Assistant', 'Team Leader']));
        $level     = $self ? 'self_employed' : ($years >= 5 && $faker->boolean(35) ? 'supervisory' : ($years >= 7 && $faker->boolean(15) ? 'managerial' : 'rank_and_file'));

        $bands  = ['below_10k', '10k_20k', '20k_30k', '30k_50k', '50k_80k', 'above_80k'];
        $base   = 1 + ($isRelated ? 1 : 0) + ($abroad ? 2 : 0) + ($level === 'supervisory' ? 1 : 0) + ($level === 'managerial' ? 2 : 0) + ($years >= 5 ? 1 : 0);
        $income = $bands[max(0, min(5, $base + $faker->numberBetween(-1, 0)))];

        return [
            'employment_status'    => $self ? 'self_employed' : 'employed',
            'employer_name'        => $employer,
            'position'             => $position,
            'industry_id'          => $industries[$industry] ?? $industries['Others'],
            'employment_type'      => $self ? 'business_owner' : $faker->randomElement(['regular', 'regular', 'regular', 'probationary', 'contractual', 'contractual']),
            'job_level'            => $level,
            'monthly_income_range' => $faker->boolean(85) ? $income : null,
            'is_course_related'    => (int) $isRelated,
            'location_type'        => $abroad ? 'abroad' : 'local',
            'country'              => $abroad ? $faker->randomElement(self::ABROAD) : 'Philippines',
            'city'                 => $abroad ? null : $faker->randomElement(self::CITIES),
            'months_to_first_job'  => $monthsToFirst,
            'start_date'           => $start,
            'end_date'             => $end,
            'is_current'           => (int) $current,
        ];
    }
}
