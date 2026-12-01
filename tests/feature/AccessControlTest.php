<?php

namespace Tests\Feature;

use App\Database\Seeds\TestSeeder;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * Who can open what. Hiding menu items is not security — these check the routes themselves.
 *
 * @internal
 */
final class AccessControlTest extends CIUnitTestCase
{
    use AuthenticationTesting;
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = true;
    protected $refresh     = true;
    protected $namespace   = null; // all migrations (app + Shield + Settings)
    protected $seed        = TestSeeder::class;
    protected $seedOnce    = true;

    protected function setUp(): void
    {
        parent::setUp();
        \App\Libraries\Scope::reset();
    }

    private function user(string $email): User
    {
        return auth()->getProvider()->findByCredentials(['email' => $email]);
    }

    public function testGuestsAreSentToLogin(): void
    {
        foreach (['admin', 'alumni', 'admin/reports', 'alumni/directory'] as $path) {
            $this->get($path)->assertRedirectTo(site_url('login'));
        }
    }

    public function testAlumniCannotOpenTheStaffArea(): void
    {
        $alumni = $this->user('maria.santos@example.test');
        foreach (['admin', 'admin/alumni', 'admin/reports', 'admin/staff'] as $path) {
            $result = $this->actingAs($alumni)->get($path);
            $this->assertTrue($result->isRedirect(), "{$path} should redirect for alumni");
            $this->assertStringNotContainsString('/admin', (string) $result->getRedirectUrl());
        }
    }

    public function testStaffCannotOpenTheAlumniPortal(): void
    {
        $this->actingAs($this->user('officer@northbridge.test'))->get('alumni')->assertRedirect();
    }

    public function testRegistrarSeesAlumniRecordsButNotStaffAccounts(): void
    {
        $registrar = $this->user('registrar@northbridge.test');
        $this->actingAs($registrar)->get('admin/alumni')->assertOK();
        $this->actingAs($registrar)->get('admin/staff')->assertRedirect();
        $this->actingAs($registrar)->get('admin/surveys')->assertRedirect();
    }

    public function testEveryStaffLevelCanPostJobs(): void
    {
        foreach (['admin@northbridge.test', 'registrar@northbridge.test', 'dean.ccs@northbridge.test'] as $email) {
            $this->actingAs($this->user($email))->get('admin/job-posts/new')->assertOK();
            auth()->logout();
        }
    }

    public function testRegistrarManagesGraduates(): void
    {
        $this->actingAs($this->user('registrar@northbridge.test'))->get('admin/graduates')->assertOK();
    }

    public function testDeanIsScopedToOwnCollegeAndCannotManage(): void
    {
        $dean = $this->user('dean.ccs@northbridge.test');
        $page = $this->actingAs($dean)->get('admin/reports/employment');
        $page->assertOK();
        $page->assertSee('Main Campus (Don Severino de las Alas Campus)');
        $page->assertDontSee('Bachelor of Science in Nursing'); // other colleges' programs stay hidden
        foreach (['admin/graduates', 'admin/surveys', 'admin/staff', 'admin/events'] as $path) {
            $this->actingAs($dean)->get($path)->assertRedirect();
        }
    }

    public function testAdminCanOpenEverySection(): void
    {
        $sa = $this->user('admin@northbridge.test');
        foreach (['admin', 'admin/alumni', 'admin/graduates', 'admin/surveys', 'admin/events', 'admin/announcements', 'admin/jobs',
            'admin/reports', 'admin/reports/ched', 'admin/staff', 'admin/programs', 'admin/privacy-requests', 'admin/audit'] as $path) {
            $this->actingAs($sa)->get($path)->assertOK();
        }
    }

    public function testAlumniPagesLoad(): void
    {
        $alumni = $this->user('maria.santos@example.test');
        foreach (['alumni', 'alumni/profile', 'alumni/career', 'alumni/surveys', 'alumni/events', 'alumni/jobs', 'alumni/directory', 'alumni/privacy'] as $path) {
            $this->actingAs($alumni)->get($path)->assertOK();
        }
    }

    public function testAlumniCannotEditSomeoneElsesJobRecord(): void
    {
        $db    = db_connect();
        $other = $db->table('alumni_profiles')->where('student_no', '2018-00123')->get()->getRow();
        $db->table('employment_records')->insert(['alumni_id' => $other->id, 'employment_status' => 'unemployed', 'start_date' => '2024-01-01', 'is_current' => 0]);
        $jobId = $db->insertID();

        // A second alumnus tries to open Maria's record
        $users = auth()->getProvider();
        $u     = new User(['username' => 'intruder', 'email' => 'intruder@example.test', 'password' => 'Intruder#Pass-2026']);
        $users->save($u);
        $u = $users->findById($users->getInsertID());
        $u->addGroup('alumni');
        $grad = $db->table('graduate_records')->where('student_no', '2020-00002')->get()->getRow();
        $db->table('alumni_profiles')->insert(['user_id' => $u->id, 'graduate_record_id' => $grad->id, 'student_no' => $grad->student_no, 'last_name' => 'Galang', 'first_name' => 'Lea',
            'sex' => 'female', 'birthdate' => $grad->birthdate, 'program_id' => $grad->program_id, 'batch_year' => 2024, 'verification_status' => 'verified']);

        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->actingAs($u)->get("alumni/career/jobs/{$jobId}/edit");
    }
}
