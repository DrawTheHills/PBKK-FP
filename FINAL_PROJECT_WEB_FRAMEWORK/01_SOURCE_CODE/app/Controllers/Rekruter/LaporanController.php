<?php

namespace App\Controllers\Rekruter;

use App\Controllers\BaseController;
use App\Models\CompanyModel;
use App\Services\LaporanService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class LaporanController extends BaseController
{
    public function index()
    {
        $company = $this->requireCompany();
        if ($company instanceof RedirectResponse) {
            return $company;
        }

        $startDate = (string) $this->request->getGet('tanggal_mulai');
        $endDate   = (string) $this->request->getGet('tanggal_selesai');

        $report = (new LaporanService())->getCompanyFunnel(
            (int) $company['id'],
            $startDate,
            $endDate
        );

        return view('rekruter/laporan/index', [
            'title'      => 'Laporan Corong Rekrutmen - Rekruter JobConnect',
            'company'    => $company,
            'rows'       => $report['rows'],
            'totals'     => $report['totals'],
            'startDate'  => $report['start_date'],
            'endDate'    => $report['end_date'],
        ]);
    }

    public function exportCsv(): ResponseInterface|RedirectResponse
    {
        $company = $this->requireCompany();
        if ($company instanceof RedirectResponse) {
            return $company;
        }

        $startDate = (string) $this->request->getGet('tanggal_mulai');
        $endDate   = (string) $this->request->getGet('tanggal_selesai');

        $report = (new LaporanService())->getCompanyFunnel(
            (int) $company['id'],
            $startDate,
            $endDate
        );

        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, [
            'ID Lowongan',
            'Judul Lowongan',
            'Kategori',
            'Status',
            'Tayangan',
            'Minat',
            'Match',
            'Lamaran',
            'Diterima',
        ]);

        foreach ($report['rows'] as $row) {
            fputcsv($stream, [
                $row['job_id'],
                $this->sanitizeCsvCell((string) $row['title']),
                $this->sanitizeCsvCell((string) $row['category_name']),
                jc_label('job_status', (string) $row['status']),
                $row['view_count'],
                $row['minat'],
                $row['match_count'],
                $row['lamaran'],
                $row['diterima'],
            ]);
        }

        fputcsv($stream, [
            '',
            'TOTAL',
            '',
            '',
            $report['totals']['view_count'],
            $report['totals']['minat'],
            $report['totals']['match_count'],
            $report['totals']['lamaran'],
            $report['totals']['diterima'],
        ]);

        rewind($stream);
        $csvContent = (string) stream_get_contents($stream);
        fclose($stream);

        $suffix   = ($report['start_date'] !== '' || $report['end_date'] !== '')
            ? '_' . ($report['start_date'] ?: 'awal') . '_sd_' . ($report['end_date'] ?: 'akhir')
            : '_' . date('Ymd');
        $filename = 'laporan-corong-jobconnect' . $suffix . '.csv';

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csvContent);
    }

    /**
     * @return array<string, mixed>|RedirectResponse
     */
    private function requireCompany()
    {
        $companyId = session()->get('company_id');
        if (empty($companyId)) {
            return redirect()->to(site_url('rekruter/perusahaan'))
                ->with('warning', 'Lengkapi profil perusahaan Anda terlebih dahulu untuk membuka laporan.');
        }

        $company = (new CompanyModel())->find((int) $companyId);
        if ($company === null) {
            return redirect()->to(site_url('rekruter/perusahaan'))
                ->with('warning', 'Profil perusahaan tidak ditemukan.');
        }

        return $company;
    }

    private function sanitizeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
