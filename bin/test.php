<?php

declare(strict_types=1);

use MammogramLab\Service\AnalysisService;
use MammogramLab\Service\FeatureExtractor;
use MammogramLab\Service\MatrixParser;
use MammogramLab\Service\TemplateMatcher;

require __DIR__ . '/../src/bootstrap.php';

$config = require __DIR__ . '/../config/paper.php';

function assertTrue(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$parser = new MatrixParser();
$extractor = new FeatureExtractor();
$service = new AnalysisService($parser, $extractor, new TemplateMatcher());

assertTrue($config['paper']['pdf_doi'] === '10.14738/jbemi.24.1308', 'Paper DOI must be configured accurately.');
assertTrue(count($config['pipeline_stages']) === 4, 'The four paper workflow stages should be represented.');
assertTrue(count($config['feature_definitions']) === 10, 'Feature definitions should represent the statistical model.');
assertTrue(count($config['templates']) === 3, 'Template categories should be represented.');

$benignMatrix = $parser->parse($config['sample_matrices']['benign']);
assertTrue(count($benignMatrix) === 7 && count($benignMatrix[0]) === 7, 'Benign sample matrix should parse as 7 by 7.');
$benignFeatures = $extractor->extract($benignMatrix);
assertTrue($benignFeatures['entropy'] > 0, 'Entropy should be positive.');
assertTrue($benignFeatures['edge_density'] > 0, 'Edge density should be positive.');

$malignantAnalysis = $service->analyze($config['sample_matrices']['malignant'], $config, 'malignant-style sample');
assertTrue(in_array($malignantAnalysis['assessment_label'], ['malignant_review', 'early_stage_review'], true), 'Malignant-style sample should not be classified as benign pattern.');
assertTrue(count($malignantAnalysis['template_matches']) === 3, 'Analysis should return all template matches.');
assertTrue(isset($malignantAnalysis['features']['template_correlation']), 'Analysis should include template correlation feature.');

$benignAnalysis = $service->analyze($config['sample_matrices']['benign'], $config, 'benign-style sample');
assertTrue($benignAnalysis['confidence_score'] > 0, 'Benign-style analysis should produce a confidence score.');

try {
    $parser->parse("1 2 3\n4 5");
    assertTrue(false, 'Ragged matrix should fail validation.');
} catch (RuntimeException) {
    assertTrue(true, 'Ragged matrix rejected.');
}

echo 'test-suite-ok' . PHP_EOL;
