<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Graduate tracer surveys: admin-built surveys with questions/options, targeted at batches or a
 * program. One response per alumnus per survey; answers hold a chosen option or free text.
 */
class CreateSurveyTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'             => ['type' => 'VARCHAR', 'constraint' => 200],
            'description'       => ['type' => 'TEXT', 'null' => true],
            'is_ched_tracer'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status'            => ['type' => 'ENUM', 'constraint' => ['draft', 'open', 'closed'], 'default' => 'draft'],
            'opens_at'          => ['type' => 'DATETIME', 'null' => true],
            'closes_at'         => ['type' => 'DATETIME', 'null' => true],
            'target_batch_from' => ['type' => 'SMALLINT', 'unsigned' => true, 'null' => true],
            'target_batch_to'   => ['type' => 'SMALLINT', 'unsigned' => true, 'null' => true],
            'target_program_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_by'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('target_program_id', 'programs', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('surveys');

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'survey_id'     => ['type' => 'INT', 'unsigned' => true],
            'section'       => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'question_text' => ['type' => 'VARCHAR', 'constraint' => 500],
            'type'          => ['type' => 'ENUM', 'constraint' => ['text', 'single', 'multiple', 'scale', 'date']],
            'is_required'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order'    => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['survey_id', 'sort_order']);
        $this->forge->addForeignKey('survey_id', 'surveys', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('survey_questions');

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'question_id' => ['type' => 'INT', 'unsigned' => true],
            'label'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'sort_order'  => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('question_id', 'survey_questions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('survey_options');

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'survey_id'    => ['type' => 'INT', 'unsigned' => true],
            'alumni_id'    => ['type' => 'INT', 'unsigned' => true],
            'submitted_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['survey_id', 'alumni_id']);
        $this->forge->addForeignKey('survey_id', 'surveys', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('alumni_id', 'alumni_profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('survey_responses');

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'response_id' => ['type' => 'INT', 'unsigned' => true],
            'question_id' => ['type' => 'INT', 'unsigned' => true],
            'option_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'answer_text' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['question_id', 'option_id']);
        $this->forge->addForeignKey('response_id', 'survey_responses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('question_id', 'survey_questions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('option_id', 'survey_options', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('survey_answers');
    }

    public function down(): void
    {
        foreach (['survey_answers', 'survey_responses', 'survey_options', 'survey_questions', 'surveys'] as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}
