<?php

namespace App\Controllers\Alumni;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * The alumnus' career record: jobs / employment status, further studies, and eligibilities
 * (board exams, civil service). All queries are scoped to the signed-in alumnus' profile.
 */
class Career extends AlumniController
{
    /** type => [table, singular label] */
    private const TYPES = [
        'jobs'        => ['employment_records', 'job'],
        'education'   => ['further_education', 'further study'],
        'eligibility' => ['eligibilities', 'eligibility'],
    ];

    public function index(): string|RedirectResponse
    {
        if (! $profile = $this->profile()) {
            return $this->noProfile();
        }
        $db = db_connect();

        return view('alumni/career/index', [
            'title'     => 'Career',
            'profile'   => $profile,
            'jobs'      => $db->table('employment_records e')->select('e.*, i.name AS industry')
                ->join('industries i', 'i.id = e.industry_id', 'left')
                ->where('e.alumni_id', $profile->id)
                ->orderBy('e.is_current', 'DESC')->orderBy('e.start_date', 'DESC')->get()->getResult(),
            'education'   => $db->table('further_education')->where('alumni_id', $profile->id)->orderBy('start_year', 'DESC')->get()->getResult(),
            'eligibility' => $db->table('eligibilities')->where('alumni_id', $profile->id)->orderBy('date_passed', 'DESC')->get()->getResult(),
        ]);
    }

    public function form(string $type, ?int $id = null): string|RedirectResponse
    {
        if (! $profile = $this->profile()) {
            return $this->noProfile();
        }
        $record = $id ? $this->find($type, $id, $profile->id) : null;

        return view('alumni/career/' . ($type === 'jobs' ? 'job_form' : 'simple_form'), [
            'title'      => ($record ? 'Edit ' : 'Add ') . self::TYPES[$type][1],
            'type'       => $type,
            'record'     => $record,
            'industries' => array_column(db_connect()->table('industries')->orderBy('name')->get()->getResultArray(), 'name', 'id'),
            'isFirstJob' => $type === 'jobs' && ! $record && db_connect()->table('employment_records')->where('alumni_id', $profile->id)
                ->whereIn('employment_status', config('Alumni')->workingStatuses)->countAllResults() === 0,
        ]);
    }

    public function save(string $type, ?int $id = null): RedirectResponse
    {
        if (! $profile = $this->profile()) {
            return $this->noProfile();
        }
        if ($id) {
            $this->find($type, $id, $profile->id); // 404 if not theirs
        }

        $result = match ($type) {
            'jobs'        => $this->jobData(),
            'education'   => $this->educationData(),
            'eligibility' => $this->eligibilityData(),
        };
        if (isset($result['errors'])) {
            return $this->invalid($result['errors']);
        }

        $db    = db_connect();
        $table = self::TYPES[$type][0];
        $now   = date('Y-m-d H:i:s');
        $data  = $result['data'] + ['updated_at' => $now];

        $db->transStart();
        if ($type === 'jobs' && $data['is_current']) {
            // Only one current status at a time: close the previous one.
            $db->table($table)->where('alumni_id', $profile->id)->where('is_current', 1)
                ->where('id !=', $id ?? 0)
                ->set('is_current', 0)
                ->set('end_date', 'COALESCE(end_date, ' . $db->escape($data['start_date'] ?? date('Y-m-d')) . ')', false)
                ->update();
        }
        if ($id) {
            $db->table($table)->where('id', $id)->where('alumni_id', $profile->id)->update($data);
        } else {
            $db->table($table)->insert($data + ['alumni_id' => $profile->id, 'created_at' => $now]);
        }
        $db->transComplete();

        return redirect()->to('alumni/career')->with('message', ucfirst(self::TYPES[$type][1]) . ' saved.');
    }

    public function delete(string $type, int $id): RedirectResponse
    {
        if (! $profile = $this->profile()) {
            return $this->noProfile();
        }
        $this->find($type, $id, $profile->id);
        db_connect()->table(self::TYPES[$type][0])->where('id', $id)->where('alumni_id', $profile->id)->delete();

        return redirect()->to('alumni/career')->with('message', ucfirst(self::TYPES[$type][1]) . ' removed.');
    }

    private function find(string $type, int $id, int $alumniId): object
    {
        $row = db_connect()->table(self::TYPES[$type][0])->where('id', $id)->where('alumni_id', $alumniId)->get()->getRow();
        if (! $row) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $row;
    }

    private function post(string $key): ?string
    {
        $v = trim((string) $this->request->getPost($key));

        return $v === '' ? null : $v;
    }

