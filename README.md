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

<!-- portfolio:start -->
## Portfolio and Professional Profile

This repository is part of the professional portfolio of [Musaab Hasan](https://musaab.info), focused on cybersecurity, digital forensics, AI governance, EdTech, secure platforms, and research-driven digital transformation.

### Digital Forensics and Security Research Labs

- [Android Digital Forensics Lab](https://github.com/musaabhasan/android-forensics-lab) - Advanced Android forensics workbench for acquisition planning, anti-forensics evaluation, memory triage, evidence integrity, and case reconstruction.
- [Humanoid Robot Forensics Lab](https://github.com/musaabhasan/humanoid-robot-forensics-lab) - PHP/MySQL forensic casework platform for humanoid robot, companion app, and IoT evidence triage.
- [Smart Metering Security Lab](https://github.com/musaabhasan/smart-metering-security-lab) - Research portal based on smart metering security analysis for cyber-physical and smart-grid environments.
- [Drive-by Download ML Lab](https://github.com/musaabhasan/driveby-download-ml-lab) - Machine learning research portal for detecting drive-by download attacks and web-based malware delivery.
- [SQL Injection ML Detection Lab](https://github.com/musaabhasan/sqli-ml-detection-lab) - Research portal for SQL injection detection using machine learning and security telemetry.
- [IoT Board SSH Hardening Lab](https://github.com/musaabhasan/iot-board-ssh-hardening-lab) - SSH exposure assessment and hardening portal for IoT development boards and embedded Linux systems.
- [ZigBee WHAS Design Lab](https://github.com/musaabhasan/zigbee-whas-design-lab) - Research portal for designing and evaluating ZigBee wireless home automation systems.
- [Mammogram Fourier Analysis Lab](https://github.com/musaabhasan/mammogram-fourier-analysis-lab) - Medical image-processing research portal based on Fourier transform analysis for mammography.

### Security Culture and Transformation Platforms

- [Human Factors Risk Profiler](https://github.com/musaabhasan/human-factors-risk-profiler) - Human-centered security risk profiling portal for targeted interventions and behavior-aware controls.
- [Security Champion Network Portal](https://github.com/musaabhasan/security-champion-network-portal) - Platform for managing security champion networks, missions, recognition, and measurable impact.
- [Crisis Simulation Command Portal](https://github.com/musaabhasan/crisis-simulation-command-portal) - Cyber crisis simulation planning, scoring, and improvement platform for resilience exercises.
- [Behavioral Security Metrics Portal](https://github.com/musaabhasan/behavioral-security-metrics-portal) - Evidence-based security awareness metrics portal focused on behavior, culture, and intervention outcomes.
- [Security Culture Heatmap Portal](https://github.com/musaabhasan/security-culture-heatmap-portal) - Security culture maturity heatmap for norms, leadership signals, and organizational readiness.
- [Emerging Technology Security Culture Portal](https://github.com/musaabhasan/emerging-technology-security-culture-portal) - Adoption-readiness portal for emerging technology, governance, and security culture alignment.
- [AI Use Case Evaluation Portal](https://github.com/musaabhasan/ai-use-case-evaluation-portal) - Evaluation platform for AI use cases across value, feasibility, data readiness, privacy, ethics, and governance.
- [Transformation Roadmap Portal](https://github.com/musaabhasan/transformation-roadmap-portal) - Roadmap platform for moving security culture programs from compliance orientation to resilience and measurable change.

### Governance, Education, and Secure Enablement

- [Professional Development Registration System Framework](https://github.com/musaabhasan/pdrs-framework) - Secure registration and Moodle enrollment automation framework for professional development programs.
- [Multilingual Certificate Issuer](https://github.com/musaabhasan/multilingual-certificate-issuer) - Arabic/English certificate design, PDF generation, and throttled SMTP distribution platform.
- [AI Security Governance Toolkit](https://github.com/musaabhasan/ai-security-governance-toolkit) - Practical AI security governance controls, templates, evidence registers, playbooks, and policy-as-code examples.

Professional profile and research portfolio: [https://musaab.info](https://musaab.info)
<!-- portfolio:end -->
