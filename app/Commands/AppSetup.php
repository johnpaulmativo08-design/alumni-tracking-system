<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * php spark app:setup
 *
 * Run on every container start (see docker/start.sh): applies any new migrations, and — only when the
 * database has no users yet and SEED_DEMO=true — loads the fake demo dataset once. Never erases data.
 */
class AppSetup extends BaseCommand
{
    protected $group       = 'Alumni';
    protected $name        = 'app:setup';
    protected $description = 'Apply migrations; seed demo data once into an empty database when SEED_DEMO=true.';

    public function run(array $params): void
    {
        $this->call('migrate', ['all' => null]);

        if (filter_var(env('SEED_DEMO', false), FILTER_VALIDATE_BOOLEAN) && db_connect()->table('users')->countAllResults() === 0) {
            CLI::write('Empty database: loading demo data (takes a minute)…', 'yellow');
            $this->call('db:seed', ['DatabaseSeeder']);
        }
    }
}
