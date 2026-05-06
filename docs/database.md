# Database Schema

The database uses MySQL 8.0 with `utf8mb4` collation.

## Tables

- `pipeline_stages`: paper-aligned processing stages.
- `feature_definitions`: feature keys, descriptions, and weights.
- `mass_templates`: reference template categories and matrices.
- `analyses`: submitted matrix hash, features, template correlations, label, and confidence.
- `experiments`: research improvement roadmap.
- `audit_events`: activity trail for saved analyses.

## Data Handling

Mammogram-derived data can be sensitive health information. The demo stores a hash and extracted features rather than patient context. Before any real clinical-data use, define de-identification, consent, access control, retention, encryption, and review policies.
