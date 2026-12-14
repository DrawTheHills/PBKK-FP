<?php

namespace App\Services;

use App\Models\CandidateProfileModel;
use App\Models\CandidateSkillModel;
use App\Models\JobModel;
use App\Models\JobSkillModel;

/**
 * Satu-satunya sumber kebenaran perhitungan skor kecocokan JobConnect (Pasal III).
 * Bobot: 40 kualifikasi + 60 kebiasaan = 100. Deterministik dan pembulatan pada total akhir.
 */
class MatchScoreService
{
    /**
     * Konstanta bobot per dimensi (tepat berjumlah 100).
     *
     * @var array<string, int>
     */
    public const BOBOT = [
        'keterampilan'  => 25,
        'pengalaman'    => 10,
        'pendidikan'    => 5,
        'mode_kerja'    => 14,
        'komute'        => 12,
        'jam_produktif' => 10,
        'tempo'         => 9,
        'lembur'        => 8,
        'gaya_kerja'    => 4,
        'komunikasi'    => 3,
    ];

    private const EDUCATION_SCALE = [
        'sma' => 0,
        'd3'  => 1,
        's1'  => 2,
        's2'  => 3,
        's3'  => 4,
    ];

    private const PACE_SCALE = [
        'tenang'   => 0,
        'seimbang' => 1,
        'dinamis'  => 2,
    ];

    private const WORK_STYLE_SCALE = [
        'mandiri'     => 0,
        'campuran'    => 1,
        'kolaboratif' => 2,
    ];

    private const COMM_STYLE_SCALE = [
        'tertulis' => 0,
        'campuran' => 1,
        'lisan'    => 2,
    ];

    private const OVERTIME_SCALE = [
        'jarang'   => 0,
        'sesekali' => 1,
        'sering'   => 2,
    ];

    private const LABELS = [
        'education' => [
            'sma' => 'SMA/SMK',
            'd3'  => 'D3',
            's1'  => 'S1',
            's2'  => 'S2',
            's3'  => 'S3',
        ],
        'work_mode' => [
            'wfo'    => 'WFO (kantor penuh)',
            'hybrid' => 'hybrid',
            'wfh'    => 'WFH (jarak jauh penuh)',
        ],
        'work_hours' => [
            'pagi'      => 'pagi',
            'siang'     => 'siang',
            'malam'     => 'malam',
            'fleksibel' => 'fleksibel',
        ],
        'env_pace' => [
            'tenang'   => 'tenang',
            'seimbang' => 'seimbang',
            'dinamis'  => 'dinamis',
        ],
        'overtime' => [
            'jarang'   => 'jarang lembur',
            'sesekali' => 'sesekali lembur',
            'sering'   => 'sering lembur',
        ],
        'work_style' => [
            'mandiri'     => 'mandiri',
            'campuran'    => 'campuran',
            'kolaboratif' => 'kolaboratif',
        ],
        'comm_style' => [
            'tertulis' => 'tertulis',
            'campuran' => 'campuran',
            'lisan'    => 'lisan',
        ],
    ];

    private KomuteEstimator $komuteEstimator;

    public function __construct(?KomuteEstimator $komuteEstimator = null)
    {
        $this->komuteEstimator = $komuteEstimator ?? new KomuteEstimator();
    }

