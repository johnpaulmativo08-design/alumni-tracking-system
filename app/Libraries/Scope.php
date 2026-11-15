<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseBuilder;

/**
 * Which colleges a staff member may see. null = all colleges (reports.view-all);
 * otherwise the dean's assigned college ids ([0] when none, so queries return nothing).
 */
class Scope
{
    private static array $cache = [];

    public static function collegeIds(): ?array
    {
        $user = auth()->user();
        if ($user->can('reports.view-all')) {
            return null;
        }

        return self::$cache[$user->id] ??= array_map('intval', array_column(
            db_connect()->table('dean_assignments')->select('college_id')->where('user_id', $user->id)->get()->getResultArray(),
            'college_id',
        )) ?: [0];
    }

    /** Clear the per-request cache (tests reuse one process). */
    public static function reset(): void
    {
        self::$cache = [];
    }

    public static function label(): string
    {
        $ids = self::collegeIds();
        if ($ids === null) {
            return 'All colleges';
        }
        $names = array_column(db_connect()->table('colleges')->select('name')->whereIn('id', $ids)->get()->getResultArray(), 'name');

        return implode(', ', $names) ?: 'No college assigned';
    }

    /** Restrict a builder that has programs joined as `p`. */
    public static function apply(BaseBuilder $builder, string $programAlias = 'p'): BaseBuilder
    {
        $ids = self::collegeIds();
        if ($ids !== null) {
            $builder->whereIn("{$programAlias}.college_id", $ids);
        }

        return $builder;
    }
}
