<?php

declare(strict_types=1);

namespace MammogramLab\Service;

final class AnalysisService
{
    public function __construct(
        private readonly MatrixParser $parser,
        private readonly FeatureExtractor $extractor,
        private readonly TemplateMatcher $matcher
    ) {
    }

    public function analyze(string $matrixText, array $config, string $sampleLabel = 'Research sample'): array
    {
        $matrix = $this->parser->parse($matrixText);
        $features = $this->extractor->extract($matrix);
        $templates = array_map(function (array $template): array {
            $template['matrix'] = $this->templateMatrix((string) $template['shape']);
            return $template;
        }, $config['templates'] ?? []);

        $matches = $this->matcher->match($matrix, $templates);
        $classification = $this->matcher->classify($matches, $features);
        $features['template_correlation'] = (float) ($classification['best_template']['correlation'] ?? 0);

        return [
            'sample_label' => trim($sampleLabel) !== '' ? trim($sampleLabel) : 'Research sample',
            'rows' => count($matrix),
            'cols' => count($matrix[0]),
            'matrix' => $matrix,
            'features' => $features,
            'template_matches' => $matches,
            'assessment_label' => $classification['assessment_label'],
            'confidence_score' => $classification['confidence_score'],
            'best_template' => $classification['best_template'],
        ];
    }

    private function templateMatrix(string $shape): array
    {
        return match ($shape) {
            'circular' => [[0,0,1,1,1,0,0],[0,1,1,1,1,1,0],[1,1,1,1,1,1,1],[1,1,1,1,1,1,1],[1,1,1,1,1,1,1],[0,1,1,1,1,1,0],[0,0,1,1,1,0,0]],
            'oval' => [[0,0,0,1,0,0,0],[0,0,1,1,1,0,0],[0,1,1,1,1,1,0],[1,1,1,1,1,1,1],[0,1,1,1,1,1,0],[0,0,1,1,1,0,0],[0,0,0,1,0,0,0]],
            default => [[0,1,0,1,1,0,0],[1,1,1,1,0,1,0],[0,1,1,1,1,1,0],[1,1,0,1,1,1,1],[0,1,1,1,0,1,1],[0,0,1,1,1,0,1],[0,0,0,1,0,1,0]],
        };
    }
}
