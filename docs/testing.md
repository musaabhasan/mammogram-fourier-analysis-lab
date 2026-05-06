# Testing Guide

Run:

```bash
php bin/lint.php
php bin/test.php
```

The tests validate:

- Paper citation metadata.
- Matrix parsing and validation.
- Statistical feature extraction.
- Template matching and classification behavior.
- Analyzer result structure.

## Manual Smoke Test

1. Start the app with Docker Compose or the PHP built-in server.
2. Open `/health`.
3. Open `/`.
4. Open `/analyzer`.
5. Submit the seeded benign-style matrix.
6. Submit the seeded malignant-style matrix.
7. Open `/paper`.
8. Open `/api/summary`.

## Database Validation

Load the migration and seed files into MySQL and confirm:

- 4 pipeline stages.
- 10 feature definitions.
- 3 mass templates.
- 3 experiments.
