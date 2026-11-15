<?php

namespace Tests\Unit;

use App\Database\Seeds\TestSeeder;
use App\Libraries\GraduateImport;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class GraduateImportTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate   = true;
    protected $refresh   = true;
    protected $namespace = null;
    protected $seed      = TestSeeder::class;

    private function csv(string $body): string
    {
        $path = tempnam(sys_get_temp_dir(), 'grad') . '.csv';
        file_put_contents($path, "student_no,last_name,first_name,middle_name,sex,birthdate,program_code,year_graduated,semester,honors,email\n" . $body);

        return $path;
    }

    public function testClassifiesNewUpdatedAndInvalidRows(): void
    {
        $path = $this->csv(
            "2023-00001,Tolentino,Jessa,,F,2005-01-10,BSN,2026,2nd,,\n"        // new, F -> female
            . "2020-00001,Dizon-Cruz,Paolo,,male,2002-05-01,BSIT,2024,2nd,,\n" // existing -> update last_name
            . "2020-00002,Galang,Lea,,female,2002-08-09,BSIT,2024,2nd,,\n"     // existing, unchanged
            . "BAD,Reyes,Ana,,female,2002-08-09,BSIT,2024,2nd,,\n"             // bad student no
            . "2023-00002,Cruz,Ana,,female,13/40/2004,BSXYZ,2026,,,\n"          // bad date + program
        );
        $r = (new GraduateImport())->parse($path, 'csv');
        @unlink($path);

        $this->assertSame(['new' => 1, 'update' => 1, 'same' => 1, 'error' => 2], $r['counts']);
        $this->assertSame('female', $r['rows'][0]['data']['sex']);
        $this->assertSame(['last_name'], $r['rows'][1]['changes']);
        $this->assertStringContainsString('unknown program_code BSXYZ', implode(' ', $r['rows'][4]['errors']));
    }

    public function testApplyInsertsAndUpdates(): void
    {
        $path = $this->csv("2023-00009,Bondoc,Liza,,female,2004-03-02,BSIT,2026,2nd,,liza@example.test\n2020-00001,Dizon,Paolo,,male,2002-05-01,BSIT,2024,2nd,Cum Laude,\n");
        $imp  = new GraduateImport();
        $r    = $imp->parse($path, 'csv');
        @unlink($path);

        $this->assertSame([1, 1], $imp->apply($r['rows'], 1));
        $this->seeInDatabase('graduate_records', ['student_no' => '2023-00009', 'first_name' => 'Liza']);
        $this->seeInDatabase('graduate_records', ['student_no' => '2020-00001', 'honors' => 'Cum Laude']);
    }

    public function testMissingColumnsAreReported(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'grad') . '.csv';
        file_put_contents($path, "student_no,last_name\n2020-00003,Reyes\n");
        $r = (new GraduateImport())->parse($path, 'csv');
        @unlink($path);
        $this->assertStringContainsString('Missing column', $r['fatal']);
    }
}
