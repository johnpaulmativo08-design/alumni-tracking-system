<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use App\Libraries\SurveyTemplates;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Tracer survey management: list, create/edit settings and targeting, question builder,
 * CHED template, results with per-question charts, and CSV export of responses.
 */
class Surveys extends BaseController
{
    public function index(): string
    {
        $db   = db_connect();
        $rows = $db->table('surveys s')
            ->select('s.*, p.code AS program_code, (SELECT COUNT(*) FROM survey_responses r WHERE r.survey_id = s.id) AS responses, (SELECT COUNT(*) FROM survey_questions q WHERE q.survey_id = s.id) AS questions')
            ->join('programs p', 'p.id = s.target_program_id', 'left')
            ->orderBy("FIELD(s.status, 'open', 'draft', 'closed')", '', false)->orderBy('s.created_at', 'DESC')
            ->get()->getResult();
        foreach ($rows as $r) {
            $r->targeted = $this->targetCount($r);
        }

        return view('admin/surveys/index', ['title' => 'Tracer surveys', 'rows' => $rows]);
    }

    public function form(?int $id = null): string
    {
        return view('admin/surveys/form', [
            'title'    => $id ? 'Survey settings' : 'New survey',
            'survey'   => $id ? $this->find($id) : null,
            'programs' => array_column(db_connect()->table('programs')->orderBy('code')->get()->getResultArray(), 'name', 'id'),
        ]);
    }

    public function save(?int $id = null): RedirectResponse
    {
        if ($id) {
            $this->find($id);
        }
        $rules = [
            'title'             => 'required|max_length[200]',
            'description'       => 'permit_empty|max_length[2000]',
            'status'            => 'required|in_list[draft,open,closed]',
            'opens_at'          => 'permit_empty|valid_date[Y-m-d]',
            'closes_at'         => 'permit_empty|valid_date[Y-m-d]',
            'target_batch_from' => 'permit_empty|is_natural|greater_than[1949]|less_than_equal_to[' . date('Y') . ']',
            'target_batch_to'   => 'permit_empty|is_natural|greater_than[1949]|less_than_equal_to[' . date('Y') . ']',
            'target_program_id' => 'permit_empty|is_not_unique[programs.id]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('field_errors', $this->validator->getErrors())->with('error', 'Please fix the highlighted fields.');
        }
        $p = fn ($k) => ($v = trim((string) $this->request->getPost($k))) === '' ? null : $v;
        if ($p('opens_at') && $p('closes_at') && $p('closes_at') < $p('opens_at')) {
            return redirect()->back()->withInput()->with('field_errors', ['closes_at' => 'Closing date must be after the opening date.']);
        }

        $data = [
            'title' => $p('title'), 'description' => $p('description'), 'status' => $p('status'),
            'is_ched_tracer' => (int) $this->request->getPost('is_ched_tracer'),
            'opens_at' => $p('opens_at') ? $p('opens_at') . ' 00:00:00' : null,
            'closes_at' => $p('closes_at') ? $p('closes_at') . ' 23:59:59' : null,
            'target_batch_from' => $p('target_batch_from'), 'target_batch_to' => $p('target_batch_to'),
            'target_program_id' => $p('target_program_id'), 'updated_at' => date('Y-m-d H:i:s'),
        ];
        $db = db_connect();
        if ($id) {
            $db->table('surveys')->where('id', $id)->update($data);
        } else {
            $db->table('surveys')->insert($data + ['created_by' => auth()->id(), 'created_at' => date('Y-m-d H:i:s')]);
            $id = (int) $db->insertID();
            if ($this->request->getPost('use_template') === 'ched') {
                SurveyTemplates::apply($id, SurveyTemplates::ched());
            }
        }
        Audit::log('survey.save', 'surveys', $id, ['status' => $data['status']]);

        return redirect()->to("admin/surveys/{$id}")->with('message', 'Survey saved.');
    }

    /** Question builder. */
    public function show(int $id): string
    {
        $survey = $this->find($id);

        return view('admin/surveys/builder', [
            'title'     => $survey->title,
            'survey'    => $survey,
            'questions' => $this->questions($id),
            'locked'    => $this->responseCount($id) > 0,
            'responses' => $this->responseCount($id),
        ]);
    }

