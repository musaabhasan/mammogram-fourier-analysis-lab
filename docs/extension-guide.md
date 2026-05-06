# Extension Guide

## Add Image Loaders

Add a controlled image ingestion service for de-identified PNG, PGM, or DICOM-derived matrices. Keep patient identifiers outside this repository unless a compliant governance model is in place.

## Add More Features

Add feature definitions in `config/paper.php`, seed them in `database/seeders/001_seed_research_data.sql`, and extend `FeatureExtractor`.

## Improve Template Matching

Replace the compact correlation demonstration with a full FFT-based convolution pipeline when a numerical extension or dedicated image-processing service is available.

## Add Review Workflows

Recommended fields include reviewer, annotation, region-of-interest coordinates, image provenance, dataset name, ground-truth label, review status, and interpretation notes.

## Add Validation

Before clinical research use, add benchmark datasets, sensitivity, specificity, ROC/AUC reporting, inter-rater review, and strict data-governance controls.
