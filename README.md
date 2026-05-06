# Mammogram Fourier Analysis Lab

A PHP 8.x and MySQL 8.0 research portal based on the paper **"Fourier Transform Based Early Detection of Breast Cancer by Mammogram Image Processing"** by Fatmah ElZahra, Ameena Hateem, Mussab Mohammad, and Mohammed Tarique.

The project translates the paper's mammogram image-processing workflow into a practical research platform for grayscale matrix analysis, statistical characterization, edge-density estimation, Fourier-inspired template matching, experiment tracking, and reproducible documentation.

## Paper Reference

ElZahra, F., Hateem, A., Mohammad, M., & Tarique, M. (2015). **Fourier Transform Based Early Detection of Breast Cancer by Mammogram Image Processing**. *Journal of Biomedical Engineering and Medical Imaging*, 2(4), 17-32. https://doi.org/10.14738/jbemi.24.1308

Publisher article record: https://journals.scholarpublishing.org/index.php/BJHR/article/view/1308

The paper proposes a computer-aided mammogram analysis workflow covering initial screening, statistical characterization, image enhancement, edge detection, and Fourier-transform template matching. It highlights the role of histogram features, mean, standard deviation, skewness, kurtosis, energy, entropy, autocorrelation, covariance, Gaussian filtering, and template matching in distinguishing benign and malignant mass patterns.

## What This Repository Provides

- Research dashboard aligned with the paper's four-stage workflow.
- Matrix analyzer for pasted grayscale mammogram intensity samples.
- Statistical feature extraction for mean, standard deviation, skewness, kurtosis, energy, entropy, covariance, autocorrelation, contrast range, and edge density.
- Fourier-inspired template matching service for circular, oval, and irregular mass patterns.
- MySQL schema for feature definitions, analysis events, templates, experiments, and audit events.
- JSON API for research notebooks and integration experiments.
- Security-conscious PHP implementation with CSRF validation, security headers, PDO prepared statements, input validation, and audit-ready persistence.
- Docker-based local development setup.
- Lint and functional tests for citation metadata, matrix parsing, feature extraction, template matching, and analysis behavior.

## Research Alignment

The implementation follows the paper's core workflow:

1. Perform initial screening of mammogram image data.
2. Characterize suspicious regions statistically.
3. Apply enhancement and segmentation concepts.
4. Estimate edges and region-of-interest structure.
5. Compare segmented patterns with templates using Fourier-inspired correlation.

This repository is not a clinical diagnosis system and must not be used to make medical decisions. It is a research and education scaffold that can be extended with validated datasets, image-processing libraries, clinical review workflows, and regulatory controls.

## Quick Start

```bash
cp .env.example .env
docker compose up --build
```

Then open:

- Application: `http://localhost:8083`
- Analyzer: `http://localhost:8083/analyzer`
- Paper alignment: `http://localhost:8083/paper`
- Health endpoint: `http://localhost:8083/health`
- JSON summary: `http://localhost:8083/api/summary`

## Local Checks

```bash
php bin/lint.php
php bin/test.php
```

## Repository Structure

```text
public/              Web entry point and assets
src/                 PHP services, repository, security, and support classes
config/              Paper metadata, features, pipeline stages, and templates
database/            MySQL schema and seed data
docs/                Architecture, paper alignment, security, testing, and extension notes
bin/                 Lint and test scripts
```

## Production Notes

- Add authentication and role-based access before working with protected medical images.
- Treat mammogram data, derived features, and patient context as sensitive health information.
- Store secrets outside source control.
- Enforce HTTPS and centralized logging.
- Use de-identified research data unless a compliant clinical data-governance process is in place.
- Require qualified clinical review before any real diagnostic interpretation.

## License

MIT License. See [LICENSE](LICENSE).
