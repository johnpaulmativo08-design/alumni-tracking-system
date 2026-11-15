<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Optional stable key per question (e.g. "first_job_wait") so reports can find CHED tracer
 * questions regardless of wording or order. Also a short help text shown under the question.
 */
class AddCodeToSurveyQuestions extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('survey_questions', [
            'code'      => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true, 'after' => 'survey_id'],
            'help_text' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'question_text'],
        ]);
        $this->db->query('CREATE INDEX survey_questions_code ON survey_questions (survey_id, code)');
    }

    public function down(): void
    {
        $this->db->query('DROP INDEX survey_questions_code ON survey_questions');
        $this->forge->dropColumn('survey_questions', ['code', 'help_text']);
    }
}
