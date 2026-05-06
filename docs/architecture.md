# Architecture

Mammogram Fourier Analysis Lab uses a compact PHP service-and-repository architecture.

## Layers

- `public/index.php`: routing, rendering, CSRF validation, JSON endpoints, and analyzer submission handling.
- `src/Service/MatrixParser.php`: matrix input validation and parsing.
- `src/Service/FeatureExtractor.php`: statistical and edge-density feature extraction.
- `src/Service/TemplateMatcher.php`: binary mask generation and template correlation.
- `src/Service/AnalysisService.php`: end-to-end analysis workflow.
- `src/Repository/LabRepository.php`: database persistence through PDO prepared statements.
- `config/paper.php`: paper metadata, pipeline stages, feature definitions, templates, and samples.

## Main Routes

- `/`: dashboard with paper metrics, stages, features, templates, experiments, and recent analyses.
- `/analyzer`: grayscale matrix analyzer.
- `/paper`: paper citation, workflow alignment, and citation details.
- `/health`: liveness endpoint.
- `/api/summary`: JSON summary for reporting integrations.
- `/api/analyze`: POST endpoint for matrix analysis integrations.

## Analysis Flow

1. A de-identified matrix is submitted.
2. The parser validates rectangular numeric values.
3. Statistical features are calculated.
4. Edge density is estimated from horizontal and vertical gradients.
5. Binary mask is compared against reference templates.
6. A research label and confidence score are produced.
7. If MySQL is connected, features, template scores, and a matrix hash are stored.
