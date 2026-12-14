<?php

use App\Services\KomuteEstimator;
use App\Services\MatchScoreService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Pengujian mandiri mesin skor JobConnect (T060, Pasal XI).
 * Membandingkan keluaran MatchScoreService & KomuteEstimator terhadap perhitungan manual.
 */
final class MatchScoreServiceTest extends CIUnitTestCase
{
    private MatchScoreService $service;
    private KomuteEstimator $estimator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->estimator = new KomuteEstimator();
        $this->service   = new MatchScoreService($this->estimator);
    }

    private function baseCandidate(array $overrides = []): array
    {
        return array_merge([
            'city'                => 'Surabaya',
            'district'            => 'Sukolilo',
            'education_level'     => 's1',
            'experience_years'    => 2,
            'productive_hours'    => 'siang',
            'work_mode'           => 'hybrid',
            'work_style'          => 'kolaboratif',
            'env_pace'            => 'seimbang',
            'overtime_tolerance'  => 'sesekali',
            'comm_style'          => 'campuran',
            'max_commute_minutes' => 45,
        ], $overrides);
    }

    private function baseJob(array $overrides = []): array
    {
        return array_merge([
            'city'                 => 'Surabaya',
            'district'             => 'Sukolilo',
            'min_education'        => 's1',
            'min_experience_years' => 2,
            'work_hours'           => 'siang',
            'work_mode'            => 'hybrid',
            'work_style'           => 'kolaboratif',
            'env_pace'             => 'seimbang',
            'overtime_expectation' => 'sesekali',
            'comm_style'           => 'campuran',
        ], $overrides);
    }

    public function testKomuteEstimatorThreeFixedRules(): void
    {
        $this->assertSame(20, $this->estimator->estimateMinutes('Surabaya', 'Sukolilo', 'surabaya', ' sukolilo '));
        $this->assertSame(45, $this->estimator->estimateMinutes('Surabaya', 'Sukolilo', 'Surabaya', 'Gubeng'));
        $this->assertSame(120, $this->estimator->estimateMinutes('Surabaya', 'Sukolilo', 'Jakarta', 'Setiabudi'));
    }

    public function testWeightsSumExactlyToOneHundred(): void
    {
        $this->assertSame(100, array_sum(MatchScoreService::BOBOT));
        $this->assertSame(
            40,
            MatchScoreService::BOBOT['keterampilan']
            + MatchScoreService::BOBOT['pengalaman']
            + MatchScoreService::BOBOT['pendidikan']
        );
        $this->assertSame(
            60,
            MatchScoreService::BOBOT['mode_kerja']
            + MatchScoreService::BOBOT['komute']
            + MatchScoreService::BOBOT['jam_produktif']
            + MatchScoreService::BOBOT['tempo']
            + MatchScoreService::BOBOT['lembur']
            + MatchScoreService::BOBOT['gaya_kerja']
            + MatchScoreService::BOBOT['komunikasi']
        );
    }

    /**
     * Kasus 1: Pasangan sempurna — seluruh 10 dimensi cocok 1,0.
     * Manual: 25 + 10 + 5 + 14 + 12 + 10 + 9 + 8 + 4 + 3 = 100.
     */
    public function testCase01PerfectMatchScores100(): void
    {
        $res = $this->service->calculate(
            $this->baseCandidate(),
            $this->baseJob(),
            [1, 2, 3],
            [1, 2]
        );

        $this->assertSame(100, $res['skor']);
        $this->assertCount(10, $res['rincian']);
        foreach ($res['rincian'] as $item) {
            $this->assertArrayHasKey('dimensi', $item);
            $this->assertArrayHasKey('diperoleh', $item);
            $this->assertArrayHasKey('maksimum', $item);
            $this->assertArrayHasKey('alasan', $item);
            $this->assertEquals($item['maksimum'], $item['diperoleh']);
        }
    }

    /**
     * Kasus 2: Ketidakcocokan ekstrem (semua dimensi di titik terendah).
     * Manual: 0 + 0 + 0 + 0 + 0 + (0.2 * 10 = 2) + 0 + 0 + 0 + 0 = 2.
     */
    public function testCase02WorstMismatchScoresMinimum2(): void
    {
        $cand = $this->baseCandidate([
            'city'                => 'Surabaya',
            'district'            => 'Sukolilo',
            'education_level'     => 'sma',
            'experience_years'    => 0,
            'productive_hours'    => 'pagi',
            'work_mode'           => 'wfh',
            'work_style'          => 'mandiri',
            'env_pace'            => 'tenang',
            'overtime_tolerance'  => 'jarang',
            'comm_style'          => 'tertulis',
            'max_commute_minutes' => 30,
        ]);
        $job = $this->baseJob([
            'city'                 => 'Jakarta',
            'district'             => 'Setiabudi',
            'min_education'        => 's1',
            'min_experience_years' => 3,
            'work_hours'           => 'malam',
            'work_mode'            => 'wfo',
            'work_style'           => 'kolaboratif',
            'env_pace'             => 'dinamis',
            'overtime_expectation' => 'sering',
            'comm_style'           => 'lisan',
        ]);

        $res = $this->service->calculate($cand, $job, [10], [1, 2]);
        $this->assertSame(2, $res['skor']);
    }

    /**
     * Kasus 3: Pembulatan pada total akhir, bukan per dimensi (T058).
     * Manual:
     * - keterampilan: 1/3 * 25 = 8.333333...
     * - pengalaman: kurang 1 th -> 0.6 * 10 = 6.0
     * - pendidikan: d3 vs s1 -> 0.5 * 5 = 2.5
     * - mode_kerja: hybrid vs wfo -> 0.6 * 14 = 8.4
     * - komute: 45 mnt vs batas 40 (<= 50 = 1.25x) -> 0.5 * 12 = 6.0
     * - jam_produktif: fleksibel vs pagi -> 0.8 * 10 = 8.0
     * - tempo: jarak 1 -> 0.5 * 9 = 4.5
     * - lembur: jarang vs sesekali (kurang 1) -> 0.5 * 8 = 4.0
     * - gaya_kerja: jarak 1 -> 0.5 * 4 = 2.0
     * - komunikasi: jarak 1 -> 0.5 * 3 = 1.5
     * Total = 51.233333... -> round() = 51 (jika dibulatkan per dimensi akan jadi 52!).
     */
    public function testCase03FractionalScoresRoundOnlyOnFinalTotal(): void
    {
        $cand = $this->baseCandidate([
            'city'                => 'Surabaya',
            'district'            => 'Sukolilo',
            'education_level'     => 'd3',
            'experience_years'    => 1,
            'productive_hours'    => 'fleksibel',
            'work_mode'           => 'hybrid',
            'work_style'          => 'campuran',
            'env_pace'            => 'seimbang',
            'overtime_tolerance'  => 'jarang',
            'comm_style'          => 'campuran',
            'max_commute_minutes' => 40,
        ]);
        $job = $this->baseJob([
            'city'                 => 'Surabaya',
            'district'             => 'Gubeng',
            'min_education'        => 's1',
            'min_experience_years' => 2,
            'work_hours'           => 'pagi',
            'work_mode'            => 'wfo',
            'work_style'           => 'kolaboratif',
            'env_pace'             => 'dinamis',
            'overtime_expectation' => 'sesekali',
            'comm_style'           => 'lisan',
        ]);

        $res = $this->service->calculate($cand, $job, [1], [1, 2, 3]);
        $this->assertSame(51, $res['skor']);
    }

    /**
     * Kasus 4: KT-02 — Pelamar belum punya keterampilan tercatat.
     * Manual: 0 + 10 + 5 + 14 + 12 + 10 + 9 + 8 + 4 + 3 = 75.
     */
    public function testCase04KT02CandidateWithoutSkillsGetsZeroAndSuggestion(): void
    {
        $res = $this->service->calculate($this->baseCandidate(), $this->baseJob(), [], [1, 2, 3]);

        $this->assertSame(75, $res['skor']);
        $this->assertSame(0, $res['rincian'][0]['diperoleh']);
        $this->assertStringContainsString('Lengkapi daftar keterampilan', $res['rincian'][0]['alasan']);
    }

    /**
     * Kasus 5: KT-03 — Lowongan tanpa syarat keterampilan dianggap cocok penuh.
     * Manual: 25 + 10 + 5 + 14 + 12 + 10 + 9 + 8 + 4 + 3 = 100.
     */
    public function testCase05KT03JobWithoutRequiredSkillsGetsFullSkillScore(): void
    {
        $res = $this->service->calculate($this->baseCandidate(), $this->baseJob(), [], []);

        $this->assertSame(100, $res['skor']);
        $this->assertSame(25, $res['rincian'][0]['diperoleh']);
    }

    /**
     * Kasus 6: KT-04 — Lowongan WFH lintas kota (Surabaya × Jakarta, batas komute 15 menit).
     * Manual: komute tetap 12/12 -> total = 100.
     */
    public function testCase06KT04RemoteJobAcrossCitiesGetsFullCommuteScore(): void
    {
        $cand = $this->baseCandidate([
            'city'                => 'Surabaya',
            'district'            => 'Sukolilo',
            'work_mode'           => 'wfh',
            'max_commute_minutes' => 15,
        ]);
        $job = $this->baseJob([
            'city'      => 'Jakarta',
            'district'  => 'Setiabudi',
            'work_mode' => 'wfh',
        ]);

        $res = $this->service->calculate($cand, $job, [1, 2], [1, 2]);
        $this->assertSame(100, $res['skor']);
        $this->assertSame(12, $res['rincian'][4]['diperoleh']);
    }

    /**
     * Kasus 7: Batas komute tepat di 1,25x (45 mnt vs batas 36 mnt -> 6/12) vs melewati 1,25x (batas 35 mnt -> 0/12).
     * Manual: 94 dan 88.
     */
    public function testCase07CommuteBoundaryAt125Percent(): void
    {
        $job = $this->baseJob(['city' => 'Surabaya', 'district' => 'Gubeng', 'work_mode' => 'hybrid']);

        $resHalf = $this->service->calculate(
            $this->baseCandidate(['city' => 'Surabaya', 'district' => 'Sukolilo', 'max_commute_minutes' => 36]),
            $job,
            [1],
            [1]
        );
        $this->assertSame(94, $resHalf['skor']);
        $this->assertSame(6, $resHalf['rincian'][4]['diperoleh']);

        $resZero = $this->service->calculate(
            $this->baseCandidate(['city' => 'Surabaya', 'district' => 'Sukolilo', 'max_commute_minutes' => 35]),
            $job,
            [1],
            [1]
        );
        $this->assertSame(88, $resZero['skor']);
        $this->assertSame(0, $resZero['rincian'][4]['diperoleh']);
    }

    /**
     * Kasus 8: Toleransi lembur searah (pelamar 'sering' memenuhi lowongan 'jarang' dengan faktor 1,0).
     * Manual: 100.
     */
    public function testCase08HigherOvertimeToleranceGetsFullScore(): void
    {
        $res = $this->service->calculate(
            $this->baseCandidate(['overtime_tolerance' => 'sering']),
            $this->baseJob(['overtime_expectation' => 'jarang']),
            [1],
            [1]
        );

        $this->assertSame(100, $res['skor']);
        $this->assertSame(8, $res['rincian'][7]['diperoleh']);
    }

    /**
     * Kasus 9: Pasangan realistis campuran.
     * Manual:
     * - keterampilan: 2/3 * 25 = 16.6667
     * - pengalaman: 10, pendidikan: 5, mode_kerja: 14, komute (45 <= 45): 12
     * - jam_produktif (pagi vs siang): 0.2 * 10 = 2
     * - tempo (seimbang vs dinamis): 4.5
     * - lembur (sesekali vs sering): 4
     * - gaya_kerja (campuran vs kolaboratif): 2
     * - komunikasi (tertulis vs campuran): 1.5
     * Total = 71.6667 -> round() = 72.
     */
    public function testCase09RealisticMixedPairScores72(): void
    {
        $cand = $this->baseCandidate([
            'city'                => 'Surabaya',
            'district'            => 'Sukolilo',
            'productive_hours'    => 'pagi',
            'work_mode'           => 'hybrid',
            'work_style'          => 'campuran',
            'env_pace'            => 'seimbang',
            'overtime_tolerance'  => 'sesekali',
            'comm_style'          => 'tertulis',
            'max_commute_minutes' => 45,
        ]);
        $job = $this->baseJob([
            'city'                 => 'Surabaya',
            'district'             => 'Rungkut',
            'work_hours'           => 'siang',
            'work_mode'            => 'hybrid',
            'work_style'           => 'kolaboratif',
            'env_pace'             => 'dinamis',
            'overtime_expectation' => 'sering',
            'comm_style'           => 'campuran',
        ]);

        $res = $this->service->calculate($cand, $job, [1, 2], [1, 2, 3]);
        $this->assertSame(72, $res['skor']);
    }

    /**
     * Kasus 10: Deterministik mutlak (FR-031) — 20 pemanggilan identik menghasilkan keluaran identik.
     */
    public function testCase10DeterministicOutputAcrossRepeatedCalls(): void
    {
        $cand  = $this->baseCandidate(['experience_years' => 1, 'work_mode' => 'wfo']);
        $job   = $this->baseJob(['min_experience_years' => 2, 'work_mode' => 'hybrid']);
        $first = $this->service->calculate($cand, $job, [1, 3], [1, 2, 3]);

        for ($i = 0; $i < 20; $i++) {
            $this->assertSame($first, $this->service->calculate($cand, $job, [1, 3], [1, 2, 3]));
        }
    }
}
