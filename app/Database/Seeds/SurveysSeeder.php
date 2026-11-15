<?php

namespace App\Database\Seeds;

use App\Libraries\SurveyTemplates;
use CodeIgniter\Database\Seeder;
use Faker\Factory;

/**
 * Two CHED tracer studies (2025 closed, 2026 open) with answers that agree with each respondent's
 * employment records, plus a short homecoming interest poll. Runs once.
 */
class SurveysSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('surveys')->countAllResults() > 0) {
            return;
        }
        $faker = Factory::create('en_PH');
        $faker->seed(777);
        $officer = $this->db->table('users')->where('username', 'officer')->get()->getRow()->id ?? null;
        $now     = date('Y-m-d H:i:s');

        $mk = function (array $s) use ($officer, $now): int {
            $this->db->table('surveys')->insert($s + ['created_by' => $officer, 'created_at' => $now, 'updated_at' => $now]);

            return (int) $this->db->insertID();
        };

        $gts2025 = $mk(['title' => 'Graduate Tracer Study 2025', 'description' => 'Help Northbridge improve its programs. Your answers are confidential and reported only in totals.',
            'is_ched_tracer' => 1, 'status' => 'closed', 'opens_at' => '2025-06-01 00:00:00', 'closes_at' => '2025-09-30 23:59:59', 'target_batch_from' => 2018, 'target_batch_to' => 2024]);
        SurveyTemplates::apply($gts2025, SurveyTemplates::ched());

        $gts2026 = $mk(['title' => 'Graduate Tracer Study 2026', 'description' => 'Our yearly check-in with graduates. It takes about five minutes and directly informs CHED accreditation and curriculum reviews.',
            'is_ched_tracer' => 1, 'status' => 'open', 'opens_at' => '2026-10-01 00:00:00', 'closes_at' => '2026-12-15 23:59:59', 'target_batch_from' => 2020, 'target_batch_to' => 2025]);
        SurveyTemplates::apply($gts2026, SurveyTemplates::ched());

        $poll = $mk(['title' => 'Homecoming 2026: what would you like?', 'description' => 'Two quick questions to plan this year\'s Grand Alumni Homecoming.',
            'is_ched_tracer' => 0, 'status' => 'open', 'opens_at' => '2026-10-15 00:00:00', 'closes_at' => '2026-12-05 23:59:59']);
        SurveyTemplates::apply($poll, [
            ['code' => 'hc_attend', 'text' => 'Will you attend the Grand Alumni Homecoming on December 13?', 'type' => 'single', 'required' => true, 'options' => ['Yes, definitely', 'Maybe', 'No, but keep me posted']],
            ['code' => 'hc_activities', 'text' => 'Which activities would you enjoy?', 'type' => 'multiple', 'required' => false, 'options' => ['Batch reunions', 'Career talks', 'Sports fest', 'Campus tour', 'Awards night', 'Job fair']],
        ]);

        $this->answerTracer($gts2025, 2018, 2024, 0.68, '2025-06-01', '2025-09-30', $faker);
        $this->answerTracer($gts2026, 2020, 2025, 0.31, '2026-10-01', '2026-11-14', $faker);
        $this->answerPoll($poll, 0.18, $faker);
    }

    private function answerTracer(int $surveyId, int $from, int $to, float $rate, string $start, string $end, $faker): void
    {
        $q   = $this->questionMap($surveyId);
        $alm = $this->db->table('alumni_profiles ap')->select('ap.id, ap.batch_year, ap.created_at')
            ->where('ap.verification_status', 'verified')->where('ap.batch_year >=', $from)->where('ap.batch_year <=', $to)
            ->where('ap.created_at <', $end . ' 23:59:59')->get()->getResult();

        foreach ($alm as $a) {
            if ($faker->randomFloat(3, 0, 1) > $rate) {
                continue;
            }
            $jobs    = $this->db->table('employment_records')->where('alumni_id', $a->id)->orderBy('start_date')->get()->getResult();
            $current = null;
            $first   = null;
            foreach ($jobs as $j) {
                if (in_array($j->employment_status, ['employed', 'self_employed'], true)) {
                    $first ??= $j;
                }
                if ($j->is_current) {
                    $current = $j;
                }
            }
            $working = $current && in_array($current->employment_status, ['employed', 'self_employed'], true);
            $elig    = $this->db->table('eligibilities')->where('alumni_id', $a->id)->get()->getRow();
            $ans     = [];

            $ans[] = ['reasons_course', $faker->randomElements([0, 1, 2, 5, 6, 7, 9, 10, 11, 12], $faker->numberBetween(1, 3))];
            if ($elig) {
                $ans[] = ['exams_passed', null, $elig->name . ', ' . date('F Y', strtotime($elig->date_passed)) . ', ' . $elig->rating . '%'];
            }
            if ($current && $current->employment_status === 'further_studies') {
                $ans[] = ['advanced_reason', [1]];
                $ans[] = ['trainings', null, $faker->randomElement(['Master\'s units in progress', 'Graduate studies, first year', 'Law school, ongoing'])];
            } elseif ($faker->boolean(25)) {
                $ans[] = ['trainings', null, $faker->randomElement(['TESDA Bookkeeping NC III, 3 months', 'Google Data Analytics Certificate, 6 months', 'Basic Life Support training, Philippine Red Cross', 'Teacher Induction Program, DepEd', 'Customer service bootcamp, 2 weeks'])];
                $ans[] = ['advanced_reason', [1]];
            }

            $ans[] = ['employed_now', [$working ? 0 : ($first ? 1 : 2)]];
            if (! $working) {
                $reason = match ($current->employment_status ?? 'unemployed') { 'further_studies' => 0, 'not_seeking' => 1, default => $faker->randomElement([3, 4, 3]) };
                $ans[]  = ['not_employed_reason', [$reason]];
            } else {
                $ans[] = ['employment_status', [match ($current->employment_type) { 'regular' => 0, 'probationary' => 1, 'contractual' => 3, 'business_owner', 'freelance' => 4, default => 2 }]];
                $ans[] = ['occupation', null, $current->position];
                $ans[] = ['work_place', [$current->location_type === 'abroad' ? 1 : 0]];
                $ans[] = ['first_job', [$first && $first->id === $current->id ? 0 : 1]];
            }
            if ($first) {
                $m     = (int) $first->months_to_first_job;
                $ans[] = ['job_related', [$first->is_course_related ? 0 : 1]];
                $ans[] = ['first_job_wait', [$m < 1 ? 0 : ($m <= 6 ? 1 : ($m <= 11 ? 2 : ($m < 24 ? 3 : ($m < 36 ? 4 : 5))))]];
                $ans[] = ['how_found', $faker->randomElements([0, 1, 2, 3, 4, 6, 7, 7], $faker->numberBetween(1, 2))];
                $ans[] = ['initial_income', [min(4, max(0, array_search($first->monthly_income_range ?? '10k_20k', ['below_10k', '10k_20k', '20k_30k', '30k_50k', '50k_80k', 'above_80k'], true) - ($first->id === ($current->id ?? 0) ? 0 : 1)))]];
                $ans[] = ['competencies', $faker->randomElements([0, 1, 2, 3, 4, 5], $faker->numberBetween(2, 4))];
            }
            $relevant = $first ? (bool) $first->is_course_related || $faker->boolean(40) : $faker->boolean(70);
            $ans[]    = ['curriculum_relevant', [$relevant ? 0 : 1]];
            $ans[]    = ['satisfaction', null, (string) ($relevant ? $faker->randomElement([3, 4, 4, 4, 5, 5]) : $faker->randomElement([2, 3, 3, 4]))];
            if ($faker->boolean(35)) {
                $ans[] = ['suggestions', null, $faker->randomElement([
                    'More hands-on projects and industry immersion before graduation.', 'Update the laboratory equipment and software licenses.',
                    'Add more board exam review sessions in the final year.', 'Teach more soft skills: interviews, emails, presentations.',
                    'Longer OJT with partner companies, please.', 'Include data analytics and AI tools in the curriculum.',
                    'More career fairs on campus and alumni mentoring.', 'Offer English proficiency and IELTS preparation for those going abroad.',
                ])];
            }

            $submitted = $faker->dateTimeBetween(max($start, substr($a->created_at, 0, 10)), $end)->format('Y-m-d H:i:s');
            $this->db->table('survey_responses')->insert(['survey_id' => $surveyId, 'alumni_id' => $a->id, 'submitted_at' => $submitted]);
            $rid = (int) $this->db->insertID();
            $this->insertAnswers($rid, $q, $ans);
        }
    }

    private function answerPoll(int $surveyId, float $rate, $faker): void
    {
        $q = $this->questionMap($surveyId);
        foreach ($this->db->table('alumni_profiles')->select('id')->where('verification_status', 'verified')->get()->getResult() as $a) {
            if ($faker->randomFloat(3, 0, 1) > $rate) {
                continue;
            }
            $this->db->table('survey_responses')->insert(['survey_id' => $surveyId, 'alumni_id' => $a->id, 'submitted_at' => $faker->dateTimeBetween('2026-10-15', '2026-11-14')->format('Y-m-d H:i:s')]);
            $this->insertAnswers((int) $this->db->insertID(), $q, [
                ['hc_attend', [$faker->randomElement([0, 0, 1, 1, 2])]],
                ['hc_activities', $faker->randomElements([0, 0, 1, 2, 3, 4, 5], $faker->numberBetween(1, 3))],
            ]);
        }
    }

    /** code => [question id, option ids by position] */
    private function questionMap(int $surveyId): array
    {
        $map = [];
        foreach ($this->db->table('survey_questions')->where('survey_id', $surveyId)->get()->getResult() as $q) {
            $map[$q->code] = [(int) $q->id, array_map('intval', array_column($this->db->table('survey_options')->where('question_id', $q->id)->orderBy('sort_order')->get()->getResultArray(), 'id'))];
        }

        return $map;
    }

    private function insertAnswers(int $rid, array $q, array $ans): void
    {
        $rows = [];
        foreach ($ans as $a) {
            [$code, $optIdx] = $a;
            [$qid, $opts]    = $q[$code];
            if ($optIdx === null) {
                $rows[] = ['response_id' => $rid, 'question_id' => $qid, 'option_id' => null, 'answer_text' => $a[2]];
            } else {
                foreach (array_unique($optIdx) as $i) {
                    $rows[] = ['response_id' => $rid, 'question_id' => $qid, 'option_id' => $opts[$i], 'answer_text' => null];
                }
            }
        }
        $this->db->table('survey_answers')->insertBatch($rows);
    }
}
