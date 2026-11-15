<?php

namespace Tests\Feature;

use App\Database\Seeds\TestSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * Self-registration must match the Registrar's list and record consent.
 *
 * @internal
 */
final class RegistrationTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate   = true;
    protected $refresh   = true;
    protected $namespace = null;
    protected $seed      = TestSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        // Earlier tests may leave a user signed in on the shared auth service
        if (auth()->loggedIn()) {
            auth()->logout();
        }
        // Feature requests don't carry a CSRF token; the token check itself is CodeIgniter's.
        $filters = config('Filters');
        $filters->globals['before'] = array_values(array_diff($filters->globals['before'] ?? [], ['csrf']));
        unset($filters->filters['auth-rates']);
    }

    private function form(array $over = []): array
    {
        return $over + [
            'student_no' => '2020-00001', 'birthdate' => '2002-05-01', 'email' => 'paolo.dizon@example.test',
            'password' => 'Mangga#Hilaw-8812', 'password_confirm' => 'Mangga#Hilaw-8812', 'consent' => '1',
        ];
    }

    public function testWrongBirthdateIsRejected(): void
    {
        $users = db_connect()->table('users')->countAllResults();
        $this->post('register', $this->form(['birthdate' => '2002-05-02']))->assertRedirect();
        $this->dontSeeInDatabase('alumni_profiles', ['student_no' => '2020-00001']);
        $this->assertSame($users, db_connect()->table('users')->countAllResults(), 'No account may be created');
    }

    public function testConsentIsRequired(): void
    {
        $form = $this->form();
        unset($form['consent']);
        $this->post('register', $form)->assertRedirect();
        $this->dontSeeInDatabase('alumni_profiles', ['student_no' => '2020-00001']);
    }

    public function testMatchingGraduateGetsPendingProfileAndConsent(): void
    {
        $this->post('register', $this->form())->assertRedirect();
        $this->seeInDatabase('alumni_profiles', ['student_no' => '2020-00001', 'first_name' => 'Paolo', 'verification_status' => 'pending', 'batch_year' => 2024]);
        $userId = db_connect()->table('alumni_profiles')->where('student_no', '2020-00001')->get()->getRow()->user_id;
        $this->seeInDatabase('consents', ['user_id' => $userId, 'version' => config('Alumni')->consentVersion]);
        $this->seeInDatabase('auth_groups_users', ['user_id' => $userId, 'group' => 'alumni']);
    }

    public function testStudentNumberCanOnlyBeClaimedOnce(): void
    {
        // Maria (2018-00123) already has an account from the seeder
        $this->post('register', $this->form(['student_no' => '2018-00123', 'birthdate' => '2000-03-14', 'email' => 'someone.else@example.test']))->assertRedirect();
        $this->assertSame(1, db_connect()->table('alumni_profiles')->where('student_no', '2018-00123')->countAllResults());
    }
}
