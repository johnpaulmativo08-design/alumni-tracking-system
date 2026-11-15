<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use App\Libraries\ReportService;
use App\Libraries\Scope;
use CodeIgniter\HTTP\ResponseInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Reports hub, the employment-rate report, the CHED employability report, and their exports.
 */
class Reports extends BaseController
{
    private ReportService $svc;

    public function __construct()
    {
        $this->svc = new ReportService();
    }

    public function index(): string
    {
        $emp  = $this->svc->employment([]);
        $ched = $this->svc->chedSurveys();

        return view('admin/reports/index', [
            'title' => 'Reports', 'scope' => Scope::label(), 'emp' => $emp['total'],
            'latest' => $ched ? $this->svc->ched((int) $ched[0]->id, []) : null,
        ]);
    }

    public function employment(): string
    {
        $f = $this->filterInput();

        return view('admin/reports/employment', ['title' => 'Employment rate', 'r' => $this->svc->employment($f), 'colleges' => $this->colleges(), 'scope' => Scope::label()]);
    }

    public function ched(): string
    {
        $surveys = $this->svc->chedSurveys();
        $f       = $this->filterInput();
        $id      = (int) ($this->request->getGet('survey') ?: ($surveys[0]->id ?? 0));

        return view('admin/reports/ched', ['title' => 'CHED graduate employability', 'surveys' => $surveys, 'r' => $id ? $this->svc->ched($id, $f) : ['survey' => null],
            'colleges' => $this->colleges(), 'scope' => Scope::label()]);
    }

