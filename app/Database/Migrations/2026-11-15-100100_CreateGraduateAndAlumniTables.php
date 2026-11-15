<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * graduate_records = the registrar's official list of graduates (used to verify sign-ups).
 * alumni_profiles  = one profile per alumni user account, linked to a graduate record once matched.
 */
class CreateGraduateAndAlumniTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'student_no'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'last_name'      => ['type' => 'VARCHAR', 'constraint' => 80],
            'first_name'     => ['type' => 'VARCHAR', 'constraint' => 80],
            'middle_name'    => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'sex'            => ['type' => 'ENUM', 'constraint' => ['male', 'female']],
            'birthdate'      => ['type' => 'DATE'],
            'program_id'     => ['type' => 'INT', 'unsigned' => true],
            'year_graduated' => ['type' => 'SMALLINT', 'unsigned' => true],
            'semester'       => ['type' => 'ENUM', 'constraint' => ['1st', '2nd', 'summer'], 'default' => '2nd'],
            'honors'         => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'email'          => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'imported_by'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('student_no');
        $this->forge->addKey(['program_id', 'year_graduated']);
        $this->forge->addForeignKey('program_id', 'programs', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('imported_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('graduate_records');

        $this->forge->addField([
            'id'                        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'                   => ['type' => 'INT', 'unsigned' => true],
            'graduate_record_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'student_no'                => ['type' => 'VARCHAR', 'constraint' => 20],
            'last_name'                 => ['type' => 'VARCHAR', 'constraint' => 80],
            'first_name'                => ['type' => 'VARCHAR', 'constraint' => 80],
            'middle_name'               => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'sex'                       => ['type' => 'ENUM', 'constraint' => ['male', 'female']],
            'birthdate'                 => ['type' => 'DATE'],
            'civil_status'              => ['type' => 'ENUM', 'constraint' => ['single', 'married', 'widowed', 'separated'], 'default' => 'single'],
            'contact_no'                => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'address'                   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'city'                      => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'province'                  => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'country'                   => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Philippines'],
            'program_id'                => ['type' => 'INT', 'unsigned' => true],
            'batch_year'                => ['type' => 'SMALLINT', 'unsigned' => true],
            'photo_path'                => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'verification_status'       => ['type' => 'ENUM', 'constraint' => ['pending', 'verified', 'rejected'], 'default' => 'pending'],
            'verified_by'               => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'verified_at'               => ['type' => 'DATETIME', 'null' => true],
            'rejection_reason'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'privacy_show_in_directory' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'privacy_show_contact'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'                => ['type' => 'DATETIME', 'null' => true],
            'updated_at'                => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'                => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('user_id');
        $this->forge->addUniqueKey('graduate_record_id');
        $this->forge->addKey(['program_id', 'batch_year']);
        $this->forge->addKey('verification_status');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('graduate_record_id', 'graduate_records', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('program_id', 'programs', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('verified_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('alumni_profiles');
    }

    public function down(): void
    {
        $this->forge->dropTable('alumni_profiles', true);
        $this->forge->dropTable('graduate_records', true);
    }
}