    /**
     * Menghitung skor kecocokan secara murni (tanpa efek samping/acak).
     *
     * @param array<string, mixed> $candidate         Baris candidate_profiles
     * @param array<string, mixed> $job               Baris jobs
     * @param list<int>            $candidateSkillIds Daftar skill_id pelamar
     * @param list<int>            $jobSkillIds       Daftar skill_id lowongan
     *
     * @return array{
     *     skor: int,
     *     rincian: list<array{dimensi: string, diperoleh: float|int, maksimum: int, alasan: string}>
     * }
     */
    public function calculate(
        array $candidate,
        array $job,
        array $candidateSkillIds = [],
        array $jobSkillIds = []
    ): array {
        $candSkills = array_values(array_unique(array_map('intval', $candidateSkillIds)));
        $reqSkills  = array_values(array_unique(array_map('intval', $jobSkillIds)));

        $evaluations = [
            $this->scoreSkills($candSkills, $reqSkills),
            $this->scoreExperience((int) ($candidate['experience_years'] ?? 0), (int) ($job['min_experience_years'] ?? 0)),
            $this->scoreEducation((string) ($candidate['education_level'] ?? ''), (string) ($job['min_education'] ?? 'sma')),
            $this->scoreWorkMode((string) ($candidate['work_mode'] ?? ''), (string) ($job['work_mode'] ?? '')),
            $this->scoreCommute($candidate, $job),
            $this->scoreProductiveHours((string) ($candidate['productive_hours'] ?? ''), (string) ($job['work_hours'] ?? '')),
            $this->scoreOrdinalDimension(
                'Tempo lingkungan',
                self::BOBOT['tempo'],
                self::PACE_SCALE,
                self::LABELS['env_pace'],
                (string) ($candidate['env_pace'] ?? ''),
                (string) ($job['env_pace'] ?? '')
            ),
            $this->scoreOvertime((string) ($candidate['overtime_tolerance'] ?? ''), (string) ($job['overtime_expectation'] ?? '')),
            $this->scoreOrdinalDimension(
                'Gaya kerja',
                self::BOBOT['gaya_kerja'],
                self::WORK_STYLE_SCALE,
                self::LABELS['work_style'],
                (string) ($candidate['work_style'] ?? ''),
                (string) ($job['work_style'] ?? '')
            ),
            $this->scoreOrdinalDimension(
                'Gaya komunikasi',
                self::BOBOT['komunikasi'],
                self::COMM_STYLE_SCALE,
                self::LABELS['comm_style'],
                (string) ($candidate['comm_style'] ?? ''),
                (string) ($job['comm_style'] ?? '')
            ),
        ];

        $totalFloat = 0.0;
        $rincian    = [];

        foreach ($evaluations as $item) {
            $totalFloat += $item['raw'];
            $displayVal = round($item['raw'], 2);
            if (abs($displayVal - round($displayVal)) < 0.0001) {
                $displayVal = (int) round($displayVal);
            }

            $rincian[] = [
                'dimensi'   => $item['dimensi'],
                'diperoleh' => $displayVal,
                'maksimum'  => $item['maksimum'],
                'alasan'    => $item['alasan'],
            ];
        }

        $totalScore = (int) round($totalFloat);
        $totalScore = max(0, min(100, $totalScore));

        return [
            'skor'    => $totalScore,
            'rincian' => $rincian,
        ];
    }

    /**
     * Helper berbasis ID untuk menghitung skor langsung dari data di basis data.
     *
     * @return array{skor: int, rincian: list<array{dimensi: string, diperoleh: float|int, maksimum: int, alasan: string}>}|null
     */
    public function calculateForIds(int $candidateProfileId, int $jobId): ?array
    {
        $candidate = (new CandidateProfileModel())->find($candidateProfileId);
        $job       = (new JobModel())->find($jobId);

        if ($candidate === null || $job === null) {
            return null;
        }

        $candSkillIds = (new CandidateSkillModel())
            ->where('candidate_id', $candidateProfileId)
            ->findColumn('skill_id') ?? [];

        $jobSkillIds = (new JobSkillModel())
            ->where('job_id', $jobId)
            ->findColumn('skill_id') ?? [];

        return $this->calculate($candidate, $job, $candSkillIds, $jobSkillIds);
    }

