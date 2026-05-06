<?php

declare(strict_types=1);

namespace MammogramLab\Service;

final class FeatureExtractor
{
    public function extract(array $matrix): array
    {
        $values = $this->flatten($matrix);
        $count = max(1, count($values));
        $mean = array_sum($values) / $count;
        $variance = array_sum(array_map(fn (float $value): float => ($value - $mean) ** 2, $values)) / $count;
        $std = sqrt($variance);
        $skewness = $std > 0 ? array_sum(array_map(fn (float $value): float => (($value - $mean) / $std) ** 3, $values)) / $count : 0.0;
        $kurtosis = $std > 0 ? array_sum(array_map(fn (float $value): float => (($value - $mean) / $std) ** 4, $values)) / $count : 0.0;
        $histogram = $this->histogram($values, 16);
        $probabilities = array_map(fn (int $bin): float => $bin / $count, $histogram);
        $energy = array_sum(array_map(fn (float $p): float => $p ** 2, $probabilities));
        $entropy = 0.0;
        foreach ($probabilities as $p) {
            if ($p > 0) {
                $entropy -= $p * log($p, 2);
            }
        }

        return [
            'mean_intensity' => round($mean, 4),
            'standard_deviation' => round($std, 4),
            'skewness' => round($skewness, 4),
            'kurtosis' => round($kurtosis, 4),
            'energy' => round($energy, 6),
            'entropy' => round($entropy, 4),
            'autocorrelation' => round($this->autocorrelation($matrix), 4),
            'covariance' => round($this->covariance($matrix), 4),
            'edge_density' => round($this->edgeDensity($matrix), 4),
        ];
    }

    public function edgeDensity(array $matrix): float
    {
        $rows = count($matrix);
        $cols = count($matrix[0]);
        $total = 0.0;
        $count = 0;

        for ($r = 0; $r < $rows - 1; $r++) {
            for ($c = 0; $c < $cols - 1; $c++) {
                $gx = abs($matrix[$r][$c + 1] - $matrix[$r][$c]);
                $gy = abs($matrix[$r + 1][$c] - $matrix[$r][$c]);
                $total += sqrt(($gx ** 2) + ($gy ** 2));
                $count++;
            }
        }

        return $count > 0 ? $total / $count : 0.0;
    }

    private function autocorrelation(array $matrix): float
    {
        $pairs = $this->neighborPairs($matrix);
        if ($pairs === []) {
            return 0.0;
        }

        $sum = 0.0;
        foreach ($pairs as [$a, $b]) {
            $sum += $a * $b;
        }

        return $sum / count($pairs);
    }

    private function covariance(array $matrix): float
    {
        $pairs = $this->neighborPairs($matrix);
        if ($pairs === []) {
            return 0.0;
        }

        $aValues = array_column($pairs, 0);
        $bValues = array_column($pairs, 1);
        $meanA = array_sum($aValues) / count($aValues);
        $meanB = array_sum($bValues) / count($bValues);
        $sum = 0.0;

        foreach ($pairs as [$a, $b]) {
            $sum += ($a - $meanA) * ($b - $meanB);
        }

        return $sum / count($pairs);
    }

    private function neighborPairs(array $matrix): array
    {
        $pairs = [];
        $rows = count($matrix);
        $cols = count($matrix[0]);

        for ($r = 0; $r < $rows; $r++) {
            for ($c = 0; $c < $cols - 1; $c++) {
                $pairs[] = [(float) $matrix[$r][$c], (float) $matrix[$r][$c + 1]];
            }
        }

        return $pairs;
    }

    private function histogram(array $values, int $bins): array
    {
        $histogram = array_fill(0, $bins, 0);
        foreach ($values as $value) {
            $index = (int) floor(max(0, min(255, $value)) / 256 * $bins);
            $histogram[min($bins - 1, $index)]++;
        }

        return $histogram;
    }

    private function flatten(array $matrix): array
    {
        return array_merge(...$matrix);
    }
}
