<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * The six colleges become six campuses (same rows, same ids), so every program, dean assignment
 * and report stays attached exactly as before — only the names and codes change.
 */
class CollegesToCampuses extends Migration
{
    public const MAP = [
        'CCS'  => ['MAIN', 'Main Campus (Don Severino de las Alas Campus)'],
        'CBA'  => ['BACOOR', 'Bacoor Campus'],
        'CEd'  => ['CARMONA', 'Carmona Campus'],
        'CEA'  => ['CAVITE-CITY', 'Cavite City Campus'],
        'CHAS' => ['GEN-TRIAS', 'General Trias City Campus'],
        'CCJE' => ['IMUS', 'Imus Campus'],
    ];

    public function up(): void
    {
        foreach (self::MAP as $old => [$code, $name]) {
            $this->db->table('colleges')->where('code', $old)->update(['code' => $code, 'name' => $name, 'updated_at' => date('Y-m-d H:i:s')]);
        }
    }

    public function down(): void
    {
        $names = ['CCS' => 'College of Computing Studies', 'CBA' => 'College of Business and Accountancy', 'CEd' => 'College of Education',
            'CEA' => 'College of Engineering and Architecture', 'CHAS' => 'College of Health and Allied Sciences', 'CCJE' => 'College of Criminal Justice Education'];
        foreach (self::MAP as $old => [$code]) {
            $this->db->table('colleges')->where('code', $code)->update(['code' => $old, 'name' => $names[$old]]);
        }
    }
}
