<?php

declare(strict_types=1);

return [
    'portal' => [
        'slug' => 'mammogram-fourier-analysis-lab',
        'title' => 'Mammogram Fourier Analysis Lab',
        'tagline' => 'A research portal for mammogram statistical characterization, edge estimation, and Fourier-inspired template matching.',
    ],
    'paper' => [
        'title' => 'Fourier Transform Based Early Detection of Breast Cancer by Mammogram Image Processing',
        'authors' => ['Fatmah ElZahra', 'Ameena Hateem', 'Mussab Mohammad', 'Mohammed Tarique'],
        'journal' => 'Journal of Biomedical Engineering and Medical Imaging',
        'volume' => '2',
        'issue' => '4',
        'pages' => '17-32',
        'publication_date' => '2015-07-14',
        'pdf_doi' => '10.14738/jbemi.24.1308',
        'pdf_url' => 'https://doi.org/10.14738/jbemi.24.1308',
        'publisher_record' => 'https://journals.scholarpublishing.org/index.php/BJHR/article/view/1308',
        'publisher_record_doi' => '10.14738/bjhmr.24.1308',
        'keywords' => ['Breast cancer', 'Calcification', 'Image enhancement', 'Image segmentation', 'Edge detection', 'Fourier Transform'],
        'pipeline_stages' => 4,
        'statistical_features' => 10,
        'template_categories' => 3,
    ],
    'pipeline_stages' => [
        ['key' => 'initial_screening', 'label' => 'Initial Screening', 'description' => 'Inspect mammogram intensity patterns for abnormal masses.', 'priority' => 1],
        ['key' => 'statistical_characterization', 'label' => 'Statistical Characterization', 'description' => 'Measure histogram and probability-based image features.', 'priority' => 2],
        ['key' => 'edge_detection', 'label' => 'Edge Detection', 'description' => 'Estimate horizontal and vertical boundaries around the region of interest.', 'priority' => 3],
        ['key' => 'fourier_template_matching', 'label' => 'Fourier Template Matching', 'description' => 'Compare segmented mass shape with reference templates using correlation concepts.', 'priority' => 4],
    ],
    'feature_definitions' => [
        ['key' => 'mean_intensity', 'label' => 'Mean Intensity', 'description' => 'Average pixel intensity in the region.', 'weight' => 0.65],
        ['key' => 'standard_deviation', 'label' => 'Standard Deviation', 'description' => 'Intensity dispersion across the region.', 'weight' => 0.85],
        ['key' => 'skewness', 'label' => 'Skewness', 'description' => 'Asymmetry of intensity distribution.', 'weight' => 0.75],
        ['key' => 'kurtosis', 'label' => 'Kurtosis', 'description' => 'Peakedness of intensity distribution, highlighted in the paper as discriminating.', 'weight' => 1.25],
        ['key' => 'energy', 'label' => 'Energy', 'description' => 'Sum of squared histogram probabilities.', 'weight' => 1.05],
        ['key' => 'entropy', 'label' => 'Entropy', 'description' => 'Uncertainty of intensity distribution.', 'weight' => 1.15],
        ['key' => 'autocorrelation', 'label' => 'Autocorrelation', 'description' => 'Neighbor intensity self-similarity estimate.', 'weight' => 1.10],
        ['key' => 'covariance', 'label' => 'Covariance', 'description' => 'Neighbor-pair intensity relationship estimate.', 'weight' => 1.00],
        ['key' => 'edge_density', 'label' => 'Edge Density', 'description' => 'Horizontal and vertical boundary activity estimate.', 'weight' => 1.20],
        ['key' => 'template_correlation', 'label' => 'Template Correlation', 'description' => 'Best correlation score against reference mass templates.', 'weight' => 1.30],
    ],
    'templates' => [
        ['key' => 'circular_benign', 'label' => 'Circular Benign Pattern', 'category' => 'benign', 'shape' => 'circular', 'description' => 'Regular rounded pattern associated with benign masses in the paper discussion.'],
        ['key' => 'oval_transition', 'label' => 'Oval Transition Pattern', 'category' => 'early_stage_review', 'shape' => 'oval', 'description' => 'Intermediate pattern used for early-stage review and template matching demonstration.'],
        ['key' => 'irregular_malignant', 'label' => 'Irregular Malignant Pattern', 'category' => 'malignant_review', 'shape' => 'irregular', 'description' => 'Irregular pattern associated with malignant mass behavior in the paper discussion.'],
    ],
    'sample_matrices' => [
        'benign' => "12 13 14 15 14 13 12\n13 18 24 25 24 18 13\n14 24 42 48 42 24 14\n15 25 48 56 48 25 15\n14 24 42 48 42 24 14\n13 18 24 25 24 18 13\n12 13 14 15 14 13 12",
        'malignant' => "8 9 12 16 18 15 11\n9 20 35 44 31 22 12\n11 28 63 54 72 26 15\n13 48 51 90 61 43 18\n10 24 70 58 81 35 16\n8 16 31 41 29 21 12\n7 9 13 16 14 11 8",
    ],
];
