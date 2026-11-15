<?php

namespace Tests\Feature;

use App\Database\Seeds\TestSeeder;
use App\Libraries\ReportService;
use App\Libraries\Scope;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * Surveys answer once with required questions, event seat limits, and dean-scoped reports.
 *
 * @internal
 */
final class ModulesTest extends CIUnitTestCase
{
    use AuthenticationTesting;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate   = true;
    protected $refresh   = true;
    protected $namespace = null;
    protected $seed      = TestSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        Scope::reset();
        $filters = config('Filters');
        $filters->globals['before'] = array_values(array_diff($filters->globals['before'] ?? [], ['csrf']));
    }

    private function user(string $email): User
    {
        return auth()->getProvider()->findByCredentials(['email' => $email]);
    }

    private function maria(): object
    {
        return db_connect()->table('alumni_profiles')->where('student_no', '2018-00123')->get()->getRow();
    }

    public function testSurveyRequiresAnswersAndAcceptsOnlyOneResponse(): void
    {
        $db = db_connect();
        $db->table('surveys')->insert(['title' => 'Test tracer', 'status' => 'open', 'opens_at' => '2020-01-01 00:00:00', 'closes_at' => '2099-12-31 23:59:59', 'target_batch_from' => 2020, 'target_batch_to' => 2025]);
        $sid = $db->insertID();
        $db->table('survey_questions')->insert(['survey_id' => $sid, 'question_text' => 'Employed?', 'type' => 'single', 'is_required' => 1, 'sort_order' => 1]);
        $qid = $db->insertID();
        $db->table('survey_options')->insertBatch([['question_id' => $qid, 'label' => 'Yes', 'sort_order' => 1], ['question_id' => $qid, 'label' => 'No', 'sort_order' => 2]]);
        $yes   = $db->table('survey_options')->where('question_id', $qid)->where('label', 'Yes')->get()->getRow()->id;
        $maria = $this->user('maria.santos@example.test');

        $this->actingAs($maria)->post("alumni/surveys/{$sid}", ['q' => []])->assertRedirect();
        $this->assertSame(0, $db->table('survey_responses')->where('survey_id', $sid)->countAllResults(), 'Required question must block submit');

        $this->actingAs($maria)->post("alumni/surveys/{$sid}", ['q' => [$qid => '999999']])->assertRedirect();
        $this->assertSame(0, $db->table('survey_responses')->where('survey_id', $sid)->countAllResults(), 'Unknown option must be rejected');

        $this->actingAs($maria)->post("alumni/surveys/{$sid}", ['q' => [$qid => (string) $yes]])->assertRedirect();
        $this->actingAs($maria)->post("alumni/surveys/{$sid}", ['q' => [$qid => (string) $yes]])->assertRedirect();
        $this->assertSame(1, $db->table('survey_responses')->where('survey_id', $sid)->countAllResults(), 'Only one response per alumnus');
        $this->seeInDatabase('survey_answers', ['question_id' => $qid, 'option_id' => $yes]);
    }

    public function testSurveyOutsideTargetBatchIsHidden(): void
    {
        $db = db_connect();
        $db->table('surveys')->insert(['title' => 'Old batches', 'status' => 'open', 'target_batch_from' => 2010, 'target_batch_to' => 2015]);
        $sid = $db->insertID();
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->actingAs($this->user('maria.santos@example.test'))->get("alumni/surveys/{$sid}");
    }

    public function testEventCapacityStopsGoingRsvps(): void
    {
        $db = db_connect();
        $db->table('events')->insert(['title' => 'Tiny meetup', 'venue' => 'Room 1', 'starts_at' => '2099-01-01 10:00:00', 'capacity' => 1, 'status' => 'published']);
        $eid = $db->insertID();
        // Someone else already took the only seat
        $db->table('alumni_profiles')->insert(['user_id' => $this->user('officer@northbridge.test')->id, 'student_no' => '2019-99999', 'last_name' => 'Seat', 'first_name' => 'Taker',
            'sex' => 'male', 'birthdate' => '2000-01-01', 'program_id' => $this->maria()->program_id, 'batch_year' => 2022, 'verification_status' => 'verified']);
        $db->table('event_rsvps')->insert(['event_id' => $eid, 'alumni_id' => $db->insertID(), 'status' => 'going']);

        $maria = $this->user('maria.santos@example.test');
        $this->actingAs($maria)->post("alumni/events/{$eid}/rsvp", ['status' => 'going'])->assertRedirect();
        $this->dontSeeInDatabase('event_rsvps', ['event_id' => $eid, 'alumni_id' => $this->maria()->id]);

        $this->actingAs($maria)->post("alumni/events/{$eid}/rsvp", ['status' => 'maybe'])->assertRedirect();
        $this->seeInDatabase('event_rsvps', ['event_id' => $eid, 'alumni_id' => $this->maria()->id, 'status' => 'maybe']);
    }

    public function testDeanReportOnlyCoversOwnCollege(): void
    {
        $db  = db_connect();
        $bsn = $db->table('programs')->where('code', 'BSN')->get()->getRow()->id;
        $u   = $this->user('registrar@northbridge.test');
        $db->table('alumni_profiles')->insert(['user_id' => $u->id, 'student_no' => '2019-88888', 'last_name' => 'Nurse', 'first_name' => 'Test',
            'sex' => 'female', 'birthdate' => '2000-01-01', 'program_id' => $bsn, 'batch_year' => 2023, 'verification_status' => 'verified']);

        $this->actingAs($this->user('dean.ccs@northbridge.test'));
        $labels = array_column((new ReportService())->employment([])['rows'], 'label');
        $this->assertContains('BSIT', $labels);
        $this->assertNotContains('BSN', $labels);

        Scope::reset();
        auth()->logout();
        $this->actingAs($this->user('superadmin@northbridge.test'));
        $this->assertContains('BSN', array_column((new ReportService())->employment([])['rows'], 'label'));
    }

    public function testAlumniCannotExportStaffLists(): void
    {
        $this->actingAs($this->user('maria.santos@example.test'))->get('admin/alumni/export')->assertRedirect();
        auth()->logout();
        $res = $this->actingAs($this->user('officer@northbridge.test'))->get('admin/alumni/export');
        $this->assertSame(200, $res->response()->getStatusCode());
        $this->assertStringContainsString('spreadsheetml', $res->response()->getHeaderLine('Content-Type'));
    }
}