    public function saveQuestion(int $id, ?int $qid = null): RedirectResponse
    {
        $this->find($id);
        if ($this->responseCount($id) > 0) {
            return redirect()->back()->with('error', 'This survey already has responses, so its questions are locked. Duplicate it to make changes.');
        }
        $type  = (string) $this->request->getPost('type');
        $rules = [
            'question_text' => 'required|max_length[500]',
            'help_text'     => 'permit_empty|max_length[255]',
            'section'       => 'permit_empty|max_length[120]',
            'type'          => 'required|in_list[text,single,multiple,scale,date]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $options = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->request->getPost('options')))));
        if (in_array($type, ['single', 'multiple'], true) && count($options) < 2) {
            return redirect()->back()->withInput()->with('error', 'Choice questions need at least two options (one per line).');
        }

        $db   = db_connect();
        $data = [
            'question_text' => trim((string) $this->request->getPost('question_text')),
            'help_text'     => trim((string) $this->request->getPost('help_text')) ?: null,
            'section'       => trim((string) $this->request->getPost('section')) ?: null,
            'type'          => $type,
            'is_required'   => (int) $this->request->getPost('is_required'),
        ];
        $db->transStart();
        if ($qid) {
            $db->table('survey_questions')->where('id', $qid)->where('survey_id', $id)->update($data);
            $db->table('survey_options')->where('question_id', $qid)->delete();
        } else {
            $max = (int) ($db->table('survey_questions')->selectMax('sort_order')->where('survey_id', $id)->get()->getRow()->sort_order ?? 0);
            $db->table('survey_questions')->insert($data + ['survey_id' => $id, 'sort_order' => $max + 1]);
            $qid = (int) $db->insertID();
        }
        if (in_array($type, ['single', 'multiple'], true)) {
            foreach ($options as $i => $label) {
                $db->table('survey_options')->insert(['question_id' => $qid, 'label' => mb_substr($label, 0, 255), 'sort_order' => $i + 1]);
            }
        }
        $db->transComplete();

        return redirect()->to("admin/surveys/{$id}#q{$qid}")->with('message', 'Question saved.');
    }

    public function deleteQuestion(int $id, int $qid): RedirectResponse
    {
        $this->find($id);
        if ($this->responseCount($id) > 0) {
            return redirect()->back()->with('error', 'Questions are locked once a survey has responses.');
        }
        db_connect()->table('survey_questions')->where('id', $qid)->where('survey_id', $id)->delete();

        return redirect()->to("admin/surveys/{$id}")->with('message', 'Question removed.');
    }

    public function moveQuestion(int $id, int $qid, string $dir): RedirectResponse
    {
        $this->find($id);
        $qs  = $this->questions($id);
        $ids = array_column($qs, 'id');
        $i   = array_search($qid, array_map('intval', $ids), true);
        $j   = $dir === 'up' ? $i - 1 : $i + 1;
        if ($i !== false && isset($ids[$j])) {
            [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
            foreach ($ids as $n => $q) {
                db_connect()->table('survey_questions')->where('id', $q)->update(['sort_order' => $n + 1]);
            }
        }

        return redirect()->to("admin/surveys/{$id}#q{$qid}");
    }

    public function addTemplate(int $id): RedirectResponse
    {
        $this->find($id);
        if ($this->responseCount($id) > 0) {
            return redirect()->back()->with('error', 'Questions are locked once a survey has responses.');
        }
        $n = SurveyTemplates::apply($id, SurveyTemplates::ched());
        db_connect()->table('surveys')->where('id', $id)->update(['is_ched_tracer' => 1]);

        return redirect()->to("admin/surveys/{$id}")->with('message', "Added {$n} CHED tracer questions.");
    }

    public function duplicate(int $id): RedirectResponse
    {
        $s  = $this->find($id);
        $db = db_connect();
        $db->transStart();
        $db->table('surveys')->insert([
            'title' => $s->title . ' (copy)', 'description' => $s->description, 'is_ched_tracer' => $s->is_ched_tracer, 'status' => 'draft',
            'target_batch_from' => $s->target_batch_from, 'target_batch_to' => $s->target_batch_to, 'target_program_id' => $s->target_program_id,
            'created_by' => auth()->id(), 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $newId = (int) $db->insertID();
        foreach ($this->questions($id) as $q) {
            SurveyTemplates::apply($newId, [[
                'code' => $q->code, 'section' => $q->section, 'text' => $q->question_text, 'help' => $q->help_text,
                'type' => $q->type, 'required' => (bool) $q->is_required, 'options' => array_column($q->options, 'label'),
            ]]);
        }
        $db->transComplete();

        return redirect()->to("admin/surveys/{$newId}/edit")->with('message', 'Copy created as a draft. Adjust the dates and targeting.');
    }

    public function results(int $id): string
    {
        $survey = $this->find($id);
        $db     = db_connect();
        $qs     = $this->questions($id);
        $total  = $this->responseCount($id);

        foreach ($qs as $q) {
            $q->answered = (int) $db->table('survey_answers a')->select('COUNT(DISTINCT a.response_id) AS n', false)->where('a.question_id', $q->id)->get()->getRow()->n;
            if (in_array($q->type, ['single', 'multiple'], true)) {
                $counts = array_column($db->table('survey_answers')->select('option_id, COUNT(*) AS n')->where('question_id', $q->id)->groupBy('option_id')->get()->getResultArray(), 'n', 'option_id');
                foreach ($q->options as $o) {
                    $o->n = (int) ($counts[$o->id] ?? 0);
                }
            } elseif ($q->type === 'scale') {
                $q->dist = array_replace(array_fill(1, 5, 0), array_map('intval', array_column($db->table('survey_answers')->select('answer_text AS v, COUNT(*) AS n')->where('question_id', $q->id)->groupBy('answer_text')->get()->getResultArray(), 'n', 'v')));
                $sum     = 0;
                foreach ($q->dist as $v => $n) {
                    $sum += $v * $n;
                }
                $q->avg = array_sum($q->dist) ? round($sum / array_sum($q->dist), 2) : null;
            } else {
                $q->samples = $db->table('survey_answers')->select('answer_text')->where('question_id', $q->id)->where('answer_text !=', '')
                    ->orderBy('id', 'DESC')->limit(8)->get()->getResult();
            }
        }

        $byProgram = $db->table('survey_responses r')->select('p.code, COUNT(*) AS n')
            ->join('alumni_profiles ap', 'ap.id = r.alumni_id')->join('programs p', 'p.id = ap.program_id')
            ->where('r.survey_id', $id)->groupBy('p.code')->orderBy('n', 'DESC')->get()->getResult();

        return view('admin/surveys/results', [
            'title' => 'Results · ' . $survey->title, 'survey' => $survey, 'questions' => $qs,
            'total' => $total, 'targeted' => $this->targetCount($survey), 'byProgram' => $byProgram,
        ]);
    }

    public function export(int $id): ResponseInterface
    {
        $survey = $this->find($id);
        $db     = db_connect();
        $qs     = $this->questions($id);
        $rows   = $db->table('survey_responses r')->select('r.id, r.submitted_at, ap.student_no, ap.last_name, ap.first_name, ap.batch_year, p.code AS program')
            ->join('alumni_profiles ap', 'ap.id = r.alumni_id')->join('programs p', 'p.id = ap.program_id')
            ->where('r.survey_id', $id)->orderBy('r.submitted_at')->get()->getResultArray();
        $answers = [];
        foreach ($db->table('survey_answers a')->select('a.response_id, a.question_id, a.answer_text, o.label')
            ->join('survey_options o', 'o.id = a.option_id', 'left')->join('survey_responses r', 'r.id = a.response_id')
            ->where('r.survey_id', $id)->get()->getResultArray() as $a) {
            $answers[$a['response_id']][$a['question_id']][] = $a['label'] ?? $a['answer_text'];
        }

        $out = fopen('php://temp', 'w+');
        fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows ₱ and ñ correctly
        fputcsv($out, array_merge(['Submitted', 'Student no.', 'Last name', 'First name', 'Program', 'Batch'], array_map(static fn ($q) => $q->question_text, $qs)));
        foreach ($rows as $r) {
            $line = [$r['submitted_at'], $r['student_no'], $r['last_name'], $r['first_name'], $r['program'], $r['batch_year']];
            foreach ($qs as $q) {
                $line[] = implode('; ', $answers[$r['id']][$q->id] ?? []);
            }
            fputcsv($out, $line);
        }
        rewind($out);
        Audit::log('survey.export', 'surveys', $id);

        return $this->response->download(url_title($survey->title, '-', true) . '-responses.csv', stream_get_contents($out))->setContentType('text/csv');
    }

    private function questions(int $surveyId): array
    {
        $db = db_connect();
        $qs = $db->table('survey_questions')->where('survey_id', $surveyId)->orderBy('sort_order')->get()->getResult();
        $os = [];
        if ($qs) {
            foreach ($db->table('survey_options')->whereIn('question_id', array_column($qs, 'id'))->orderBy('sort_order')->get()->getResult() as $o) {
                $os[$o->question_id][] = $o;
            }
        }
        foreach ($qs as $q) {
            $q->options = $os[$q->id] ?? [];
        }

        return $qs;
    }

    private function responseCount(int $id): int
    {
        return db_connect()->table('survey_responses')->where('survey_id', $id)->countAllResults();
    }

    private function targetCount(object $s): int
    {
        $b = db_connect()->table('alumni_profiles')->where('verification_status', 'verified')->where('deleted_at', null);
        if ($s->target_batch_from) {
            $b->where('batch_year >=', $s->target_batch_from);
        }
        if ($s->target_batch_to) {
            $b->where('batch_year <=', $s->target_batch_to);
        }
        if ($s->target_program_id) {
            $b->where('program_id', $s->target_program_id);
        }

        return $b->countAllResults();
    }

    private function find(int $id): object
    {
        $s = db_connect()->table('surveys s')->select('s.*, p.name AS program_name')->join('programs p', 'p.id = s.target_program_id', 'left')->where('s.id', $id)->get()->getRow();
        if (! $s) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $s;
    }
}
