<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Portal modules: alumni stories (editorial content), community posts and reports, in-app
 * notifications, document requests, contact messages from the public site, and an opt-in flag
 * for appearing in the PUBLIC alumni directory (off by default — separate from the members-only
 * directory consent).
 */
class CreatePortalTables extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('alumni_profiles', [
            'privacy_public' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'privacy_show_contact'],
            'headline'       => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true, 'after' => 'privacy_public'],
        ]);

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'alumni_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 220],
            'person_name'  => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'person_role'  => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'program_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'batch_year'   => ['type' => 'SMALLINT', 'unsigned' => true, 'null' => true],
            'excerpt'      => ['type' => 'VARCHAR', 'constraint' => 300],
            'body'         => ['type' => 'TEXT'],
            'image_path'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_featured'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status'       => ['type' => 'ENUM', 'constraint' => ['draft', 'published'], 'default' => 'draft'],
            'published_at' => ['type' => 'DATETIME', 'null' => true],
            'created_by'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey(['status', 'published_at']);
        $this->forge->addForeignKey('alumni_id', 'alumni_profiles', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('program_id', 'programs', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('alumni_stories');

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'alumni_id'    => ['type' => 'INT', 'unsigned' => true],
            'kind'         => ['type' => 'ENUM', 'constraint' => ['update', 'achievement', 'question', 'opportunity'], 'default' => 'update'],
            'body'         => ['type' => 'TEXT'],
            'status'       => ['type' => 'ENUM', 'constraint' => ['visible', 'hidden'], 'default' => 'visible'],
            'report_count' => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
            'moderated_by' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['status', 'created_at']);
        $this->forge->addForeignKey('alumni_id', 'alumni_profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('moderated_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('community_posts');

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'post_id'     => ['type' => 'INT', 'unsigned' => true],
            'reporter_id' => ['type' => 'INT', 'unsigned' => true],
            'reason'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['post_id', 'reporter_id']);
        $this->forge->addForeignKey('post_id', 'community_posts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('reporter_id', 'alumni_profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('community_reports');

        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'unsigned' => true],
            'type'       => ['type' => 'VARCHAR', 'constraint' => 40],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 200],
            'body'       => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'url'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'read_at'    => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['user_id', 'read_at']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notifications');

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'alumni_id'     => ['type' => 'INT', 'unsigned' => true],
            'document_type' => ['type' => 'ENUM', 'constraint' => ['alumni_certificate', 'good_moral', 'transcript_copy', 'diploma_copy', 'alumni_id_card']],
            'purpose'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'copies'        => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 1],
            'delivery'      => ['type' => 'ENUM', 'constraint' => ['pickup', 'courier', 'email'], 'default' => 'pickup'],
            'status'        => ['type' => 'ENUM', 'constraint' => ['pending', 'processing', 'ready', 'released', 'declined'], 'default' => 'pending'],
            'staff_note'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'handled_by'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['status', 'created_at']);
        $this->forge->addForeignKey('alumni_id', 'alumni_profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('handled_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('document_requests');

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'topic'      => ['type' => 'ENUM', 'constraint' => ['general', 'account', 'records', 'events', 'partnership'], 'default' => 'general'],
            'message'    => ['type' => 'TEXT'],
            'status'     => ['type' => 'ENUM', 'constraint' => ['new', 'read', 'replied'], 'default' => 'new'],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['status', 'created_at']);
        $this->forge->createTable('contact_messages');
    }

    public function down(): void
    {
        foreach (['contact_messages', 'document_requests', 'notifications', 'community_reports', 'community_posts', 'alumni_stories'] as $t) {
            $this->forge->dropTable($t, true);
        }
        $this->forge->dropColumn('alumni_profiles', ['privacy_public', 'headline']);
    }
}