    /**
     * @param list<int> $candSkills
     * @param list<int> $reqSkills
     *
     * @return array{dimensi: string, raw: float, maksimum: int, alasan: string}
     */
    private function scoreSkills(array $candSkills, array $reqSkills): array
    {
        $weight = self::BOBOT['keterampilan'];
        $reqCount = count($reqSkills);

        // KT-03: Lowongan tanpa syarat keterampilan dianggap cocok penuh
        if ($reqCount === 0) {
            return [
                'dimensi'  => 'Keterampilan',
                'raw'      => (float) $weight,
                'maksimum' => $weight,
                'alasan'   => 'Lowongan ini tidak mensyaratkan keterampilan khusus, sehingga dianggap cocok penuh.',
            ];
        }

        // KT-02: Pelamar belum memiliki keterampilan tercatat
        if (count($candSkills) === 0) {
            return [
                'dimensi'  => 'Keterampilan',
                'raw'      => 0.0,
                'maksimum' => $weight,
                'alasan'   => sprintf(
                    'Belum ada keterampilan tercatat pada profil pelamar (lowongan mensyaratkan %d keterampilan). Lengkapi daftar keterampilan untuk meningkatkan skor.',
                    $reqCount
                ),
            ];
        }

        $matchedCount = count(array_intersect($reqSkills, $candSkills));
        $factor       = $matchedCount / $reqCount;

        if ($matchedCount === $reqCount) {
            $reason = sprintf('Memenuhi seluruh %d keterampilan yang disyaratkan lowongan.', $reqCount);
        } elseif ($matchedCount > 0) {
            $reason = sprintf('Memiliki %d dari %d keterampilan yang disyaratkan lowongan.', $matchedCount, $reqCount);
        } else {
            $reason = sprintf('Belum ada keterampilan yang cocok dari %d keterampilan yang disyaratkan.', $reqCount);
        }

        return [
            'dimensi'  => 'Keterampilan',
            'raw'      => $weight * $factor,
            'maksimum' => $weight,
            'alasan'   => $reason,
        ];
    }

    /**
     * @return array{dimensi: string, raw: float, maksimum: int, alasan: string}
     */
    private function scoreExperience(int $candYears, int $minYears): array
    {
        $weight = self::BOBOT['pengalaman'];

        if ($candYears >= $minYears) {
            $factor = 1.0;
            $reason = sprintf('Pengalaman %d tahun memenuhi syarat minimum %d tahun.', $candYears, $minYears);
        } elseif ($candYears === $minYears - 1) {
            $factor = 0.6;
            $reason = sprintf('Pengalaman %d tahun hanya kurang 1 tahun dari syarat minimum %d tahun.', $candYears, $minYears);
        } else {
            $factor = 0.0;
            $reason = sprintf('Pengalaman %d tahun belum memenuhi syarat minimum %d tahun.', $candYears, $minYears);
        }

        return [
            'dimensi'  => 'Pengalaman',
            'raw'      => $weight * $factor,
            'maksimum' => $weight,
            'alasan'   => $reason,
        ];
    }

    /**
     * @return array{dimensi: string, raw: float, maksimum: int, alasan: string}
     */
    private function scoreEducation(string $candEdu, string $minEdu): array
    {
        $weight   = self::BOBOT['pendidikan'];
        $candRank = self::EDUCATION_SCALE[$candEdu] ?? -1;
        $minRank  = self::EDUCATION_SCALE[$minEdu] ?? 0;

        $candLabel = self::LABELS['education'][$candEdu] ?? 'belum diisi';
        $minLabel  = self::LABELS['education'][$minEdu] ?? $minEdu;

        if ($candRank >= $minRank) {
            $factor = 1.0;
            $reason = sprintf('Pendidikan %s memenuhi syarat minimum %s.', $candLabel, $minLabel);
        } elseif ($candRank === $minRank - 1) {
            $factor = 0.5;
            $reason = sprintf('Pendidikan %s berada satu tingkat di bawah syarat minimum %s.', $candLabel, $minLabel);
        } else {
            $factor = 0.0;
            $reason = sprintf('Pendidikan %s belum memenuhi syarat minimum %s.', $candLabel, $minLabel);
        }

        return [
            'dimensi'  => 'Pendidikan',
            'raw'      => $weight * $factor,
            'maksimum' => $weight,
            'alasan'   => $reason,
        ];
    }

