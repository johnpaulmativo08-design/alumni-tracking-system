<?php

namespace App\Libraries;

use CodeIgniter\Shield\Entities\User;

/**
 * Staff-created alumni accounts. Creates the user (unusable random password), a verified profile
 * from the graduate record, and a 14-day single-use invite link to set a password.
 */
class Invites
{
    public const LIFETIME_DAYS = 14;

    /** @return array{created:int, skipped:int} */
    public function createForGraduates(array $gradIds, int $staffId): array
    {
        $db      = db_connect();
        $users   = auth()->getProvider();
        $created = $skipped = 0;

        foreach ($gradIds as $gid) {
            $g = $db->table('graduate_records g')->select('g.*')
                ->join('alumni_profiles ap', 'ap.graduate_record_id = g.id AND ap.deleted_at IS NULL', 'left')
                ->where('g.id', $gid)->where('ap.id', null)->get()->getRow();
            if (! $g || ! $g->email || $users->findByCredentials(['email' => $g->email]) !== null) {
                $skipped++;

                continue;
            }

            $now = date('Y-m-d H:i:s');
            $db->transStart();
            $user = new User(['email' => $g->email, 'password' => bin2hex(random_bytes(24))]);
            $user->username = null; // Shield's workaround so the users row isn't "empty" for email-only accounts
            $users->save($user);
            $user = $users->findById($users->getInsertID());
            $user->addGroup('alumni');
            $user->activate();

            $db->table('alumni_profiles')->insert([
                'user_id' => $user->id, 'graduate_record_id' => $g->id, 'student_no' => $g->student_no,
                'last_name' => $g->last_name, 'first_name' => $g->first_name, 'middle_name' => $g->middle_name,
                'sex' => $g->sex, 'birthdate' => $g->birthdate, 'program_id' => $g->program_id, 'batch_year' => $g->year_graduated,
                'verification_status' => 'verified', 'verified_by' => $staffId, 'verified_at' => $now,
                'created_at' => $now, 'updated_at' => $now,
            ]);
            $profileId = (int) $db->insertID();
            $token     = $this->issue((int) $user->id, $staffId);
            $db->transComplete();

            if (! $db->transStatus()) {
                $skipped++;

                continue;
            }

            Audit::log('alumni.invite', 'alumni_profiles', $profileId, ['email' => $g->email]);
            Mailer::send($g->email, 'You are invited to the Northbridge alumni portal', 'invite', [
                'name' => $g->first_name, 'url' => site_url('invite/' . $token), 'days' => self::LIFETIME_DAYS,
            ], (int) $user->id, 'invite', $profileId);
            $created++;
        }

        return ['created' => $created, 'skipped' => $skipped];
    }

    /** Creates a new invite token for a user (earlier unused ones stop working). Returns the plain token. */
    public function issue(int $userId, ?int $staffId): string
    {
        $db = db_connect();
        $db->table('account_invites')->where('user_id', $userId)->where('used_at', null)->update(['expires_at' => date('Y-m-d H:i:s')]);
        $token = bin2hex(random_bytes(32));
        $db->table('account_invites')->insert([
            'user_id' => $userId, 'token_hash' => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', strtotime('+' . self::LIFETIME_DAYS . ' days')),
            'created_by' => $staffId, 'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $token;
    }

    public function findValid(string $token): ?object
    {
        if (! preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }

        return db_connect()->table('account_invites')
            ->where('token_hash', hash('sha256', $token))
            ->where('used_at', null)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->get()->getRow();
    }
}
