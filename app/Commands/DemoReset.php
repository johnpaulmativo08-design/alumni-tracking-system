<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * php spark demo:reset --yes
 *
 * Rolls back and re-runs all migrations and seeds the full fake dataset
 * (about 2,100 graduates, 1,300 accounts, surveys, events, jobs). Also clears emailed files and
 * uploaded photos. Refuses to run in production.
 */
class DemoReset extends BaseCommand
{
    protected $group       = 'Alumni';
    protected $name        = 'demo:reset';
    protected $description = 'Rebuild the database with fresh demo data (development only).';
    protected $usage       = 'demo:reset --yes';
    protected $options     = ['--yes' => 'Confirm that all data will be erased'];

    public function run(array $params): void
    {
        if (ENVIRONMENT === 'production') {
            CLI::error('demo:reset is disabled in production.');

            return;
        }
        if (CLI::getOption('yes') === null && ! in_array('--yes', $params, true)) {
            CLI::write('This erases ALL data in "' . config('Database')->default['database'] . '". Run again with --yes to continue.', 'yellow');

            return;
        }


        foreach ([WRITEPATH . 'mail', WRITEPATH . 'uploads/photos', WRITEPATH . 'imports'] as $dir) {
            foreach (glob($dir . '/*') ?: [] as $f) {
                if (is_file($f) && basename($f) !== 'index.html') {
                    @unlink($f);
                }
            }
        }

        // Roll back and re-run every migration (app, Shield, Settings)
        $this->call('migrate:refresh', ['all' => null, 'f' => null]);
        $this->call('db:seed', ['DatabaseSeeder']);
        CLI::write('Demo data ready. Log in with the accounts listed in README.md.', 'green');
    }
}
