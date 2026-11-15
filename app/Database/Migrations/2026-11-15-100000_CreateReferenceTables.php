<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Reference data: colleges, their degree programs, and industries used for employment records.
 */
class CreateReferenceTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'code'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('colleges');

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'college_id'   => ['type' => 'INT', 'unsigned' => true],
            'code'         => ['type' => 'VARCHAR', 'constraint' => 20],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'degree_level' => ['type' => 'ENUM', 'constraint' => ['bachelor', 'master', 'doctorate'], 'default' => 'bachelor'],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('code');
        $this->forge->addForeignKey('college_id', 'colleges', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('programs');

        $this->forge->addField([
            'id'   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 120],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('industries');
    }

    public function down(): void
    {
        $this->forge->dropTable('industries', true);
        $this->forge->dropTable('programs', true);
        $this->forge->dropTable('colleges', true);
    }
}
