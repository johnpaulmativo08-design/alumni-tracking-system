<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

/**
 * Portal content: alumni stories, community posts (a couple reported), document requests at every
 * stage, contact messages, notifications, and a share of alumni who opted into the public
 * directory (headline taken from their current job). Runs once.
 */
class PortalSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('alumni_stories')->countAllResults() > 0) {
            return;
        }
        $faker = Factory::create('en_PH');
        $faker->seed(9090);
        $officer = $this->db->table('users')->where('username', 'officer')->get()->getRow()->id ?? null;
        $now     = date('Y-m-d H:i:s');

        // Alumni whose real career records match each story
        $pick = function (string $program, string $statusLike, ?string $location = null, ?string $sex = null, array $titles = []) {
            $b = $this->db->table('alumni_profiles ap')->select('ap.id, ap.first_name, ap.last_name, ap.batch_year, ap.program_id, e.position, e.employer_name, e.country')
                ->join('programs p', 'p.id = ap.program_id')->join('employment_records e', 'e.alumni_id = ap.id AND e.is_current = 1')
                ->where('ap.verification_status', 'verified')->where('p.code', $program)->where('e.employment_status', $statusLike);
            if ($location) {
                $b->where('e.location_type', $location);
            }
            if ($sex) {
                $b->where('ap.sex', $sex);
            }
            if ($titles) {
                $b->groupStart();
                foreach ($titles as $t) {
                    $b->orLike('e.position', $t);
                }
                $b->groupEnd();
            }

            return $b->orderBy('ap.batch_year')->get()->getRow();
        };

        $stories = [
            ['BSN', 'employed', 'abroad', 'female', ['Nurse'], 'From the BSN skills lab to an ICU abroad', 'She spent her first year in a provincial hospital, passed the licensure exam on the first try, and now trains new nurses in the ICU.',
                "I still remember my first return demonstration in the skills lab. My hands were shaking, and my clinical instructor told me to slow down and talk to the mannequin like a real patient.\n\nThat advice followed me everywhere — to my first job in Pampanga, through the licensure exam, and to the intensive care unit where I work now.\n\nTo the nursing students reading this: the long duty hours are worth it. The values you learn at Northbridge — compassion, discipline, and genuine care — travel with you wherever you go."],
            ['BSIT', 'employed', 'local', 'male', ['Developer', 'Engineer'], 'Building software in Clark, one internship at a time', 'An internship in third year turned into a full-time role — and now he mentors interns himself.',
                "My OJT was supposed to be three months of fixing bugs. By the end, the team asked me to stay part-time until graduation.\n\nWhat helped most was the capstone project. We built a real system for a barangay health center, with real users and real deadlines. Interviewers kept asking about it.\n\nNow I run our company's internship program, and every year I make sure there are Northbridge students in it."],
            ['BSA', 'employed', null, 'female', ['Audit', 'Accountant', 'Tax'], 'Passing the CPA board — and finding her place in audit', 'After two attempts and a lot of coffee, she is now a senior associate at one of the country\'s largest audit firms.',
                "I failed my first CPA board exam. I want to say that plainly because so many of us are afraid to admit it.\n\nThe second time, I studied with three classmates from our batch every weekend at the university library. We quizzed each other until closing time.\n\nWhen the results came out, all four of us passed. We still meet every December at the homecoming."],
            ['BEEd', 'employed', null, 'female', ['Teacher'], 'Teaching in the same town where she grew up', 'A public school teacher on giving back to the community — and why she answers the tracer study every year.',
                "Every morning I walk past the elementary school I attended as a child. Now I teach Grade 4 there.\n\nThe Education program prepared me for the classroom, but the alumni network prepared me for everything else: lesson-plan sharing, LET review groups, and colleagues who answer messages at midnight.\n\nI answer the tracer study every year because I want future teachers to have even better training than I did."],
            ['BSCE', 'employed', null, 'male', ['Engineer'], 'Engineering the roads of New Clark City', 'A site engineer on the projects reshaping Central Luzon, and the professors who pushed him to aim higher.',
                "During our structural design class, our professor made us defend every assumption out loud. It was terrifying then; it is my daily routine now.\n\nOn site, nobody accepts a number without a reason. Northbridge taught me to give one.\n\nI hope more engineering students join the alumni site visits — seeing real projects changed how I studied."],
            ['BSHM', 'employed', 'abroad', 'female', [], 'From the university kitchen to cruise ships across the world', 'A hospitality graduate on discipline, service, and the first time she saw the fjords of Norway.',
                "Our culinary lab instructor insisted on mise en place for everything — even making coffee. On a cruise ship serving three thousand guests, that habit saved me every single day.\n\nI have now worked on four ships and visited more than thirty countries. Wherever I go, I meet other Filipino crew, and more often than you would think, another Northbridger."],
        ];
        foreach ($stories as $i => [$code, $st, $loc, $sex, $titles, $title, $excerpt, $body]) {
            $a   = $pick($code, $st, $loc, $sex, $titles) ?? $pick($code, $st, null, $sex, $titles) ?? $pick($code, $st, null, $sex);
            $pub = date('Y-m-d H:i:s', strtotime('-' . (8 + $i * 11) . ' days'));
            $this->db->table('alumni_stories')->insert([
                'alumni_id' => $a->id ?? null, 'title' => $title, 'slug' => url_title($title, '-', true), 'excerpt' => $excerpt, 'body' => $body,
                'person_name' => $a ? "{$a->first_name} {$a->last_name}" : null,
                'person_role' => $a ? $a->position . ($a->country && $a->country !== 'Philippines' ? ', ' . $a->country : '') : null,
                'program_id' => $a->program_id ?? null, 'batch_year' => $a->batch_year ?? null,
                'is_featured' => (int) ($i === 0), 'status' => 'published', 'published_at' => $pub, 'created_by' => $officer, 'created_at' => $pub, 'updated_at' => $pub,
            ]);
        }

        // Public directory opt-ins (about 15% of verified alumni), with a headline from their job
        $ver = $this->db->table('alumni_profiles ap')->select('ap.id, e.position, e.employer_name')
            ->join('employment_records e', 'e.alumni_id = ap.id AND e.is_current = 1', 'left')->where('ap.verification_status', 'verified')->get()->getResult();
        foreach ($ver as $v) {
            if ($faker->boolean(15)) {
                $this->db->table('alumni_profiles')->where('id', $v->id)->update(['privacy_public' => 1,
                    'headline' => $v->position && $v->employer_name ? mb_substr("{$v->position} at {$v->employer_name}", 0, 160) : null]);
            }
        }

        // Community posts
        $posts = [
            ['achievement', 'Passed the Nurse Licensure Examination! Thank you to my clinical instructors and to everyone in our review group. Next stop: our ER residency program.'],
            ['opportunity', 'Our team in Clark is hiring two junior developers. Fresh grads welcome — I posted the details on the alumni job board. Message me if you have questions!'],
            ['update', 'Five years since graduation and I finally visited campus again. The new library wing is beautiful. Who else is going to the homecoming?'],
            ['question', 'Anyone here who took the LET while working full time? Looking for tips on review centers and study schedules.'],
            ['achievement', 'Just got promoted to team lead at our BPO site. Grateful for the communication skills training we had in college.'],
            ['update', 'Started my MBA this semester while working. Tiring but worth it. Shout-out to the BSBA batchmates who encouraged me.'],
            ['question', 'Engineering alumni: is it worth taking the site visit to New Clark City? Thinking of joining next month.'],
            ['opportunity', 'Our school in Angeles is looking for a Grade 4 adviser and a Math teacher. LET passers preferred. Details on the job board.'],
            ['achievement', 'Became a Registered Electrical Engineer! Took two attempts but we made it. Laban lang, future REEs.'],
            ['update', 'Working in Singapore for a year now. Happy to share tips with alumni planning to work here — Filipino community is strong.'],
            ['question', 'How do I request an alumni certificate for a job application? Just found the Document requests page — has anyone used it?'],
            ['update', 'Our batch is planning a reunion in January. If you are from Batch 2021, check the Events page and RSVP!'],
        ];
        $authors = $this->db->table('alumni_profiles')->select('id')->where('verification_status', 'verified')->orderBy('id')->limit(400)->get()->getResult();
        foreach ($posts as $i => [$kind, $body]) {
            $at = $faker->dateTimeBetween('-25 days', '-2 hours')->format('Y-m-d H:i:s');
            $this->db->table('community_posts')->insert(['alumni_id' => $faker->randomElement($authors)->id, 'kind' => $kind, 'body' => $body, 'created_at' => $at, 'updated_at' => $at]);
        }
        // Two posts with a report so moderation has work
        $spamAuthor = $faker->randomElement($authors)->id;
        $at = date('Y-m-d H:i:s', strtotime('-1 day'));
        $this->db->table('community_posts')->insert(['alumni_id' => $spamAuthor, 'kind' => 'opportunity', 'body' => 'EARN 50K A WEEK FROM HOME!!! Just pay a small registration fee and message me for the link.', 'report_count' => 3, 'created_at' => $at, 'updated_at' => $at]);
        $sid = $this->db->insertID();
        foreach (array_slice($authors, 0, 3) as $r) {
            $this->db->table('community_reports')->insert(['post_id' => $sid, 'reporter_id' => $r->id, 'reason' => 'Spam or scam', 'created_at' => $at]);
        }

        // Document requests at each stage
        $types = ['alumni_certificate', 'good_moral', 'transcript_copy', 'diploma_copy', 'alumni_id_card'];
        $purp  = ['Employment requirement', 'Graduate school application', 'Board exam application', 'Visa application', 'Personal copy', 'Promotion requirement'];
        foreach (array_slice($authors, 20, 22) as $i => $a) {
            $status = ['pending', 'pending', 'pending', 'processing', 'processing', 'ready', 'released', 'released', 'declined'][$i % 9];
            $at     = $faker->dateTimeBetween('-20 days', '-1 hour')->format('Y-m-d H:i:s');
            $this->db->table('document_requests')->insert([
                'alumni_id' => $a->id, 'document_type' => $faker->randomElement($types), 'purpose' => $faker->randomElement($purp), 'copies' => $faker->numberBetween(1, 3),
                'delivery' => $faker->randomElement(['pickup', 'pickup', 'courier', 'email']), 'status' => $status,
                'staff_note' => $status === 'declined' ? 'Please settle your library clearance first, then request again.' : ($status === 'ready' ? 'Ready at the Alumni Office window 2.' : null),
                'handled_by' => $status === 'pending' ? null : $officer, 'created_at' => $at, 'updated_at' => $at,
            ]);
        }

        // Contact messages
        $msgs = [
            ['Ramon Dizon', 'general', 'Good day! I graduated in 1998 and I am not in your graduate list. How can I join the alumni network?'],
            ['Liza Manalang', 'records', 'I need a certified copy of my diploma for a visa application. Can it be couriered to Cebu?'],
            ['Clarkfield Software Solutions HR', 'partnership', 'We would like to partner with the Alumni Office for a career fair in February. Who should we coordinate with?'],
            ['Jerome Sangalang', 'account', 'My student number is not being accepted at sign-up. I graduated in 2019 from BSCE.'],
            ['Marites Canlas', 'events', 'Is the Grand Homecoming open to family members? Also, is there parking on campus?'],
        ];
        foreach ($msgs as $i => [$name, $topic, $m]) {
            $this->db->table('contact_messages')->insert(['name' => $name, 'email' => strtolower(preg_replace('/[^a-z]+/i', '.', $name)) . '@example.test', 'topic' => $topic,
                'message' => $m, 'status' => $i < 3 ? 'new' : ($i === 3 ? 'read' : 'replied'), 'created_at' => date('Y-m-d H:i:s', strtotime('-' . ($i * 19 + 3) . ' hours'))]);
        }

        // Notifications for the demo alumna
        $maria = $this->db->table('alumni_profiles')->where('student_no', '2018-00123')->get()->getRow();
        if ($maria) {
            foreach ([
                ['broadcast', 'Graduate Tracer Study 2026 is open', 'It takes about five minutes and closes December 15.', '/alumni/surveys', '-2 days', null],
                ['event', 'Grand Alumni Homecoming — December 13', 'RSVP so we can save you a seat.', '/alumni/events', '-1 day', null],
                ['verification', 'Welcome! Your alumni account is verified.', 'Surveys, events, the directory and document requests are now open to you.', '/alumni', '-30 days', '-29 days'],
            ] as [$type, $title, $body, $url, $when, $read]) {
                $this->db->table('notifications')->insert(['user_id' => $maria->user_id, 'type' => $type, 'title' => $title, 'body' => $body, 'url' => $url,
                    'created_at' => date('Y-m-d H:i:s', strtotime($when)), 'read_at' => $read ? date('Y-m-d H:i:s', strtotime($read)) : null]);
            }
        }
    }
}
