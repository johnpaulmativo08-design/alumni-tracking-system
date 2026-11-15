<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

/**
 * Past and upcoming alumni events with RSVPs, and Alumni Office announcements. Runs once.
 */
class EngagementSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('events')->countAllResults() > 0) {
            return;
        }
        $faker = Factory::create('en_PH');
        $faker->seed(1213);
        $officer = $this->db->table('users')->where('username', 'officer')->get()->getRow()->id ?? null;
        $now     = date('Y-m-d H:i:s');

        $events = [
            ['Grand Alumni Homecoming 2026', '2026-12-13 16:00', '2026-12-13 22:00', 'University Gymnasium, Main Campus', 600, "Come home, Northbridgers!\n\nProgram:\n• 4:00 PM — Registration and batch photo booths\n• 5:00 PM — Thanksgiving Mass\n• 6:30 PM — Dinner and awarding of Outstanding Alumni\n• 8:00 PM — Batch presentations and live band\n\nDress code: smart casual in your college color. Bring a friend from your batch!"],
            ['Career Talk: Breaking into Tech in Clark', '2026-11-28 14:00', '2026-11-28 16:30', 'CCS Audio-Visual Room', 120, "Alumni engineers from Clark Freeport software companies share how they landed their first jobs, what interviewers look for, and the skills that matter most.\n\nOpen to all alumni and graduating students."],
            ['Nursing Alumni: Working Abroad Forum', '2026-12-05 09:00', '2026-12-05 12:00', 'CHAS Function Hall', 150, "BSN alumni now working in Saudi Arabia, the UK and Singapore talk about licensure, agencies to trust, and life as an OFW nurse. With a POEA/DMW orientation segment."],
            ['Batch 2021 5th Anniversary Reunion', '2027-01-17 18:00', '2027-01-17 23:00', 'Hilton Clark Sun Valley Resort', 200, "Five years already! Join Batch 2021 for dinner, games and a slideshow of our college days. Registration fee covers dinner; details to follow by email."],
            ['Alumni Fun Run for Scholarships', '2027-02-21 05:30', '2027-02-21 09:00', 'Clark Parade Grounds', 500, "3K, 5K and 10K categories. All proceeds go to the Northbridge Alumni Scholarship Fund for deserving students."],
            ['LET Review Kick-off for Education Alumni', '2027-01-10 08:00', '2027-01-10 12:00', 'CEd Lecture Hall', 80, "Free orientation for BEEd and BSEd alumni taking the March Licensure Examination for Teachers, with study plans from recent topnotchers."],
            ['Job Fair 2026: Clark Freeport Employers', '2026-10-24 09:00', '2026-10-24 16:00', 'University Gymnasium, Main Campus', 1000, 'Over 40 employers from Clark and Metro Manila with on-the-spot interviews.'],
            ['Accountancy Alumni Night', '2026-09-12 18:00', '2026-09-12 22:00', 'Quest Hotel Clark', 150, 'Celebrating our new CPAs and reconnecting with the CBA family.'],
            ['Outstanding Alumni Awards 2026: Nominations Night', '2026-08-22 17:00', '2026-08-22 20:00', 'President\'s Hall', 120, 'Recognizing alumni who made their mark in their profession and community.'],
            ['Engineering Alumni Site Visit: New Clark City', '2026-07-18 07:00', '2026-07-18 15:00', 'New Clark City, Capas, Tarlac', 40, 'A guided tour of ongoing infrastructure projects led by alumni site engineers.'],
            ['Homecoming 2025', '2025-12-14 16:00', '2025-12-14 22:00', 'University Gymnasium, Main Campus', 600, 'Last year\'s grand reunion.'],
            ['Psychology Alumni: Mental Health in the Workplace', '2026-06-20 13:00', '2026-06-20 16:00', 'CHAS Function Hall', 100, 'A talk and workshop by psychometrician alumni working in HR and BPO.'],
        ];
        $verified = $this->db->table('alumni_profiles')->select('id, program_id, batch_year')->where('verification_status', 'verified')->get()->getResult();
        $programs = array_column($this->db->table('programs')->get()->getResultArray(), 'code', 'id');
        $focus    = ['Career Talk' => ['BSIT', 'BSCS'], 'Nursing' => ['BSN'], 'Batch 2021' => 2021, 'LET Review' => ['BEEd', 'BSEd-ENG', 'BSEd-MATH'], 'Accountancy' => ['BSA'], 'Engineering' => ['BSCE', 'BSEE'], 'Psychology' => ['BSPsych']];

        foreach ($events as [$title, $start, $end, $venue, $cap, $desc]) {
            $this->db->table('events')->insert(['title' => $title, 'description' => $desc, 'venue' => $venue, 'starts_at' => $start . ':00', 'ends_at' => $end . ':00',
                'capacity' => $cap, 'status' => 'published', 'created_by' => $officer, 'created_at' => $now, 'updated_at' => $now]);
            $eid = (int) $this->db->insertID();

            $only = null;
            foreach ($focus as $k => $codes) {
                if (str_contains($title, $k)) {
                    $only = $codes;
                }
            }
            $pool = array_values(array_filter($verified, static fn ($a) => $only === null || $only === [] || (is_int($only) ? (int) $a->batch_year === $only : in_array($programs[$a->program_id], $only, true))));
            $want = min(count($pool), (int) ($cap * $faker->randomFloat(2, 0.35, 0.8)));
            $rows = [];
            foreach ($faker->randomElements($pool, $want) as $a) {
                $rows[] = ['event_id' => $eid, 'alumni_id' => $a->id, 'status' => $faker->randomElement(['going', 'going', 'going', 'maybe', 'not_going']), 'created_at' => $now, 'updated_at' => $now];
            }
            if ($rows) {
                $this->db->table('event_rsvps')->insertBatch($rows);
            }
        }

        $ann = [
            ['Graduate Tracer Study 2026 is now open', "Dear alumni,\n\nThe 2026 Graduate Tracer Study is open until December 15 for Batches 2020 to 2025. It takes about five minutes and directly informs our CHED accreditation and curriculum reviews.\n\nLog in and open Surveys to answer. Thank you!", '2026-10-01 08:00', 1],
            ['Save the date: Grand Alumni Homecoming, December 13', "Mark your calendars! This year's homecoming honors our Outstanding Alumni and celebrates the silver and golden jubilarians. RSVP in the Events tab so we can prepare enough seats.", '2026-10-20 09:00', 1],
            ['New: Alumni Job Board', 'Hiring? Post openings at your company for fellow Northbridgers. Looking? Browse jobs shared by alumni in the Jobs tab. All posts are reviewed by the Alumni Office.', '2026-11-03 10:00', 0],
            ['Congratulations to our new CPAs!', 'Northbridge posted an 82% first-time passing rate in the October 2026 CPA Licensure Examination, well above the national average. Congratulations to our BSA alumni!', '2026-10-28 15:00', 0],
            ['Alumni ID cards now available', 'Verified alumni may claim their alumni ID at the Alumni Office (Admin Building, 2nd floor) on weekdays, 8 AM to 5 PM. Bring one valid ID.', '2026-09-15 09:00', 0],
            ['Nominate an Outstanding Alumnus', 'Know a fellow graduate making a difference? Nominations for the 2026 Outstanding Alumni Awards are open until November 20. Email alumni@northbridge.test with their name, batch and story.', '2026-08-10 09:00', 0],
            ['Scholarship Fund reaches ₱1.2 million', 'Thanks to your donations and the Fun Run, the Alumni Scholarship Fund now supports 24 students this school year.', '2026-07-01 09:00', 0],
            ['Office hours during the holidays', 'The Alumni Office will be closed from December 24 to January 2. Online services remain available.', '2026-12-10 09:00', 0],
        ];
        foreach ($ann as [$t, $b, $p, $pin]) {
            $this->db->table('announcements')->insert(['title' => $t, 'body' => $b, 'audience' => 'all', 'is_pinned' => $pin, 'published_at' => $p . ':00',
                'created_by' => $officer, 'created_at' => $now, 'updated_at' => $now]);
        }
    }
}
