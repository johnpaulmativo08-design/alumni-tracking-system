<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

/**
 * Job posts shared by alumni: most approved and live, some waiting for review. Runs once.
 */
class JobPostsSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('job_posts')->countAllResults() > 0) {
            return;
        }
        $faker = Factory::create('en_PH');
        $faker->seed(2468);
        $officer = $this->db->table('users')->where('username', 'officer')->get()->getRow()->id ?? null;
        $ind     = array_column($this->db->table('industries')->get()->getResultArray(), 'id', 'name');

        // [title, company, location, type, industry, tags, blurb]
        $jobs = [
            ['Junior PHP Developer', 'Clarkfield Software Solutions', 'Clark Freeport Zone', 'full_time', 'Information Technology and BPO', 'BSIT,BSCS', 'Build and maintain CodeIgniter and Laravel apps for logistics clients. Fresh graduates welcome; we train you.'],
            ['IT Support Specialist', 'Pampanga Data Systems', 'Angeles City', 'full_time', 'Information Technology and BPO', 'BSIT', 'First-line support for 300 users: hardware, accounts, network issues. Night shift differential.'],
            ['QA Tester (Manual + Automation)', 'TaskUs', 'Clark Freeport Zone', 'full_time', 'Information Technology and BPO', 'BSIT,BSCS', 'Write test cases, run regression suites and learn Playwright with our QA guild.'],
            ['Data Analyst Trainee', 'Bank of the Philippine Islands', 'Makati City', 'full_time', 'Banking and Finance', 'BSCS,BSIT,BSBA-FM', 'SQL, Excel and Power BI. Six-month rotational program across retail banking teams.'],
            ['Audit Associate', 'SGV & Co.', 'Makati City', 'full_time', 'Accounting and Audit', 'BSA', 'Join our assurance practice. CPA or upcoming board takers. Review support provided.'],
            ['Staff Accountant', 'Yokohama Tire Philippines', 'Clark Freeport Zone', 'full_time', 'Manufacturing', 'BSA,BSBA-FM', 'General ledger, month-end close and BIR filings. CPA preferred.'],
            ['Bookkeeper (Part-time)', 'Family-run hardware store', 'Mabalacat City', 'part_time', 'Retail and Wholesale Trade', 'BSA,BSBA-FM', 'Three afternoons a week. Recording sales and purchases, simple payroll.'],
            ['Marketing Assistant', 'SM Supermalls', 'City of San Fernando', 'full_time', 'Retail and Wholesale Trade', 'BSBA-MM', 'Plan mall events and social media campaigns. Canva and basic copywriting skills needed.'],
            ['Front Desk Agent', 'Hilton Clark Sun Valley Resort', 'Clark Freeport Zone', 'full_time', 'Hospitality and Tourism', 'BSHM', 'Guest check-in, reservations and concierge. Rotating shifts, service charge share.'],
            ['Commis Chef', 'Quest Hotel Clark', 'Clark Freeport Zone', 'full_time', 'Hospitality and Tourism', 'BSHM', 'Prep and line cooking in our all-day dining kitchen. Food safety certificate a plus.'],
            ['Cruise Ship Steward', 'Royal Caribbean International', 'Abroad (via Manila agency)', 'contractual', 'Hospitality and Tourism', 'BSHM', '8-month contracts. Agency is DMW-licensed; no placement fee.'],
            ['Grade 4 Teacher', 'Systems Plus College Foundation', 'Angeles City', 'full_time', 'Education', 'BEEd', 'LET passer. Handle Math and Science for Grade 4. School year 2026–2027.'],
            ['English Teacher (Online)', 'Global ESL Hub', 'Remote', 'remote', 'Education', 'BSEd-ENG,BEEd', 'Teach adult learners from Japan and Korea. Flexible hours, stable internet required.'],
            ['Math Tutor', 'Learning Kiosk Tutorial Center', 'Mabalacat City', 'part_time', 'Education', 'BSEd-MATH', 'Weekend tutoring for high school students preparing for college entrance exams.'],
            ['Site Engineer', 'Megawide Construction', 'New Clark City, Tarlac', 'full_time', 'Construction and Real Estate', 'BSCE', 'Licensed CE. Supervise structural works on a government building project.'],
            ['Junior Electrical Engineer', 'Angeles Electric Corporation', 'Angeles City', 'full_time', 'Energy and Utilities', 'BSEE', 'Distribution line planning and maintenance scheduling. REE license required.'],
            ['Staff Nurse (ER)', 'The Medical City Clark', 'Clark Freeport Zone', 'full_time', 'Healthcare', 'BSN', 'PRC-licensed nurse with BLS/ACLS. Fresh passers welcome for our ER residency.'],
            ['Company Nurse', 'Texas Instruments Clark', 'Clark Freeport Zone', 'full_time', 'Healthcare', 'BSN', 'Occupational health clinic for 2,000 employees. Day shift.'],
            ['Registered Nurse — UK NHS', 'NHS Trust UK (via licensed agency)', 'United Kingdom', 'full_time', 'Healthcare', 'BSN', 'Two years of hospital experience and IELTS/OET. Agency handles visa; no placement fee.'],
            ['HR Assistant', 'Concentrix', 'Clark Freeport Zone', 'full_time', 'Information Technology and BPO', 'BSPsych,BSBA-MM', 'Recruitment screening, onboarding and employee records. Psychometrician a plus.'],
            ['Security Supervisor', 'Lockheed Security Agency', 'Angeles City', 'full_time', 'Law Enforcement and Security', 'BSCrim', 'Supervise guards across three sites. Criminologist license preferred.'],
            ['Administrative Aide IV', 'City Government of Mabalacat', 'Mabalacat City', 'contractual', 'Government and Public Administration', '', 'Civil Service eligible. Records management and frontline service at City Hall.'],
            ['Customer Service Representative', 'Teleperformance', 'Angeles City', 'full_time', 'Information Technology and BPO', '', 'Voice account, US clients. Good English, any degree. Sign-on bonus.'],
            ['Software Engineering Intern', 'Clarkfield Software Solutions', 'Clark Freeport Zone', 'internship', 'Information Technology and BPO', 'BSIT,BSCS', 'Paid 3-month internship for 2026 graduates, possible full-time offer.'],
            ['Psychometrician', 'Mind Matters Wellness Center', 'City of San Fernando', 'full_time', 'Healthcare', 'BSPsych', 'Administer and score psychological tests. RPm license required.'],
            // A real further-studies opportunity for education graduates (links to the university's own page)
            ['Graduate studies abroad: Education and teaching', 'Deakin University (Australia)', 'Melbourne, Australia', 'full_time', 'Education', 'BEEd,BSEd-ENG,BSEd-MATH', 'Master of Teaching and education degrees for international students, with guaranteed school placements and scholarships for eligible students. See costs, duration and how to apply on the university page.', 'https://www.deakin.edu.au/international-students/choosing-your-degree/education-and-teaching'],
        ];
        $posters = $this->db->table('alumni_profiles')->select('user_id')->where('verification_status', 'verified')->orderBy('id')->limit(200)->get()->getResultArray();
        foreach ($jobs as $i => $job) {
            [$title, $company, $loc, $type, $industry, $tags, $blurb] = $job;
            $pending = $i % 9 === 4;
            $created = $faker->dateTimeBetween($pending ? '-5 days' : '-40 days', $pending ? 'now' : '-6 days')->format('Y-m-d H:i:s');
            $this->db->table('job_posts')->insert([
                'posted_by' => $i % 5 === 0 ? $officer : $faker->randomElement($posters)['user_id'],
                'company' => $company, 'title' => $title, 'industry_id' => $ind[$industry] ?? null, 'program_tags' => $tags ?: null,
                'description' => isset($job[7]) ? $blurb : $blurb . "\n\nQualifications:\n• Graduate of a related course\n• Willing to work on-site in {$loc}\n• Good communication skills\n\nWhat we offer:\n• Competitive pay and government-mandated benefits\n• HMO from day one\n• Training and career growth",
                'location' => $loc, 'employment_type' => $type,
                'apply_url' => $job[7] ?? \App\Libraries\JobLinks::jobstreet($title, $loc), // real searches; see JobLinks
                'apply_email' => $i % 2 && empty($job[7]) ? 'hr@' . url_title($company, '', true) . '.example.test' : null,
                'status' => $pending ? 'pending' : 'approved', 'reviewed_by' => $pending ? null : $officer,
                'expires_at' => date('Y-m-d', strtotime($created . ' +60 days')), 'created_at' => $created, 'updated_at' => $created,
            ]);
        }
    }
}
