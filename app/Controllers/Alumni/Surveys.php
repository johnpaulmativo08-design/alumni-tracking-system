<?php

namespace App\Controllers\Alumni;

use App\Libraries\SurveyTargets;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Alumni answer the surveys aimed at them (verified accounts only), once each.
 */
class Surveys extends AlumniController
{
    public function index(): string|RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        $verified = $p->verification_status === 'verified';
        $answered = db_connect()->table('survey_responses r')->select('s.id, s.title, s.is_ched_tracer, r.submitted_at')
            ->join('surveys s', 's.id = r.survey_id')->where('r.alumni_id', $p->id)->orderBy('r.submitted_at', 'DESC')->get()->getResult();

        return view('alumni/surveys/index', [
            'title'    => 'Surveys',
            'verified' => $verified,
            'open'     => $verified ? SurveyTargets::openFor($p) : [],
            'answered' => $answered,
        ]);
    }

    public function show(int $id): string|RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        [$survey, $questions] = $this->load($id, $p);
        $response = db_connect()->table('survey_responses')->where('survey_id', $id)->where('alumni_id', $p->id)->get()->getRow();
        $mine     = [];
        if ($response) {
            foreach (db_connect()->table('survey_answers')->where('response_id', $response->id)->get()->getResult() as $a) {
                $mine[$a->question_id][] = $a->option_id ?? $a->answer_text;
            }
        } elseif (! $this->isOpen($survey) || $p->verification_status !== 'verified') {
            return redirect()->to('alumni/surveys')->with('error', 'This survey is not open for you.');
        }

        return view('alumni/surveys/take', [
            'title' => $survey->title, 'survey' => $survey, 'questions' => $questions,
            'response' => $response, 'mine' => $mine,
        ]);
    }

    public function submit(int $id): RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        [$survey, $questions] = $this->load($id, $p);
        if (! $this->isOpen($survey) || $p->verification_status !== 'verified') {
            return redirect()->to('alumni/surveys')->with('error', 'This survey is not open for you.');
        }
        $db = db_connect();
        if ($db->table('survey_responses')->where('survey_id', $id)->where('alumni_id', $p->id)->countAllResults()) {
            return redirect()->to("alumni/surveys/{$id}")->with('message', 'You already answered this survey. Thank you!');
        }

        $input  = (array) $this->request->getPost('q');
        $errors = [];
        $rows   = [];
        foreach ($questions as $q) {
            $val     = $input[$q->id] ?? null;
            $optIds  = array_map('intval', array_column($q->options, 'id'));
            $isEmpty = $val === null || $val === '' || $val === [];
            if ($isEmpty) {
                if ($q->is_required) {
                    $errors['q' . $q->id] = 'Please answer this question.';
                }

                continue;
            }
            switch ($q->type) {
                case 'single':
                    if (! in_array((int) $val, $optIds, true)) {
                        $errors['q' . $q->id] = 'Choose one of the options.';
                        break;
                    }
                    $rows[] = ['question_id' => $q->id, 'option_id' => (int) $val, 'answer_text' => null];
                    break;
                case 'multiple':
                    $vals = array_unique(array_map('intval', (array) $val));
                    if (array_diff($vals, $optIds)) {
                        $errors['q' . $q->id] = 'Choose from the listed options.';
                        break;
                    }
                    foreach ($vals as $v) {
                        $rows[] = ['question_id' => $q->id, 'option_id' => $v, 'answer_text' => null];
                    }
                    break;
                case 'scale':
                    if (! in_array((int) $val, [1, 2, 3, 4, 5], true)) {
                        $errors['q' . $q->id] = 'Pick a rating from 1 to 5.';
                        break;
                    }
                    $rows[] = ['question_id' => $q->id, 'option_id' => null, 'answer_text' => (string) (int) $val];
                    break;
                case 'date':
                    $d = \DateTime::createFromFormat('!Y-m-d', (string) $val);
                    if (! $d || $d->format('Y-m-d') !== $val) {
                        $errors['q' . $q->id] = 'Enter a valid date.';
                        break;
                    }
                    $rows[] = ['question_id' => $q->id, 'option_id' => null, 'answer_text' => $val];
                    break;
                default:
                    $rows[] = ['question_id' => $q->id, 'option_id' => null, 'answer_text' => mb_substr(trim((string) $val), 0, 2000)];
            }
        }
        if ($errors) {
            return redirect()->back()->withInput()->with('field_errors', $errors)->with('error', 'Some questions need an answer — they are marked below.');
        }

        $db->transStart();
        $db->table('survey_responses')->insert(['survey_id' => $id, 'alumni_id' => $p->id, 'submitted_at' => date('Y-m-d H:i:s')]);
        $rid = (int) $db->insertID();
        foreach ($rows as $r) {
            $db->table('survey_answers')->insert($r + ['response_id' => $rid]);
        }
        $db->transComplete();

        return redirect()->to('alumni/surveys')->with('message', 'Thank you! Your answers help Northbridge improve its programs.');
    }

    private function isOpen(object $s): bool
    {
        $now = date('Y-m-d H:i:s');

        return $s->status === 'open' && (! $s->opens_at || $s->opens_at <= $now) && (! $s->closes_at || $s->closes_at >= $now);
    }

    private function load(int $id, object $p): array
    {
        $db = db_connect();
        $s  = $db->table('surveys')->where('id', $id)->where('status !=', 'draft')->get()->getRow();
        if (! $s || ! SurveyTargets::isTargeted($s, $p)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $qs = $db->table('survey_questions')->where('survey_id', $id)->orderBy('sort_order')->get()->getResult();
        $os = [];
        if ($qs) {
            foreach ($db->table('survey_options')->whereIn('question_id', array_column($qs, 'id'))->orderBy('sort_order')->get()->getResult() as $o) {
                $os[$o->question_id][] = $o;
            }
        }
        foreach ($qs as $q) {
            $q->options = $os[$q->id] ?? [];
        }

        return [$s, $qs];
    }
}
