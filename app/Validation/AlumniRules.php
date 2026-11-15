<?php

namespace App\Validation;

/**
 * Custom validation rules for alumni sign-up.
 */
class AlumniRules
{
    /**
     * graduate_match[birthdate]: the student number + birthdate must match a record in the
     * registrar's graduate list that no account has claimed yet.
     */
    public function graduate_match(?string $studentNo, string $birthdateField, array $data, ?string &$error = null): bool
    {
        $birthdate = $data[$birthdateField] ?? '';
        if ($studentNo === null || $studentNo === '' || $birthdate === '') {
            return true; // "required" reports these
        }

        $db   = db_connect();
        $grad = $db->table('graduate_records')
            ->where('student_no', trim($studentNo))
            ->where('birthdate', $birthdate)
            ->get()->getRow();

        if (! $grad) {
            $error = "We couldn't find a graduate with that student number and birthdate. Check both, or contact the Registrar's Office.";

            return false;
        }

        $claimed = $db->table('alumni_profiles')
            ->groupStart()->where('graduate_record_id', $grad->id)->orWhere('student_no', $grad->student_no)->groupEnd()
            ->where('deleted_at', null)
            ->countAllResults();

        if ($claimed > 0) {
            $error = 'An account already exists for this student number. Try logging in, or use "Forgot password".';

            return false;
        }

        return true;
    }
}
