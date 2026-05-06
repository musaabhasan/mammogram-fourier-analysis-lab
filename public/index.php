<?php

declare(strict_types=1);

if (PHP_SAPI === 'cli-server') {
    $assetPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $assetFile = realpath(__DIR__ . $assetPath);

    if ($assetFile !== false && str_starts_with($assetFile, __DIR__) && is_file($assetFile)) {
        return false;
    }
}

use MammogramLab\Repository\LabRepository;
use MammogramLab\Security\Csrf;
use MammogramLab\Security\SecurityHeaders;
use MammogramLab\Service\AnalysisService;
use MammogramLab\Service\FeatureExtractor;
use MammogramLab\Service\MatrixParser;
use MammogramLab\Service\TemplateMatcher;
use MammogramLab\Support\Database;
use MammogramLab\Support\Json;
use MammogramLab\Support\View;

require __DIR__ . '/../src/bootstrap.php';

SecurityHeaders::apply();
Csrf::start();

$config = require __DIR__ . '/../config/paper.php';
$repository = new LabRepository(Database::tryConnection());
$analysisService = new AnalysisService(new MatrixParser(), new FeatureExtractor(), new TemplateMatcher());
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($path === '/health') {
    jsonResponse(['status' => 'ok', 'service' => $config['portal']['slug']]);
}

if ($path === '/api/summary') {
    jsonResponse([
        'portal' => $config['portal'],
        'paper' => $config['paper'],
        'summary' => $repository->summary(),
        'pipeline_stages' => $config['pipeline_stages'],
        'features' => $config['feature_definitions'],
        'templates' => $config['templates'],
    ]);
}

if ($path === '/api/analyze' && $method === 'POST') {
    try {
        $analysis = $analysisService->analyze((string) ($_POST['matrix'] ?? ''), $config, (string) ($_POST['sample_label'] ?? 'API sample'));
        jsonResponse($analysis);
    } catch (Throwable $exception) {
        jsonResponse(['message' => $exception->getMessage()], 422);
    }
}

if ($path === '/analyzer' && $method === 'POST') {
    handleAnalyzerPost($config, $repository, $analysisService);
}

if ($path === '/analyzer') {
    sendPage($config, 'Analyzer', renderAnalyzer($config, $repository));
}

if ($path === '/paper') {
    sendPage($config, 'Paper Alignment', renderPaper($config));
}

sendPage($config, 'Dashboard', renderDashboard($config, $repository));

function handleAnalyzerPost(array $config, LabRepository $repository, AnalysisService $analysisService): void
{
    if (!Csrf::valid($_POST['_csrf_token'] ?? null)) {
        sendPage($config, 'Session expired', '<section class="panel"><h1>Session expired</h1><p>Please refresh and try again.</p></section>', 419);
    }

    try {
        $matrixText = (string) ($_POST['matrix'] ?? '');
        $analysis = $analysisService->analyze($matrixText, $config, (string) ($_POST['sample_label'] ?? 'Research sample'));
        $uuid = $repository->saveAnalysis($matrixText, $analysis);
        sendPage($config, 'Analysis Result', renderAnalysisResult($analysis, $uuid));
    } catch (Throwable $exception) {
        $message = View::e($exception->getMessage());
        sendPage($config, 'Validation error', '<section class="panel form-panel"><h1>Validation error</h1><p>' . $message . '</p><p><a class="button-link" href="/analyzer">Return to analyzer</a></p></section>', 422);
    }
}

function sendPage(array $config, string $title, string $body, int $status = 200): void
{
    http_response_code($status);
    echo layout($config, $title, $body);
    exit;
}

function jsonResponse(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo Json::encode($payload);
    exit;
}

function layout(array $config, string $title, string $body): string
{
    $appTitle = View::e((string) $config['portal']['title']);
    $pageTitle = View::e($title);

    return <<<HTML
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{$pageTitle} | {$appTitle}</title>
  <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
  <header class="topbar">
    <a class="brand" href="/"><span class="brand-mark">FFT</span><span>{$appTitle}</span></a>
    <nav>
      <a href="/">Dashboard</a>
      <a href="/analyzer">Analyzer</a>
      <a href="/paper">Paper</a>
      <a href="/api/summary">API</a>
    </nav>
  </header>
  <main class="page-shell">{$body}</main>
</body>
</html>
HTML;
}

