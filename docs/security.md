# Security Notes

This repository is a medical-imaging research portal and should be operated carefully if extended to real health data.

## Built-In Controls

- CSRF token validation on analyzer forms.
- Security headers for framing, MIME sniffing, referrer policy, permissions, and content security policy.
- PDO prepared statements for database operations.
- Environment-based configuration for database credentials.
- Matrix size and numeric validation.
- Matrix hashing for stored analysis records.

## Production Recommendations

- Add authentication and role-based authorization.
- Enforce HTTPS.
- Encrypt sensitive image data and derived features at rest.
- Use de-identified datasets whenever possible.
- Maintain audit logs for upload, analysis, review, and export actions.
- Require qualified clinical review for any medically meaningful interpretation.
- Add dataset provenance, annotation history, and model validation records before clinical research use.
