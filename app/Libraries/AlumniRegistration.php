<?php

namespace App\Libraries;

use CodeIgniter\Shield\Entities\User;

/**
 * Creates the alumni profile for a newly self-registered user.
 * Runs on Shield's `register` event, after validation (incl. graduate_match) has passed.
 */
class AlumniRegistration
{
    /** Sign-up fields handed over by RegisterController before Shield fires the event. */
    public static array $pending = [];

    public static function onRegister(User $user): void
    {
        $request   = service('request');
        $studentNo = trim((string) (self::$pending['student_no'] ?? $request->getPost('student_no')));
        $birthdate = (string) (self::$pending['birthdate'] ?? $request->getPost('birthdate'));
        $ip        = (string) (self::$pending['ip'] ?? $request->getIPAddress());
        $form          = self::$pending;
        self::$pending = [];

        if (EasyMode::on()) {
            self::createTestProfile($user, $form, $ip);

            return;
        }

        if ($studentNo === '') {
            return; // not an alumni self-registration
        }

        $db   = db_connect();
        $grad = $db->table('graduate_records')->where('student_no', $studentNo)->where('birthdate', $birthdate)->get()->getRow();
        if (! $grad) {
            log_message('error', "Alumni registration: no graduate record for {$studentNo} (user {$user->id}).");

            return;
        }

        $now = date('Y-m-d H:i:s');
        $db->transStart();
        $db->table('alumni_profiles')->insert([
            'user_id'             => $user->id,
            'graduate_record_id'  => $grad->id,
            'student_no'          => $grad->student_no,
            'last_name'           => $grad->last_name,
            'first_name'          => $grad->first_name,
            'middle_name'         => $grad->middle_name,
            'sex'                 => $grad->sex,
            'birthdate'           => $grad->birthdate,
            'program_id'          => $grad->program_id,
            'batch_year'          => $grad->year_graduated,
            'verification_status' => 'pending',
            'created_at'          => $now,
            'updated_at'          => $now,
        ]);
        $db->table('consents')->insert([
            'user_id'     => $user->id,
            'version'     => config('Alumni')->consentVersion,
            'accepted_at' => $now,
            'ip_address'  => $ip,
        ]);
        $db->transComplete();
    }

    /** Test mode: verified profile straight from the typed name/program/batch (no Registrar match). */
    private static function createTestProfile(User $user, array $f, string $ip): void
    {
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');
        $db->transStart();
        $db->table('alumni_profiles')->insert([
            'user_id' => $user->id, 'graduate_record_id' => null, 'student_no' => sprintf('TEST-%05d', $user->id),
            'last_name' => $f['last_name'] ?: 'Tester', 'first_name' => $f['first_name'] ?: 'Test', 'sex' => 'female',
            'birthdate' => '2000-01-01', 'program_id' => $f['program_id'] ?: 1, 'batch_year' => $f['batch_year'] ?: (int) date('Y'),
            'verification_status' => 'verified', 'verified_at' => $now, 'created_at' => $now, 'updated_at' => $now,
        ]);
        $db->table('consents')->insert(['user_id' => $user->id, 'version' => config('Alumni')->consentVersion, 'accepted_at' => $now, 'ip_address' => $ip]);
        $db->transComplete();
    }
}