    /**
     * @return array{dimensi: string, raw: float, maksimum: int, alasan: string}
     */
    private function scoreWorkMode(string $candMode, string $jobMode): array
    {
        $weight    = self::BOBOT['mode_kerja'];
        $candLabel = self::LABELS['work_mode'][$candMode] ?? $candMode;
        $jobLabel  = self::LABELS['work_mode'][$jobMode] ?? $jobMode;

        if ($candMode !== '' && $candMode === $jobMode) {
            $factor = 1.0;
            $reason = sprintf('Pelamar dan lowongan sama-sama memilih mode %s.', $jobLabel);
        } elseif ($candMode === 'hybrid' || $jobMode === 'hybrid') {
            $factor = 0.6;
            $reason = sprintf('Cocok sebagian: pelamar memilih %s sedangkan lowongan %s.', $candLabel, $jobLabel);
        } else {
            $factor = 0.0;
            $reason = sprintf('Mode kerja bertolak belakang: pelamar memilih %s sedangkan lowongan %s.', $candLabel, $jobLabel);
        }

        return [
            'dimensi'  => 'Mode kerja',
            'raw'      => $weight * $factor,
            'maksimum' => $weight,
            'alasan'   => $reason,
        ];
    }

    /**
     * @param array<string, mixed> $candidate
     * @param array<string, mixed> $job
     *
     * @return array{dimensi: string, raw: float, maksimum: int, alasan: string}
     */
    private function scoreCommute(array $candidate, array $job): array
    {
        $weight  = self::BOBOT['komute'];
        $jobMode = (string) ($job['work_mode'] ?? '');

        // KT-04: Lowongan jarak jauh penuh (WFH) selalu mendapat nilai komute penuh
        if ($jobMode === 'wfh') {
            return [
                'dimensi'  => 'Batas komute',
                'raw'      => (float) $weight,
                'maksimum' => $weight,
                'alasan'   => 'Lowongan sepenuhnya jarak jauh (WFH), sehingga waktu tempuh mendapat nilai penuh.',
            ];
        }

        $estimated = $this->komuteEstimator->estimateMinutes(
            (string) ($candidate['city'] ?? ''),
            (string) ($candidate['district'] ?? ''),
            (string) ($job['city'] ?? ''),
            (string) ($job['district'] ?? '')
        );
        $maxCommute = (int) ($candidate['max_commute_minutes'] ?? 0);

        if ($maxCommute > 0 && $estimated <= $maxCommute) {
            $factor = 1.0;
            $reason = sprintf('Estimasi komute %d menit, masih di bawah atau sama dengan batas %d menit.', $estimated, $maxCommute);
        } elseif ($maxCommute > 0 && $estimated <= ($maxCommute * 1.25)) {
            $factor = 0.5;
            $reason = sprintf('Estimasi komute %d menit, sedikit di atas batas %d menit (masih dalam toleransi 1,25×).', $estimated, $maxCommute);
        } else {
            $factor = 0.0;
            $reason = sprintf('Estimasi komute %d menit melebihi batas maksimal %d menit.', $estimated, $maxCommute);
        }

        return [
            'dimensi'  => 'Batas komute',
            'raw'      => $weight * $factor,
            'maksimum' => $weight,
            'alasan'   => $reason,
        ];
    }