    private function jobData(): array
    {
        $o       = config('Alumni');
        $status  = (string) $this->request->getPost('employment_status');
        $working = in_array($status, $o->workingStatuses, true);
        $in      = static fn (array $a) => 'in_list[' . implode(',', array_keys($a)) . ']';

        $rules = [
            'employment_status'   => 'required|' . $in($o->employmentStatus),
            'start_date'          => 'required|valid_date[Y-m-d]',
            'end_date'            => 'permit_empty|valid_date[Y-m-d]',
            'is_current'          => 'permit_empty|in_list[0,1]',
            'months_to_first_job' => 'permit_empty|is_natural|less_than_equal_to[120]',
        ];
        if ($working) {
            $rules += [
                'employer_name'        => 'required|max_length[150]',
                'position'             => 'required|max_length[120]',
                'industry_id'          => 'required|is_not_unique[industries.id]',
                'employment_type'      => 'required|' . $in($o->employmentType),
                'job_level'            => 'required|' . $in($o->jobLevel),
                'monthly_income_range' => 'permit_empty|' . $in($o->incomeRange),
                'is_course_related'    => 'required|in_list[0,1]',
                'location_type'        => 'required|' . $in($o->locationType),
                'country'              => 'permit_empty|max_length[80]',
                'city'                 => 'permit_empty|max_length[80]',
            ];
        }
        $labels = ['employer_name' => 'Employer / business name', 'industry_id' => 'Industry', 'is_course_related' => 'Related to your course',
            'location_type' => 'Location', 'job_level' => 'Job level', 'employment_type' => 'Employment type', 'start_date' => 'Start date'];
        foreach ($labels as $f => $l) {
            if (isset($rules[$f])) {
                $rules[$f] = ['label' => $l, 'rules' => $rules[$f]];
            }
        }

        if (! $this->validate($rules)) {
            return ['errors' => $this->validator->getErrors()];
        }

        $current = (int) $this->request->getPost('is_current') === 1;
        $start   = $this->post('start_date');
        $end     = $current ? null : $this->post('end_date');
        if ($end && $end < $start) {
            return ['errors' => ['end_date' => 'End date must be on or after the start date.']];
        }
        $abroad = $working && $this->post('location_type') === 'abroad';
        if ($abroad && ! $this->post('country')) {
            return ['errors' => ['country' => 'Please enter the country where you work.']];
        }

        return ['data' => [
            'employment_status'    => $status,
            'employer_name'        => $working ? $this->post('employer_name') : null,
            'position'             => $working ? $this->post('position') : null,
            'industry_id'          => $working ? (int) $this->post('industry_id') : null,
            'employment_type'      => $working ? $this->post('employment_type') : null,
            'job_level'            => $working ? $this->post('job_level') : null,
            'monthly_income_range' => $working ? $this->post('monthly_income_range') : null,
            'is_course_related'    => $working ? (int) $this->post('is_course_related') : null,
            'location_type'        => $working ? $this->post('location_type') : null,
            'country'              => $working ? ($abroad ? $this->post('country') : 'Philippines') : null,
            'city'                 => $working ? $this->post('city') : null,
            'months_to_first_job'  => $working && $this->post('months_to_first_job') !== null ? (int) $this->post('months_to_first_job') : null,
            'start_date'           => $start,
            'end_date'             => $end,
            'is_current'           => $current ? 1 : 0,
        ]];
    }

    private function educationData(): array
    {
        $max   = (int) date('Y') + 6;
        $rules = [
            'school'     => 'required|max_length[150]',
            'degree'     => ['label' => 'Degree / program', 'rules' => 'required|max_length[150]'],
            'field'      => 'permit_empty|max_length[120]',
            'start_year' => ['label' => 'Start year', 'rules' => "permit_empty|is_natural|greater_than_equal_to[1950]|less_than_equal_to[{$max}]"],
            'end_year'   => ['label' => 'End year', 'rules' => "permit_empty|is_natural|greater_than_equal_to[1950]|less_than_equal_to[{$max}]"],
        ];
        if (! $this->validate($rules)) {
            return ['errors' => $this->validator->getErrors()];
        }
        $start = $this->post('start_year');
        $end   = $this->post('end_year');
        if ($start && $end && (int) $end < (int) $start) {
            return ['errors' => ['end_year' => 'End year must be on or after the start year.']];
        }

        return ['data' => [
            'school' => $this->post('school'), 'degree' => $this->post('degree'), 'field' => $this->post('field'),
            'start_year' => $start ? (int) $start : null, 'end_year' => $end ? (int) $end : null,
        ]];
    }

    private function eligibilityData(): array
    {
        $rules = [
            'name'        => ['label' => 'Exam / eligibility', 'rules' => 'required|max_length[150]'],
            'date_passed' => ['label' => 'Date passed', 'rules' => 'permit_empty|valid_date[Y-m-d]'],
            'rating'      => ['label' => 'Rating', 'rules' => 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[100]'],
        ];
        if (! $this->validate($rules)) {
            return ['errors' => $this->validator->getErrors()];
        }
        if (($d = $this->post('date_passed')) && $d > date('Y-m-d')) {
            return ['errors' => ['date_passed' => 'Date passed cannot be in the future.']];
        }

        return ['data' => [
            'name' => $this->post('name'), 'date_passed' => $this->post('date_passed'),
            'rating' => $this->post('rating') !== null ? (float) $this->post('rating') : null,
        ]];
    }
}
