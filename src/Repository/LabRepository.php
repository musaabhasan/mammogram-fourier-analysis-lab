<?php

declare(strict_types=1);

namespace MammogramLab\Repository;

use MammogramLab\Support\Json;
use MammogramLab\Support\Uuid;
use PDO;
use Throwable;

final class LabRepository
{
    public function __construct(private readonly ?PDO $pdo)
    {
    }

    public function connected(): bool
    {
        return $this->pdo instanceof PDO;
    }

    public function summary(): array
    {
        if (!$this->connected()) {
            return [
                'connected' => false,
                'analysis_count' => 0,
                'stage_count' => 0,
                'feature_count' => 0,
                'template_count' => 0,
                'experiment_count' => 0,
            ];
        }

        return [
            'connected' => true,
            'analysis_count' => $this->count('analyses'),
            'stage_count' => $this->count('pipeline_stages'),
            'feature_count' => $this->count('feature_definitions'),
            'template_count' => $this->count('mass_templates'),
            'experiment_count' => $this->count('experiments'),
        ];
    }

    public function stages(): array
    {
        if (!$this->connected()) {
            return [];
        }

        return $this->pdo->query('SELECT stage_key, label, description, priority_order FROM pipeline_stages ORDER BY priority_order')->fetchAll();
    }

    public function features(): array
    {
        if (!$this->connected()) {
            return [];
        }

        return $this->pdo->query('SELECT feature_key AS `key`, label, description, weight FROM feature_definitions ORDER BY id')->fetchAll();
    }

    public function templates(): array
    {
        if (!$this->connected()) {
            return [];
        }

        return $this->pdo->query('SELECT template_key AS `key`, label, category, shape, description FROM mass_templates ORDER BY id')->fetchAll();
    }

    public function experiments(): array
    {
        if (!$this->connected()) {
            return [];
        }

        return $this->pdo->query('SELECT title, objective, feature_count, template_count, status FROM experiments ORDER BY id')->fetchAll();
    }

    public function recentAnalyses(): array
    {
        if (!$this->connected()) {
            return [];
        }

        return $this->pdo->query('SELECT uuid, sample_label, rows_count, cols_count, assessment_label, confidence_score, created_at FROM analyses ORDER BY created_at DESC LIMIT 6')->fetchAll();
    }

    public function saveAnalysis(string $matrixText, array $analysis): ?string
    {
        if (!$this->connected()) {
            return null;
        }

        $uuid = Uuid::v4();

        try {
            $statement = $this->pdo->prepare(
                'INSERT INTO analyses (uuid, sample_label, matrix_hash, rows_count, cols_count, feature_json, template_json, assessment_label, confidence_score)
                 VALUES (:uuid, :sample_label, :matrix_hash, :rows_count, :cols_count, :feature_json, :template_json, :assessment_label, :confidence_score)'
            );
            $statement->execute([
                'uuid' => $uuid,
                'sample_label' => $analysis['sample_label'],
                'matrix_hash' => hash('sha256', $matrixText),
                'rows_count' => (int) $analysis['rows'],
                'cols_count' => (int) $analysis['cols'],
                'feature_json' => Json::encode($analysis['features']),
                'template_json' => Json::encode($analysis['template_matches']),
                'assessment_label' => $analysis['assessment_label'],
                'confidence_score' => (float) $analysis['confidence_score'],
            ]);

            $this->audit('analysis.saved', ['uuid' => $uuid, 'label' => $analysis['assessment_label']]);
            return $uuid;
        } catch (Throwable) {
            return null;
        }
    }

    private function audit(string $action, array $payload): void
    {
        if (!$this->connected()) {
            return;
        }

        $statement = $this->pdo->prepare('INSERT INTO audit_events (action, actor, payload_json) VALUES (:action, :actor, :payload)');
        $statement->execute([
            'action' => $action,
            'actor' => 'system',
            'payload' => Json::encode($payload),
        ]);
    }

    private function count(string $table): int
    {
        $allowed = ['analyses', 'pipeline_stages', 'feature_definitions', 'mass_templates', 'experiments'];
        if (!in_array($table, $allowed, true)) {
            return 0;
        }

        return (int) $this->pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
    }
}
