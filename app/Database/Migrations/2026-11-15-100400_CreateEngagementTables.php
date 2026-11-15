<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Announcements, events with RSVPs, and the alumni job board (alumni post, admin approves).
 */
class CreateEngagementTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'body'         => ['type' => 'TEXT'],
            'audience'     => ['type' => 'ENUM', 'constraint' => ['all', 'alumni', 'staff'], 'default' => 'all'],
            'is_pinned'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'published_at' => ['type' => 'DATETIME', 'null' => true],
            'created_by'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('published_at');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('announcements');

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'description' => ['type' => 'TEXT', 'null' => true],
            'venue'       => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'starts_at'   => ['type' => 'DATETIME'],
            'ends_at'     => ['type' => 'DATETIME', 'null' => true],
            'capacity'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['draft', 'published', 'cancelled'], 'default' => 'draft'],
            'created_by'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('starts_at');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('events');

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'event_id'   => ['type' => 'INT', 'unsigned' => true],
            'alumni_id'  => ['type' => 'INT', 'unsigned' => true],
            'status'     => ['type' => 'ENUM', 'constraint' => ['going', 'maybe', 'not_going'], 'default' => 'going'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['event_id', 'alumni_id']);
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('alumni_id', 'alumni_profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('event_rsvps');

        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'posted_by'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'company'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'title'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'description'     => ['type' => 'TEXT'],
            'industry_id'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'program_tags'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'location'        => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'employment_type' => ['type' => 'ENUM', 'constraint' => ['full_time', 'part_time', 'contractual', 'internship', 'remote'], 'default' => 'full_time'],
            'apply_url'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'apply_email'     => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'status'          => ['type' => 'ENUM', 'constraint' => ['pending', 'approved', 'rejected', 'closed'], 'default' => 'pending'],
            'reviewed_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'expires_at'      => ['type' => 'DATE', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['status', 'expires_at']);
        $this->forge->addForeignKey('posted_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('reviewed_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('industry_id', 'industries', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('job_posts');
    }

    public function down(): void
    {
        foreach (['job_posts', 'event_rsvps', 'events', 'announcements'] as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}