function renderDashboard(array $config, LabRepository $repository): string
{
    $summary = $repository->summary();
    $paper = $config['paper'];
    $stages = $repository->stages() ?: $config['pipeline_stages'];
    $features = $repository->features() ?: $config['feature_definitions'];
    $templates = $repository->templates() ?: $config['templates'];
    $experiments = $repository->experiments();
    $recent = $repository->recentAnalyses();
    $stageCards = renderStageCards($stages);
    $featureCards = renderFeatureCards($features);
    $templateCards = renderTemplateCards($templates);
    $experimentCards = renderExperiments($experiments);
    $recentCards = renderRecentAnalyses($recent);
    $dbStatus = $summary['connected'] ? 'MySQL connected' : 'MySQL not connected';
    $analysisCount = (string) ($summary['analysis_count'] ?? 0);
    $featureCount = (string) ($summary['feature_count'] ?: count($config['feature_definitions']));
    $templateCount = (string) ($summary['template_count'] ?: count($config['templates']));
    $paperTitle = View::e((string) $paper['title']);
    $doiUrl = View::e((string) $paper['pdf_url']);
    $tagline = View::e((string) $config['portal']['tagline']);

    return <<<HTML
<section class="hero panel">
  <div>
    <p class="eyebrow">Mammogram image-processing research portal</p>
    <h1>Statistical and Fourier-inspired mass-pattern analysis.</h1>
    <p>{$tagline}</p>
    <div class="hero-actions">
      <a class="button-link" href="/analyzer">Analyze matrix</a>
      <a class="secondary-link" href="{$doiUrl}" target="_blank" rel="noopener">Open paper DOI</a>
    </div>
  </div>
  <aside class="paper-card">
    <span>Research reference</span>
    <strong>{$paperTitle}</strong>
    <small>{$paper['journal']} {$paper['volume']}({$paper['issue']}), {$paper['pages']}</small>
  </aside>
</section>
<section class="notice">Research and education use only. This platform is not a clinical diagnosis system.</section>
<section class="metric-grid">
  <article><span>Pipeline stages</span><strong>{$paper['pipeline_stages']}</strong><small>Screening to template matching</small></article>
  <article><span>Features</span><strong>{$featureCount}</strong><small>Statistical and structural signals</small></article>
  <article><span>Templates</span><strong>{$templateCount}</strong><small>Benign, transition, and malignant review patterns</small></article>
  <article><span>Analyses</span><strong>{$analysisCount}</strong><small>{$dbStatus}</small></article>
</section>
<section class="section-head"><h2>Pipeline Stages</h2><a href="/paper">Paper alignment</a></section>
<section class="stage-grid">{$stageCards}</section>
<section class="section-head"><h2>Feature Model</h2><a href="/analyzer">Run analyzer</a></section>
<section class="feature-card-grid">{$featureCards}</section>
<section class="split-layout">
  <div>
    <section class="section-head"><h2>Template Catalog</h2><span>Reference patterns</span></section>
    <div class="template-grid">{$templateCards}</div>
    <section class="section-head"><h2>Research Experiments</h2><span>Roadmap</span></section>
    <div class="stack">{$experimentCards}</div>
  </div>
  <aside class="panel">
    <h2>Recent Analyses</h2>
    {$recentCards}
  </aside>
</section>
HTML;
}

function renderAnalyzer(array $config, LabRepository $repository): string
{
    $csrf = Csrf::field();
    $sample = View::e((string) $config['sample_matrices']['malignant']);
    $benign = View::e((string) $config['sample_matrices']['benign']);
    $warning = $repository->connected() ? '' : '<div class="notice warning">MySQL is not connected. Analysis works, but results are not persisted.</div>';

    return <<<HTML
{$warning}
<section class="panel form-panel">
  <p class="eyebrow">Matrix analyzer</p>
  <h1>Analyze a grayscale intensity matrix</h1>
  <p class="muted">Paste a small de-identified mammogram region represented as grayscale intensity values. Rows can be separated by line breaks, and values by spaces, commas, or semicolons.</p>
  <form method="post" action="/analyzer">
    {$csrf}
    <label>Sample label <input name="sample_label" maxlength="180" value="Research mammogram region"></label>
    <label>Intensity matrix <textarea name="matrix" rows="9" maxlength="20000" required>{$sample}</textarea></label>
    <button type="submit">Analyze matrix</button>
  </form>
</section>
<section class="section-head"><h2>Example Matrix</h2><span>Benign-style sample</span></section>
<section class="panel sample-panel"><pre><code>{$benign}</code></pre></section>
HTML;
}

function renderAnalysisResult(array $analysis, ?string $uuid): string
{
    $label = View::e((string) $analysis['assessment_label']);
    $sample = View::e((string) $analysis['sample_label']);
    $confidence = number_format((float) $analysis['confidence_score'], 2);
    $uuidText = $uuid ? '<p class="muted">Saved analysis ID: ' . View::e($uuid) . '</p>' : '<p class="muted">Database not connected. Result was not persisted.</p>';
    $features = '';
    foreach ($analysis['features'] as $key => $value) {
        $features .= '<article><span>' . View::e((string) $key) . '</span><strong>' . View::e((string) $value) . '</strong></article>';
    }

    $matches = '';
    foreach ($analysis['template_matches'] as $match) {
        $matches .= '<article class="panel template-card"><span>' . View::e((string) $match['category']) . '</span><h3>' . View::e((string) $match['label']) . '</h3><p>Correlation ' . View::e((string) $match['correlation']) . ' / Shape ' . View::e((string) $match['shape']) . '</p></article>';
    }

    return <<<HTML
<section class="panel result-panel">
  <p class="eyebrow">Analysis result</p>
  <h1>{$sample}: {$label}</h1>
  <p>Confidence score: <strong>{$confidence}%</strong>. This result is for research workflow demonstration only.</p>
  {$uuidText}
</section>
<section class="section-head"><h2>Extracted Features</h2><a href="/analyzer">Analyze another</a></section>
<section class="feature-grid">{$features}</section>
<section class="section-head"><h2>Template Matching</h2><span>Fourier-inspired correlation</span></section>
<section class="template-grid">{$matches}</section>
HTML;
}

