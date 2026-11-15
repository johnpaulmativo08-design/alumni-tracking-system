<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Career history per alumnus: jobs (employment_records), further studies, and eligibilities
 * (board exams / civil service). These feed the CHED tracer and employment-rate reports.
 */
class CreateCareerTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'alumni_id'            => ['type' => 'INT', 'unsigned' => true],
            'employment_status'    => ['type' => 'ENUM', 'constraint' => ['employed', 'self_employed', 'unemployed', 'further_studies', 'not_seeking']],
            'employer_name'        => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'position'             => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'industry_id'          => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'employment_type'      => ['type' => 'ENUM', 'constraint' => ['regular', 'probationary', 'contractual', 'part_time', 'freelance', 'business_owner'], 'null' => true],
            'job_level'            => ['type' => 'ENUM', 'constraint' => ['rank_and_file', 'supervisory', 'managerial', 'executive', 'self_employed'], 'null' => true],
            'monthly_income_range' => ['type' => 'ENUM', 'constraint' => ['below_10k', '10k_20k', '20k_30k', '30k_50k', '50k_80k', 'above_80k'], 'null' => true],
            'is_course_related'    => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true],
            'location_type'        => ['type' => 'ENUM', 'constraint' => ['local', 'abroad'], 'null' => true],
            'country'              => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'city'                 => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'months_to_first_job'  => ['type' => 'SMALLINT', 'unsigned' => true, 'null' => true],
            'start_date'           => ['type' => 'DATE', 'null' => true],
            'end_date'             => ['type' => 'DATE', 'null' => true],
            'is_current'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['alumni_id', 'is_current']);
        $this->forge->addForeignKey('alumni_id', 'alumni_profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('industry_id', 'industries', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('employment_records');

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'alumni_id'  => ['type' => 'INT', 'unsigned' => true],
            'school'     => ['type' => 'VARCHAR', 'constraint' => 150],
            'degree'     => ['type' => 'VARCHAR', 'constraint' => 150],
            'field'      => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'start_year' => ['type' => 'SMALLINT', 'unsigned' => true, 'null' => true],
            'end_year'   => ['type' => 'SMALLINT', 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('alumni_id', 'alumni_profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('further_education');

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'alumni_id'   => ['type' => 'INT', 'unsigned' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'date_passed' => ['type' => 'DATE', 'null' => true],
            'rating'      => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('alumni_id', 'alumni_profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('eligibilities');
    }

    public function down(): void
    {
        $this->forge->dropTable('eligibilities', true);
        $this->forge->dropTable('further_education', true);
        $this->forge->dropTable('employment_records', true);
    }
}
