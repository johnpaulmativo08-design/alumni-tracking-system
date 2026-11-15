<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * System tables: dean scoping, RA 10173 consents, Google sign-in links, sent-notification log,
 * and an audit log of admin actions.
 */
class CreateSystemTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'unsigned' => true],
            'college_id' => ['type' => 'INT', 'unsigned' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['user_id', 'college_id']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('college_id', 'colleges', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('dean_assignments');

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'unsigned' => true],
            'version'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'accepted_at' => ['type' => 'DATETIME'],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['user_id', 'version']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('consents');

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'unsigned' => true],
            'provider'    => ['type' => 'VARCHAR', 'constraint' => 30],
            'provider_id' => ['type' => 'VARCHAR', 'constraint' => 191],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['provider', 'provider_id']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('user_oauth');

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'unsigned' => true],
            'type'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'related_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'channel'    => ['type' => 'ENUM', 'constraint' => ['email'], 'default' => 'email'],
            'sent_at'    => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['user_id', 'type', 'related_id']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notifications_log');

        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'action'     => ['type' => 'VARCHAR', 'constraint' => 60],
            'entity'     => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'entity_id'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'details'    => ['type' => 'TEXT', 'null' => true],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['entity', 'entity_id']);
        $this->forge->addKey('created_at');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('audit_logs');
    }

    public function down(): void
    {
        foreach (['audit_logs', 'notifications_log', 'user_oauth', 'consents', 'dean_assignments'] as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}