function renderPaper(array $config): string
{
    $paper = $config['paper'];
    $authors = View::e(implode(', ', $paper['authors']));
    $title = View::e((string) $paper['title']);
    $doi = View::e((string) $paper['pdf_doi']);
    $doiUrl = View::e((string) $paper['pdf_url']);
    $recordUrl = View::e((string) $paper['publisher_record']);
    $keywords = View::e(implode(', ', $paper['keywords']));
    $stageCards = renderStageCards($config['pipeline_stages']);

    return <<<HTML
<section class="panel paper-detail">
  <p class="eyebrow">Paper alignment</p>
  <h1>{$title}</h1>
  <p><strong>Authors:</strong> {$authors}</p>
  <p><strong>Journal:</strong> {$paper['journal']}, {$paper['volume']}({$paper['issue']}), {$paper['pages']}</p>
  <p><strong>Publication date:</strong> {$paper['publication_date']}</p>
  <p><strong>PDF DOI:</strong> <a href="{$doiUrl}" target="_blank" rel="noopener">{$doi}</a></p>
  <p><strong>Publisher article record:</strong> <a href="{$recordUrl}" target="_blank" rel="noopener">Open record</a></p>
  <p><strong>Keywords:</strong> {$keywords}</p>
  <p>The portal follows the paper's image-processing path: initial screening, statistical characterization, edge detection, and Fourier-transform template matching for research analysis of mammogram mass patterns.</p>
</section>
<section class="metric-grid">
  <article><span>Stages</span><strong>{$paper['pipeline_stages']}</strong><small>Paper workflow</small></article>
  <article><span>Features</span><strong>{$paper['statistical_features']}</strong><small>Statistical and structural measures</small></article>
  <article><span>Templates</span><strong>{$paper['template_categories']}</strong><small>Shape categories</small></article>
  <article><span>Use boundary</span><strong>Research</strong><small>Not clinical diagnosis</small></article>
</section>
<section class="section-head"><h2>Workflow Stages</h2><span>Research translation</span></section>
<section class="stage-grid">{$stageCards}</section>
HTML;
}

function renderStageCards(array $stages): string
{
    $html = '';
    foreach ($stages as $stage) {
        $label = View::e((string) $stage['label']);
        $description = View::e((string) $stage['description']);
        $priority = View::e((string) ($stage['priority_order'] ?? $stage['priority']));
        $html .= "<article class=\"panel stage-card\"><span>Stage {$priority}</span><h3>{$label}</h3><p>{$description}</p></article>";
    }

    return $html;
}

function renderFeatureCards(array $features): string
{
    $html = '';
    foreach ($features as $feature) {
        $label = View::e((string) $feature['label']);
        $description = View::e((string) $feature['description']);
        $key = View::e((string) $feature['key']);
        $html .= "<article class=\"panel feature-card\"><span>{$key}</span><h3>{$label}</h3><p>{$description}</p></article>";
    }

    return $html;
}

function renderTemplateCards(array $templates): string
{
    $html = '';
    foreach ($templates as $template) {
        $label = View::e((string) $template['label']);
        $description = View::e((string) $template['description']);
        $category = View::e((string) $template['category']);
        $html .= "<article class=\"panel template-card\"><span>{$category}</span><h3>{$label}</h3><p>{$description}</p></article>";
    }

    return $html;
}

function renderExperiments(array $experiments): string
{
    if ($experiments === []) {
        return '<article class="initiative"><strong>Connect MySQL to view seeded experiments.</strong><span>Docker Compose loads the schema and seed data automatically.</span></article>';
    }

    $html = '';
    foreach ($experiments as $experiment) {
        $title = View::e((string) $experiment['title']);
        $objective = View::e((string) $experiment['objective']);
        $status = View::e((string) $experiment['status']);
        $html .= "<article class=\"initiative\"><div><strong>{$title}</strong><span>{$objective}</span></div><span class=\"badge\">{$status}</span></article>";
    }

    return $html;
}

function renderRecentAnalyses(array $analyses): string
{
    if ($analyses === []) {
        return '<p class="muted">No analyses are stored yet.</p>';
    }

    $html = '<div class="recent-list">';
    foreach ($analyses as $row) {
        $label = View::e((string) $row['assessment_label']);
        $sample = View::e((string) $row['sample_label']);
        $confidence = number_format((float) $row['confidence_score'], 2);
        $html .= "<div><strong>{$sample}</strong><span>{$label} / {$confidence}%</span></div>";
    }

    return $html . '</div>';
}
