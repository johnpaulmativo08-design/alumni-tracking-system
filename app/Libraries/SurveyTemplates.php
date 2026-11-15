<?php

namespace App\Libraries;

/**
 * Ready-made question sets. The CHED Graduate Tracer Study template is a simplified version of the
 * CHED GTS sections (education, training, employment) with stable codes used by reports.
 */
class SurveyTemplates
{
    public const FIRST_JOB_WAIT = ['Less than a month', '1 to 6 months', '7 to 11 months', '1 year to less than 2 years', '2 years to less than 3 years', '3 years or more'];
    public const INCOME = ['Below ₱10,000', '₱10,000 – ₱19,999', '₱20,000 – ₱29,999', '₱30,000 – ₱49,999', '₱50,000 and above'];

    /** @return list<array{code:string,section:string,text:string,type:string,required:bool,options?:list<string>,help?:string}> */
    public static function ched(): array
    {
        return [
            ['code' => 'reasons_course', 'section' => 'A. Educational background', 'type' => 'multiple', 'required' => true,
                'text' => 'Why did you choose your degree program?',
                'options' => ['High grades in related subjects', 'Good grades in high school', 'Influence of parents or relatives', 'Peer influence', 'Inspired by a role model', 'Strong passion for the profession', 'Prospect for immediate employment', 'Status or prestige of the profession', 'Availability of course in chosen school', 'Prospect of career advancement', 'Affordable for the family', 'Prospect of attractive compensation', 'Opportunity for employment abroad', 'No particular choice or no better idea']],
            ['code' => 'exams_passed', 'section' => 'A. Educational background', 'type' => 'text', 'required' => false,
                'text' => 'Professional examinations passed (name, date and rating)', 'help' => 'Leave blank if none.'],
            ['code' => 'trainings', 'section' => 'B. Training and advanced studies', 'type' => 'text', 'required' => false,
                'text' => 'Trainings or advanced studies attended after college', 'help' => 'Title, duration and institution.'],
            ['code' => 'advanced_reason', 'section' => 'B. Training and advanced studies', 'type' => 'multiple', 'required' => false,
                'text' => 'What made you pursue advanced studies?', 'options' => ['For promotion', 'For professional development', 'Not applicable']],
            ['code' => 'employed_now', 'section' => 'C. Employment data', 'type' => 'single', 'required' => true,
                'text' => 'Are you presently employed?', 'options' => ['Yes', 'No', 'Never employed']],
            ['code' => 'not_employed_reason', 'section' => 'C. Employment data', 'type' => 'multiple', 'required' => false,
                'text' => 'If not employed, why?', 'help' => 'Skip if you are employed.',
                'options' => ['Advanced or further study', 'Family concern and decided not to find a job', 'Health-related reason', 'Lack of work experience', 'No job opportunity', 'Did not look for a job']],
            ['code' => 'employment_status', 'section' => 'C. Employment data', 'type' => 'single', 'required' => false,
                'text' => 'Present employment status', 'options' => ['Regular or permanent', 'Temporary', 'Casual', 'Contractual', 'Self-employed']],
            ['code' => 'occupation', 'section' => 'C. Employment data', 'type' => 'text', 'required' => false, 'text' => 'Present occupation (job title)'],
            ['code' => 'work_place', 'section' => 'C. Employment data', 'type' => 'single', 'required' => false,
                'text' => 'Place of work', 'options' => ['Local', 'Abroad']],
            ['code' => 'first_job', 'section' => 'C. Employment data', 'type' => 'single', 'required' => false,
                'text' => 'Is this your first job after college?', 'options' => ['Yes', 'No']],
            ['code' => 'job_related', 'section' => 'C. Employment data', 'type' => 'single', 'required' => false,
                'text' => 'Is your first job related to the course you took in college?', 'options' => ['Yes', 'No']],
            ['code' => 'first_job_wait', 'section' => 'C. Employment data', 'type' => 'single', 'required' => false,
                'text' => 'How long did it take you to land your first job?', 'options' => self::FIRST_JOB_WAIT],
            ['code' => 'how_found', 'section' => 'C. Employment data', 'type' => 'multiple', 'required' => false,
                'text' => 'How did you find your first job?',
                'options' => ['Response to an advertisement', 'As walk-in applicant', 'Recommended by someone', 'Information from friends', 'Arranged by school\'s job placement officer', 'Family business', 'Job fair or PESO', 'Online job portal']],
            ['code' => 'initial_income', 'section' => 'C. Employment data', 'type' => 'single', 'required' => false,
                'text' => 'Initial gross monthly earning in your first job', 'options' => self::INCOME],
            ['code' => 'curriculum_relevant', 'section' => 'D. Feedback', 'type' => 'single', 'required' => true,
                'text' => 'Was the curriculum you had in college relevant to your first job?', 'options' => ['Yes', 'No']],
            ['code' => 'competencies', 'section' => 'D. Feedback', 'type' => 'multiple', 'required' => false,
                'text' => 'Which competencies learned in college were useful in your first job?',
                'options' => ['Communication skills', 'Human relations skills', 'Entrepreneurial skills', 'Information technology skills', 'Problem-solving skills', 'Critical thinking skills']],
            ['code' => 'satisfaction', 'section' => 'D. Feedback', 'type' => 'scale', 'required' => true,
                'text' => 'Overall, how satisfied are you with the education you received at Northbridge?', 'help' => '1 = very dissatisfied, 5 = very satisfied'],
            ['code' => 'suggestions', 'section' => 'D. Feedback', 'type' => 'text', 'required' => false,
                'text' => 'Suggestions to further improve your course curriculum'],
        ];
    }

    /** Insert template questions into a survey (appended after existing ones). Returns count. */
    public static function apply(int $surveyId, array $questions): int
    {
        $db    = db_connect();
        $order = (int) ($db->table('survey_questions')->selectMax('sort_order')->where('survey_id', $surveyId)->get()->getRow()->sort_order ?? 0);
        foreach ($questions as $q) {
            $db->table('survey_questions')->insert([
                'survey_id' => $surveyId, 'code' => $q['code'] ?? null, 'section' => $q['section'] ?? null,
                'question_text' => $q['text'], 'help_text' => $q['help'] ?? null, 'type' => $q['type'],
                'is_required' => (int) ($q['required'] ?? false), 'sort_order' => ++$order,
            ]);
            $qid = $db->insertID();
            foreach ($q['options'] ?? [] as $i => $label) {
                $db->table('survey_options')->insert(['question_id' => $qid, 'label' => $label, 'sort_order' => $i + 1]);
            }
        }

        return count($questions);
    }
}
