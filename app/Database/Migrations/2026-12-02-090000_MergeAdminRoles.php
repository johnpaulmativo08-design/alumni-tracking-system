<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Fewer user levels: "superadmin" and "officer" become one "admin" role (Alumni Office staff,
 * full control). Registrar, dean and alumni are unchanged. The demo "superadmin" account is
 * renamed to "admin" (admin@northbridge.test) when that address is free.
 */
class MergeAdminRoles extends Migration
{
    public function up(): void
    {
        $this->db->table('auth_groups_users')->whereIn('group', ['superadmin', 'officer'])->update(['group' => 'admin']);

        $sa = $this->db->table('users')->where('username', 'superadmin')->get()->getRow();
        if ($sa && ! $this->db->table('users')->where('username', 'admin')->countAllResults()
            && ! $this->db->table('auth_identities')->where('secret', 'admin@northbridge.test')->countAllResults()) {
            $this->db->table('users')->where('id', $sa->id)->update(['username' => 'admin']);
            $this->db->table('auth_identities')->where('user_id', $sa->id)->where('secret', 'superadmin@northbridge.test')->update(['secret' => 'admin@northbridge.test']);
        }
    }

    public function down(): void
    {
        // Not reversible in detail: we no longer know who was an officer. Everyone stays "admin".
    }
}
