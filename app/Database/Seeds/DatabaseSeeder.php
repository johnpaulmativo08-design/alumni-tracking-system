<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Entry point: `php spark db:seed DatabaseSeeder`.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ReferenceSeeder::class);
        $this->call(DemoUsersSeeder::class);
        $this->call(GraduateRecordsSeeder::class);
        $this->call(AlumniAccountsSeeder::class);
        $this->call(SurveysSeeder::class);
        $this->call(EngagementSeeder::class);
        $this->call(JobPostsSeeder::class);
        $this->call(PortalSeeder::class);
    }
}