    public function export(string $report, string $format): ResponseInterface
    {
        $f    = $this->filterInput();
        $date = date('Y-m-d');
        if ($report === 'ched') {
            $surveys = $this->svc->chedSurveys();
            $id      = (int) ($this->request->getGet('survey') ?: ($surveys[0]->id ?? 0));
            $data    = $this->svc->ched($id, $f);
            $name    = "ched-employability-{$date}";
        } else {
            $data = $this->svc->employment($f);
            $name = "employment-rate-{$date}";
        }
        Audit::log('report.export', null, null, ['report' => $report, 'format' => $format, 'filters' => $f]);

        if ($format === 'pdf') {
            $html    = view("admin/reports/pdf_{$report}", ['r' => $data, 'scope' => Scope::label(), 'generated' => date('F j, Y g:i A')], ['debug' => false]);
            if (ENVIRONMENT === 'development' && $this->request->getGet('view') === 'html') {
                return $this->response->setBody($html); // dev-only: inspect the PDF's source layout
            }
            $options = new Options();
            $options->set('isRemoteEnabled', false);
            $options->set('defaultFont', 'DejaVu Sans');
            $pdf = new Dompdf($options);
            $pdf->loadHtml($html);
            $pdf->setPaper('A4', $report === 'employment' ? 'landscape' : 'portrait');
            $pdf->render();

            if ($this->request->getGet('view')) {
                // Open in the browser's PDF viewer instead of downloading
                return $this->response->setContentType('application/pdf')
                    ->setHeader('Content-Disposition', 'inline; filename="' . $name . '.pdf"')->setBody($pdf->output());
            }

            return $this->response->download("{$name}.pdf", $pdf->output())->setContentType('application/pdf');
        }

        return $this->response->download("{$name}.xlsx", $this->xlsx($report, $data))
            ->setContentType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    private function xlsx(string $report, array $r): string
    {
        $book  = new Spreadsheet();
        $sheet = $book->getActiveSheet();
        $title = $report === 'ched' ? 'CHED Graduate Employability Report' : 'Employment Rate Report';
        $sheet->setTitle($report === 'ched' ? 'Employability' : 'Employment rate');
        $sheet->fromArray([['Northbridge State University — ' . $title], ['Scope: ' . Scope::label() . ' · Generated ' . date('F j, Y g:i A')], []]);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        if ($report === 'ched') {
            $sheet->setCellValue('A3', 'Survey: ' . ($r['survey']->title ?? '—') . ' · Respondents: ' . ($r['total'] ?? 0) . ' of ' . ($r['targeted'] ?? 0));
            $head = ['Program', 'Targeted', 'Respondents', 'Response rate %', 'Presently employed', 'Not employed', 'Never employed', 'Employability %'];
            $rows = array_map(static fn ($x) => [$x['code'], $x['targeted'], $x['respondents'], $x['response_rate'], $x['employed'], $x['not_employed'], $x['never'], $x['employability']], $r['rows'] ?? []);
            $start = 5;
            $sheet->fromArray($head, null, "A{$start}");
            $sheet->fromArray($rows, null, 'A' . ($start + 1));
            $row = $start + count($rows) + 3;
            foreach (['employment_status' => 'Present employment status', 'work_place' => 'Place of work', 'job_related' => 'First job related to course',
                'first_job_wait' => 'Time to land first job', 'how_found' => 'How first job was found', 'initial_income' => 'Initial monthly earning',
                'curriculum' => 'Curriculum relevant to first job', 'competencies' => 'Useful competencies'] as $k => $label) {
                if (empty($r[$k]['options'])) {
                    continue;
                }
                $sheet->setCellValue("A{$row}", $label . ' (n=' . $r[$k]['answered'] . ')');
                $sheet->getStyle("A{$row}")->getFont()->setBold(true);
                $row++;
                foreach ($r[$k]['options'] as $o) {
                    $sheet->fromArray([$o['label'], $o['n'], $o['pct'] / 100], null, "A{$row}");
                    $sheet->getStyle("C{$row}")->getNumberFormat()->setFormatCode('0.0%');
                    $row++;
                }
                $row++;
            }
        } else {
            $head = [$r['group'] === 'batch' ? 'Batch' : 'Program', 'Graduates', 'Traced', 'Traced %', 'Employed', 'Self-employed', 'Unemployed', 'Further studies', 'Not seeking', 'Employment rate %', 'Course-related %', 'Abroad %', 'Avg months to 1st job'];
            $rows = [];
            foreach (array_merge($r['rows'], [$r['total']]) as $x) {
                $rows[] = [$x['label'], $x['graduates'], $x['traced'], $x['traced_pct'], $x['employed'], $x['self_employed'], $x['unemployed'], $x['studying'], $x['not_seeking'], $x['rate'], $x['related_pct'], $x['abroad_pct'], $x['months']];
            }
            $start = 5;
            $sheet->fromArray($head, null, "A{$start}");
            $sheet->fromArray($rows, null, 'A' . ($start + 1));
            $last = $start + count($rows);
            $sheet->getStyle("A{$last}:M{$last}")->getFont()->setBold(true);
            $sheet->setCellValue('A' . ($last + 2), 'Employment rate = (employed + self-employed) ÷ (employed + self-employed + unemployed). Alumni in further studies or not seeking work are outside the labor force.');
        }
        $headRow = 5;
        $sheet->getStyle("A{$headRow}:M{$headRow}")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle("A{$headRow}:" . ($report === 'ched' ? 'H' : 'M') . $headRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('14284B');
        foreach (range('A', 'M') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->freezePane('B' . ($headRow + 1));

        $tmp = tempnam(sys_get_temp_dir(), 'rpt');
        (new Xlsx($book))->save($tmp);
        $bin = file_get_contents($tmp);
        @unlink($tmp);

        return $bin;
    }

    private function filterInput(): array
    {
        return [
            'from'    => (int) $this->request->getGet('from') ?: null,
            'to'      => (int) $this->request->getGet('to') ?: null,
            'college' => (int) $this->request->getGet('college') ?: null,
            'group'   => $this->request->getGet('group') === 'batch' ? 'batch' : 'program',
        ];
    }

    private function colleges(): array
    {
        $b = db_connect()->table('colleges')->orderBy('name');
        if (($ids = Scope::collegeIds()) !== null) {
            $b->whereIn('id', $ids);
        }

        return array_column($b->get()->getResultArray(), 'name', 'id');
    }
}
