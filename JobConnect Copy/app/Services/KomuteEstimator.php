<?php

namespace App\Services;

/**
 * Estimator waktu tempuh (komute) tanpa jaringan dengan tiga aturan tetap.
 * Memenuhi plan.md bagian 5.4 dan Pasal VI constitution.
 */
class KomuteEstimator
{
    public const SAME_DISTRICT_MINUTES      = 20;
    public const SAME_CITY_DIFF_DIST_MINUTES = 45;
    public const DIFFERENT_CITY_MINUTES     = 120;

    public function estimateMinutes(
        ?string $cityA,
        ?string $districtA,
        ?string $cityB,
        ?string $districtB
    ): int {
        $normCityA = $this->normalize($cityA);
        $normCityB = $this->normalize($cityB);

        if ($normCityA === '' || $normCityB === '' || $normCityA !== $normCityB) {
            return self::DIFFERENT_CITY_MINUTES;
        }

        $normDistrictA = $this->normalize($districtA);
        $normDistrictB = $this->normalize($districtB);

        if ($normDistrictA !== '' && $normDistrictA === $normDistrictB) {
            return self::SAME_DISTRICT_MINUTES;
        }

        return self::SAME_CITY_DIFF_DIST_MINUTES;
    }

    private function normalize(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        return mb_strtolower(trim(preg_replace('/\s+/', ' ', $value) ?? ''));
    }
}
