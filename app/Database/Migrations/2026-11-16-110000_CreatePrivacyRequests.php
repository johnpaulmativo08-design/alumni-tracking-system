<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * RA 10173 data-subject requests from alumni (correction or deletion), handled by the office.
 * Data downloads are self-service and only logged in audit_logs.
 */
class CreatePrivacyRequests extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'unsigned' => true],
            'type'        => ['type' => 'ENUM', 'constraint' => ['correction', 'deletion']],
            'details'     => ['type' => 'TEXT', 'null' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['pending', 'completed', 'declined'], 'default' => 'pending'],
            'resolved_by' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'resolved_at' => ['type' => 'DATETIME', 'null' => true],
            'note'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['status', 'created_at']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('resolved_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('privacy_requests');
    }

    public function down(): void
    {
        $this->forge->dropTable('privacy_requests', true);
    }
}
