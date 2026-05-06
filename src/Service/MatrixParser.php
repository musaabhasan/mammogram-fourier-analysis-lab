<?php

declare(strict_types=1);

namespace MammogramLab\Service;

use RuntimeException;

final class MatrixParser
{
    public function parse(string $input): array
    {
        $input = trim($input);
        if ($input === '') {
            throw new RuntimeException('Paste a grayscale intensity matrix.');
        }

        $rows = preg_split('/\R+/', $input) ?: [];
        $matrix = [];
        $width = null;

        foreach ($rows as $row) {
            $row = trim($row);
            if ($row === '') {
                continue;
            }

            $values = preg_split('/[\s,;]+/', $row) ?: [];
            $numbers = [];
            foreach ($values as $value) {
                if ($value === '') {
                    continue;
                }
                if (!is_numeric($value)) {
                    throw new RuntimeException('Matrix values must be numeric.');
                }
                $numbers[] = max(0.0, min(255.0, (float) $value));
            }

            if ($numbers === []) {
                continue;
            }

            $width ??= count($numbers);
            if (count($numbers) !== $width) {
                throw new RuntimeException('Every matrix row must have the same number of columns.');
            }

            $matrix[] = $numbers;
        }

        if (count($matrix) < 3 || ($width ?? 0) < 3) {
            throw new RuntimeException('Matrix must be at least 3 by 3.');
        }

        if (count($matrix) > 64 || ($width ?? 0) > 64) {
            throw new RuntimeException('Matrix must be no larger than 64 by 64 for this research demo.');
        }

        return $matrix;
    }
}