    /**
     * @return array{dimensi: string, raw: float, maksimum: int, alasan: string}
     */
    private function scoreProductiveHours(string $candHours, string $jobHours): array
    {
        $weight    = self::BOBOT['jam_produktif'];
        $candLabel = self::LABELS['work_hours'][$candHours] ?? $candHours;
        $jobLabel  = self::LABELS['work_hours'][$jobHours] ?? $jobHours;

        if ($candHours !== '' && $candHours === $jobHours) {
            $factor = 1.0;
            $reason = sprintf('Jam produktif pelamar dan jam kerja lowongan sama-sama %s.', $jobLabel);
        } elseif ($candHours === 'fleksibel' || $jobHours === 'fleksibel') {
            $factor = 0.8;
            $reason = sprintf('Cocok baik: salah satu pihak fleksibel (pelamar %s, lowongan %s).', $candLabel, $jobLabel);
        } else {
            $factor = 0.2;
            $reason = sprintf('Jam kerja berbeda: pelamar produktif di waktu %s, lowongan beroperasi pada waktu %s.', $candLabel, $jobLabel);
        }

        return [
            'dimensi'  => 'Jam produktif',
            'raw'      => $weight * $factor,
            'maksimum' => $weight,
            'alasan'   => $reason,
        ];
    }

    /**
     * @return array{dimensi: string, raw: float, maksimum: int, alasan: string}
     */
    private function scoreOvertime(string $candTolerance, string $jobExpectation): array
    {
        $weight    = self::BOBOT['lembur'];
        $candRank  = self::OVERTIME_SCALE[$candTolerance] ?? -1;
        $jobRank   = self::OVERTIME_SCALE[$jobExpectation] ?? 0;
        $candLabel = self::LABELS['overtime'][$candTolerance] ?? $candTolerance;
        $jobLabel  = self::LABELS['overtime'][$jobExpectation] ?? $jobExpectation;

        if ($candRank >= $jobRank) {
            $factor = 1.0;
            $reason = sprintf('Toleransi lembur pelamar (%s) memenuhi atau melampaui harapan lowongan (%s).', $candLabel, $jobLabel);
        } elseif (($jobRank - $candRank) === 1) {
            $factor = 0.5;
            $reason = sprintf('Toleransi lembur pelamar (%s) satu tingkat di bawah harapan lowongan (%s).', $candLabel, $jobLabel);
        } else {
            $factor = 0.0;
            $reason = sprintf('Toleransi lembur pelamar (%s) tidak sesuai dengan harapan lowongan (%s).', $candLabel, $jobLabel);
        }

        return [
            'dimensi'  => 'Toleransi lembur',
            'raw'      => $weight * $factor,
            'maksimum' => $weight,
            'alasan'   => $reason,
        ];
    }

    /**
     * @param array<string, int>    $scale
     * @param array<string, string> $labels
     *
     * @return array{dimensi: string, raw: float, maksimum: int, alasan: string}
     */
    private function scoreOrdinalDimension(
        string $dimensionName,
        int $weight,
        array $scale,
        array $labels,
        string $candVal,
        string $jobVal
    ): array {
        $candRank  = $scale[$candVal] ?? null;
        $jobRank   = $scale[$jobVal] ?? null;
        $candLabel = $labels[$candVal] ?? $candVal;
        $jobLabel  = $labels[$jobVal] ?? $jobVal;

        if ($candRank === null || $jobRank === null) {
            return [
                'dimensi'  => $dimensionName,
                'raw'      => 0.0,
                'maksimum' => $weight,
                'alasan'   => sprintf('%s belum lengkap untuk dibandingkan.', $dimensionName),
            ];
        }

        $distance = abs($candRank - $jobRank);
        if ($distance === 0) {
            $factor = 1.0;
            $reason = sprintf('%s cocok penuh: kedua pihak sama-sama %s.', $dimensionName, $jobLabel);
        } elseif ($distance === 1) {
            $factor = 0.5;
            $reason = sprintf('%s cocok sebagian: pelamar %s, sedangkan lowongan %s.', $dimensionName, $candLabel, $jobLabel);
        } else {
            $factor = 0.0;
            $reason = sprintf('%s berbeda jauh: pelamar %s, sedangkan lowongan %s.', $dimensionName, $candLabel, $jobLabel);
        }

        return [
            'dimensi'  => $dimensionName,
            'raw'      => $weight * $factor,
            'maksimum' => $weight,
            'alasan'   => $reason,
        ];
    }
}
