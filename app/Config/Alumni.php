<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Fixed choices used by alumni forms, validation and reports (value => label).
 * Values must match the ENUM columns in the migrations.
 */
class Alumni extends BaseConfig
{
    /** Bump when the privacy notice changes; alumni are asked to accept the new version. */
    public string $consentVersion = '2026-11';

    public array $civilStatus = [
        'single' => 'Single', 'married' => 'Married', 'widowed' => 'Widowed', 'separated' => 'Separated',
    ];

    public array $employmentStatus = [
        'employed'        => 'Employed',
        'self_employed'   => 'Self-employed / business owner',
        'unemployed'      => 'Unemployed, looking for work',
        'further_studies' => 'Taking further studies',
        'not_seeking'     => 'Not looking for work',
    ];

    public array $employmentType = [
        'regular' => 'Regular / permanent', 'probationary' => 'Probationary', 'contractual' => 'Contractual',
        'part_time' => 'Part-time', 'freelance' => 'Freelance', 'business_owner' => 'Business owner',
    ];

    public array $jobLevel = [
        'rank_and_file' => 'Rank and file / clerical', 'supervisory' => 'Supervisory', 'managerial' => 'Managerial',
        'executive' => 'Executive', 'self_employed' => 'Self-employed',
    ];

    public array $incomeRange = [
        'below_10k' => 'Below ₱10,000', '10k_20k' => '₱10,000 – ₱19,999', '20k_30k' => '₱20,000 – ₱29,999',
        '30k_50k' => '₱30,000 – ₱49,999', '50k_80k' => '₱50,000 – ₱79,999', 'above_80k' => '₱80,000 and above',
    ];

    public array $locationType = ['local' => 'Philippines', 'abroad' => 'Abroad'];

    /** Statuses that require employer details. */
    public array $workingStatuses = ['employed', 'self_employed'];
}
