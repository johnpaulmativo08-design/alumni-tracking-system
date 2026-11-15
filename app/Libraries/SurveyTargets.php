<?php

namespace App\Libraries;

/**
 * Which surveys an alumnus should answer: open now, aimed at their batch/program, not yet answered.
 */
class SurveyTargets
{
    /** @return list<object> */
    public static function openFor(object $profile, bool $includeAnswered = false): array
    {
        $now = date('Y-m-d H:i:s');
        $b   = db_connect()->table('surveys s')
            ->select('s.*, r.id AS response_id, r.submitted_at')
            ->join('survey_responses r', 'r.survey_id = s.id AND r.alumni_id = ' . (int) $profile->id, 'left')
            ->where('s.status', 'open')
            ->groupStart()->where('s.opens_at', null)->orWhere('s.opens_at <=', $now)->groupEnd()
            ->groupStart()->where('s.closes_at', null)->orWhere('s.closes_at >=', $now)->groupEnd();
        self::applyTarget($b, $profile);
        if (! $includeAnswered) {
            $b->where('r.id', null);
        }

        return $b->orderBy('s.closes_at')->get()->getResult();
    }

    /** True if this survey is aimed at this alumnus (batch range and program). */
    public static function isTargeted(object $survey, object $profile): bool
    {
        return ($survey->target_batch_from === null || $profile->batch_year >= $survey->target_batch_from)
            && ($survey->target_batch_to === null || $profile->batch_year <= $survey->target_batch_to)
            && ($survey->target_program_id === null || (int) $survey->target_program_id === (int) $profile->program_id);
    }

    public static function applyTarget($builder, object $profile, string $alias = 's'): void
    {
        $builder->groupStart()->where("{$alias}.target_batch_from", null)->orWhere("{$alias}.target_batch_from <=", (int) $profile->batch_year)->groupEnd()
            ->groupStart()->where("{$alias}.target_batch_to", null)->orWhere("{$alias}.target_batch_to >=", (int) $profile->batch_year)->groupEnd()
            ->groupStart()->where("{$alias}.target_program_id", null)->orWhere("{$alias}.target_program_id", (int) $profile->program_id)->groupEnd();
    }
}
