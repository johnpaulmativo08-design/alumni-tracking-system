<?php

namespace App\Libraries;

/**
 * Builds the two official reports from the database (used by the screens, Excel and PDF exports):
 *
 * 1. Employment rate per program — from alumni career records (current status of verified alumni).
 *    Employment rate = (employed + self-employed) ÷ alumni in the labor force
 *    (labor force excludes those in further studies and those not seeking work).
 *
 * 2. CHED graduate employability — from answers to a CHED tracer survey (question codes).
 *
 * Every query respects the dean's college scope (Scope).
 */
class ReportService
{
    /** @return array{rows: list<array>, total: array, filters: array} */
    public function employment(array $f): array
    {
        $db    = db_connect();
        $group = ($f['group'] ?? 'program') === 'batch' ? 'batch' : 'program';
        $key   = $group === 'batch' ? 'ap.batch_year' : 'p.code';

        $b = $db->table('alumni_profiles ap')
            ->select("{$key} AS label, " . ($group === 'program' ? 'MAX(p.name) AS name, ' : '') . "
                COUNT(*) AS traced,
                SUM(e.employment_status = 'employed') AS employed,
                SUM(e.employment_status = 'self_employed') AS self_employed,
                SUM(e.employment_status = 'unemployed') AS unemployed,
                SUM(e.employment_status = 'further_studies') AS studying,
                SUM(e.employment_status = 'not_seeking') AS not_seeking,
                SUM(e.employment_status IS NULL) AS no_record,
                SUM(e.employment_status IN ('employed','self_employed') AND e.is_course_related = 1) AS related,
                SUM(e.employment_status IN ('employed','self_employed') AND e.location_type = 'abroad') AS abroad", false)
            ->join('programs p', 'p.id = ap.program_id')
            ->join('employment_records e', 'e.alumni_id = ap.id AND e.is_current = 1', 'left')
            ->where('ap.verification_status', 'verified')->where('ap.deleted_at', null);
        $this->filters($b, $f, 'ap.batch_year');
        $rows = $b->groupBy($key)->orderBy($key, $group === 'batch' ? 'DESC' : 'ASC')->get()->getResultArray();

        // Graduates on record and average months to first job, per group
        $g = $db->table('graduate_records g')->select(($group === 'batch' ? 'g.year_graduated' : 'p.code') . ' AS label, COUNT(*) AS n', false)->join('programs p', 'p.id = g.program_id');
        $this->filters($g, $f, 'g.year_graduated');
        $grads = array_column($g->groupBy('label')->get()->getResultArray(), 'n', 'label');

        $m = $db->table('employment_records e')->select("{$key} AS label, AVG(e.months_to_first_job) AS m", false)
            ->join('alumni_profiles ap', 'ap.id = e.alumni_id')->join('programs p', 'p.id = ap.program_id')
            ->where('ap.verification_status', 'verified')->where('e.months_to_first_job IS NOT NULL');
        $this->filters($m, $f, 'ap.batch_year');
        $months = array_column($m->groupBy($key)->get()->getResultArray(), 'm', 'label');

        $sum = ['label' => 'All', 'name' => 'All programs', 'graduates' => 0, 'traced' => 0, 'employed' => 0, 'self_employed' => 0, 'unemployed' => 0,
            'studying' => 0, 'not_seeking' => 0, 'no_record' => 0, 'related' => 0, 'abroad' => 0];
        foreach ($rows as &$r) {
            $r['graduates'] = (int) ($grads[$r['label']] ?? 0);
            $r['months']    = isset($months[$r['label']]) ? round((float) $months[$r['label']], 1) : null;
            foreach ($sum as $k => $_) {
                if (! in_array($k, ['label', 'name'], true)) {
                    $sum[$k] += (int) $r[$k];
                }
            }
            $r = $this->rates($r);
        }
        unset($r);
        $allMonths    = array_filter($months, static fn ($v) => $v !== null);
        $sum['months'] = $allMonths ? round(array_sum($allMonths) / count($allMonths), 1) : null;

        return ['rows' => $rows, 'total' => $this->rates($sum), 'group' => $group, 'filters' => $f];
    }

    /** CHED tracer report for one survey. */
    public function ched(int $surveyId, array $f): array
    {
        $db     = db_connect();
        $survey = $db->table('surveys')->where('id', $surveyId)->get()->getRow();
        if (! $survey) {
            return ['survey' => null];
        }
        $qid = array_column($db->table('survey_questions')->select('id, code')->where('survey_id', $surveyId)->where('code IS NOT NULL')->get()->getResultArray(), 'id', 'code');

        // Respondents per program
        $r = $db->table('survey_responses r')->select('p.code, COUNT(*) AS n')->join('alumni_profiles ap', 'ap.id = r.alumni_id')
            ->join('programs p', 'p.id = ap.program_id')->where('r.survey_id', $surveyId);
        $this->filters($r, $f, 'ap.batch_year');
        $respondents = array_column($r->groupBy('p.code')->orderBy('p.code')->get()->getResultArray(), 'n', 'code');
        $total       = array_sum($respondents);

        // Targeted (verified alumni in the survey's batch range) per program
        $t = $db->table('alumni_profiles ap')->select('p.code, COUNT(*) AS n')->join('programs p', 'p.id = ap.program_id')->where('ap.verification_status', 'verified');
        if ($survey->target_batch_from) {
            $t->where('ap.batch_year >=', $survey->target_batch_from);
        }
        if ($survey->target_batch_to) {
            $t->where('ap.batch_year <=', $survey->target_batch_to);
        }
        if ($survey->target_program_id) {
            $t->where('ap.program_id', $survey->target_program_id);
        }
        $this->filters($t, $f, 'ap.batch_year');
        $targeted = array_column($t->groupBy('p.code')->get()->getResultArray(), 'n', 'code');

        $dist = fn (string $code) => isset($qid[$code]) ? $this->optionDistribution($surveyId, (int) $qid[$code], $f) : [];

        $employedNow = $dist('employed_now');
        $perProgram  = [];
        if (isset($qid['employed_now'])) {
            $q = $db->table('survey_answers a')->select('p.code, o.sort_order, COUNT(*) AS n')
                ->join('survey_options o', 'o.id = a.option_id')->join('survey_responses r', 'r.id = a.response_id')
                ->join('alumni_profiles ap', 'ap.id = r.alumni_id')->join('programs p', 'p.id = ap.program_id')
                ->where('a.question_id', $qid['employed_now']);
            $this->filters($q, $f, 'ap.batch_year');
            foreach ($q->groupBy(['p.code', 'o.sort_order'])->get()->getResultArray() as $row) {
                $perProgram[$row['code']][(int) $row['sort_order']] = (int) $row['n'];
            }
        }
        $related = $dist('job_related');
        $rows    = [];
        foreach ($respondents as $code => $n) {
            $yes = $perProgram[$code][1] ?? 0;
            $no  = $perProgram[$code][2] ?? 0;
            $nev = $perProgram[$code][3] ?? 0;
            $rows[] = ['code' => $code, 'targeted' => (int) ($targeted[$code] ?? 0), 'respondents' => (int) $n,
                'response_rate' => ! empty($targeted[$code]) ? round($n / $targeted[$code] * 100, 1) : null,
                'employed' => $yes, 'not_employed' => $no, 'never' => $nev,
                'employability' => ($yes + $no + $nev) ? round($yes / ($yes + $no + $nev) * 100, 1) : null];
        }

        $sat = isset($qid['satisfaction']) ? $this->scaleAverage((int) $qid['satisfaction'], $surveyId, $f) : null;

        return [
            'survey'         => $survey,
            'total'          => $total,
            'targeted'       => array_sum($targeted),
            'rows'           => $rows,
            'employed_now'   => $employedNow,
            'status'         => $dist('employment_status'),
            'work_place'     => $dist('work_place'),
            'job_related'    => $related,
            'first_job_wait' => $dist('first_job_wait'),
            'how_found'      => $dist('how_found'),
            'initial_income' => $dist('initial_income'),
            'curriculum'     => $dist('curriculum_relevant'),
            'competencies'   => $dist('competencies'),
            'not_employed'   => $dist('not_employed_reason'),
            'satisfaction'   => $sat,
            'filters'        => $f,
        ];
    }

    /** Surveys flagged as CHED tracer studies (newest first). */
    public function chedSurveys(): array
    {
        return db_connect()->table('surveys')->where('is_ched_tracer', 1)->where('status !=', 'draft')->orderBy('opens_at', 'DESC')->get()->getResult();
    }

    private function optionDistribution(int $surveyId, int $questionId, array $f): array
    {
        $db   = db_connect();
        $opts = $db->table('survey_options')->where('question_id', $questionId)->orderBy('sort_order')->get()->getResult();
        $q    = $db->table('survey_answers a')->select('a.option_id, COUNT(*) AS n')
            ->join('survey_responses r', 'r.id = a.response_id')->join('alumni_profiles ap', 'ap.id = r.alumni_id')->join('programs p', 'p.id = ap.program_id')
            ->where('a.question_id', $questionId)->where('r.survey_id', $surveyId);
        $this->filters($q, $f, 'ap.batch_year');
        $counts = array_column($q->groupBy('a.option_id')->get()->getResultArray(), 'n', 'option_id');

        $r = $db->table('survey_answers a')->select('COUNT(DISTINCT a.response_id) AS n', false)
            ->join('survey_responses r', 'r.id = a.response_id')->join('alumni_profiles ap', 'ap.id = r.alumni_id')->join('programs p', 'p.id = ap.program_id')
            ->where('a.question_id', $questionId);
        $this->filters($r, $f, 'ap.batch_year');
        $answered = (int) $r->get()->getRow()->n;

        $out = [];
        foreach ($opts as $o) {
            $n     = (int) ($counts[$o->id] ?? 0);
            $out[] = ['label' => $o->label, 'n' => $n, 'pct' => $answered ? round($n / $answered * 100, 1) : 0];
        }

        return ['answered' => $answered, 'options' => $out];
    }

    private function scaleAverage(int $questionId, int $surveyId, array $f): ?array
    {
        $q = db_connect()->table('survey_answers a')->select('AVG(CAST(a.answer_text AS UNSIGNED)) AS avg, COUNT(*) AS n', false)
            ->join('survey_responses r', 'r.id = a.response_id')->join('alumni_profiles ap', 'ap.id = r.alumni_id')->join('programs p', 'p.id = ap.program_id')
            ->where('a.question_id', $questionId);
        $this->filters($q, $f, 'ap.batch_year');
        $row = $q->get()->getRow();

        return $row->n ? ['avg' => round((float) $row->avg, 2), 'n' => (int) $row->n] : null;
    }

    private function rates(array $r): array
    {
        $working          = (int) $r['employed'] + (int) $r['self_employed'];
        $labor            = $working + (int) $r['unemployed'];
        $r['working']     = $working;
        $r['rate']        = $labor ? round($working / $labor * 100, 1) : null;
        $r['related_pct'] = $working ? round($r['related'] / $working * 100, 1) : null;
        $r['abroad_pct']  = $working ? round($r['abroad'] / $working * 100, 1) : null;
        $r['traced_pct']  = ! empty($r['graduates']) ? round($r['traced'] / $r['graduates'] * 100, 1) : null;

        return $r;
    }

    private function filters($b, array $f, string $batchCol): void
    {
        Scope::apply($b);
        if (! empty($f['from'])) {
            $b->where("{$batchCol} >=", (int) $f['from']);
        }
        if (! empty($f['to'])) {
            $b->where("{$batchCol} <=", (int) $f['to']);
        }
        if (! empty($f['college'])) {
            $b->where('p.college_id', (int) $f['college']);
        }
    }
}
