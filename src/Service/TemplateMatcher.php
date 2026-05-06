<?php

declare(strict_types=1);

namespace MammogramLab\Service;

final class TemplateMatcher
{
    public function match(array $matrix, array $templates): array
    {
        $binary = $this->binaryMask($matrix);
        $matches = [];

        foreach ($templates as $template) {
            $templateMatrix = $template['matrix'] ?? $this->defaultMatrix((string) $template['shape']);
            $resized = $this->resizeBinary($binary, count($templateMatrix), count($templateMatrix[0]));
            $correlation = $this->normalizedCorrelation($resized, $templateMatrix);
            $matches[] = [
                'template' => $template['key'],
                'label' => $template['label'],
                'category' => $template['category'],
                'shape' => $template['shape'],
                'correlation' => round($correlation, 4),
            ];
        }

        usort($matches, fn (array $a, array $b): int => $b['correlation'] <=> $a['correlation']);
        return $matches;
    }

    public function classify(array $matches, array $features): array
    {
        $best = $matches[0] ?? ['category' => 'early_stage_review', 'correlation' => 0, 'label' => 'Review'];
        $kurtosis = (float) ($features['kurtosis'] ?? 0);
        $entropy = (float) ($features['entropy'] ?? 0);
        $edgeDensity = (float) ($features['edge_density'] ?? 0);
        $label = $best['category'] === 'benign' ? 'benign_pattern' : $best['category'];

        if ($kurtosis >= 5.5 || ($edgeDensity >= 24 && $best['category'] === 'malignant_review')) {
            $label = 'malignant_review';
        } elseif ($entropy >= 3.6 && $kurtosis < 4.5 && $best['category'] === 'benign') {
            $label = 'benign_pattern';
        }

        $confidence = min(99.0, max(1.0, ((float) $best['correlation'] * 70) + min(25, abs($kurtosis - 3) * 4)));

        return [
            'assessment_label' => $label,
            'confidence_score' => round($confidence, 2),
            'best_template' => $best,
        ];
    }

    private function binaryMask(array $matrix): array
    {
        $values = array_merge(...$matrix);
        sort($values);
        $threshold = $values[(int) floor(count($values) * 0.68)] ?? 0;

        return array_map(
            fn (array $row): array => array_map(fn (float $value): int => $value >= $threshold ? 1 : 0, $row),
            $matrix
        );
    }

    private function resizeBinary(array $matrix, int $targetRows, int $targetCols): array
    {
        $rows = count($matrix);
        $cols = count($matrix[0]);
        $out = [];

        for ($r = 0; $r < $targetRows; $r++) {
            $sourceR = (int) floor($r * $rows / $targetRows);
            $row = [];
            for ($c = 0; $c < $targetCols; $c++) {
                $sourceC = (int) floor($c * $cols / $targetCols);
                $row[] = (int) $matrix[min($rows - 1, $sourceR)][min($cols - 1, $sourceC)];
            }
            $out[] = $row;
        }

        return $out;
    }

    private function normalizedCorrelation(array $a, array $b): float
    {
        $flatA = array_merge(...$a);
        $flatB = array_merge(...$b);
        $meanA = array_sum($flatA) / max(1, count($flatA));
        $meanB = array_sum($flatB) / max(1, count($flatB));
        $numerator = 0.0;
        $denomA = 0.0;
        $denomB = 0.0;

        foreach ($flatA as $i => $value) {
            $da = $value - $meanA;
            $db = ($flatB[$i] ?? 0) - $meanB;
            $numerator += $da * $db;
            $denomA += $da ** 2;
            $denomB += $db ** 2;
        }

        $denom = sqrt($denomA * $denomB);
        return $denom > 0 ? max(0.0, min(1.0, ($numerator / $denom + 1) / 2)) : 0.0;
    }

    private function defaultMatrix(string $shape): array
    {
        return match ($shape) {
            'circular' => [[0,0,1,1,1,0,0],[0,1,1,1,1,1,0],[1,1,1,1,1,1,1],[1,1,1,1,1,1,1],[1,1,1,1,1,1,1],[0,1,1,1,1,1,0],[0,0,1,1,1,0,0]],
            'oval' => [[0,0,0,1,0,0,0],[0,0,1,1,1,0,0],[0,1,1,1,1,1,0],[1,1,1,1,1,1,1],[0,1,1,1,1,1,0],[0,0,1,1,1,0,0],[0,0,0,1,0,0,0]],
            default => [[0,1,0,1,1,0,0],[1,1,1,1,0,1,0],[0,1,1,1,1,1,0],[1,1,0,1,1,1,1],[0,1,1,1,0,1,1],[0,0,1,1,1,0,1],[0,0,0,1,0,1,0]],
        };
    }
}
