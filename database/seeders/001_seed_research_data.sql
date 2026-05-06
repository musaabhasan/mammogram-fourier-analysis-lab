INSERT INTO pipeline_stages (stage_key, label, description, priority_order) VALUES
('initial_screening', 'Initial Screening', 'Inspect mammogram intensity patterns for abnormal masses.', 1),
('statistical_characterization', 'Statistical Characterization', 'Measure histogram and probability-based image features.', 2),
('edge_detection', 'Edge Detection', 'Estimate horizontal and vertical boundaries around the region of interest.', 3),
('fourier_template_matching', 'Fourier Template Matching', 'Compare segmented mass shape with reference templates using correlation concepts.', 4)
ON DUPLICATE KEY UPDATE label = VALUES(label), description = VALUES(description), priority_order = VALUES(priority_order);

INSERT INTO feature_definitions (feature_key, label, description, weight) VALUES
('mean_intensity', 'Mean Intensity', 'Average pixel intensity in the region.', 0.650),
('standard_deviation', 'Standard Deviation', 'Intensity dispersion across the region.', 0.850),
('skewness', 'Skewness', 'Asymmetry of intensity distribution.', 0.750),
('kurtosis', 'Kurtosis', 'Peakedness of intensity distribution, highlighted in the paper as discriminating.', 1.250),
('energy', 'Energy', 'Sum of squared histogram probabilities.', 1.050),
('entropy', 'Entropy', 'Uncertainty of intensity distribution.', 1.150),
('autocorrelation', 'Autocorrelation', 'Neighbor intensity self-similarity estimate.', 1.100),
('covariance', 'Covariance', 'Neighbor-pair intensity relationship estimate.', 1.000),
('edge_density', 'Edge Density', 'Horizontal and vertical boundary activity estimate.', 1.200),
('template_correlation', 'Template Correlation', 'Best correlation score against reference mass templates.', 1.300)
ON DUPLICATE KEY UPDATE label = VALUES(label), description = VALUES(description), weight = VALUES(weight);

INSERT INTO mass_templates (template_key, label, category, shape, description, matrix_json) VALUES
('circular_benign', 'Circular Benign Pattern', 'benign', 'circular', 'Regular rounded pattern associated with benign masses in the paper discussion.', JSON_ARRAY(JSON_ARRAY(0,0,1,1,1,0,0),JSON_ARRAY(0,1,1,1,1,1,0),JSON_ARRAY(1,1,1,1,1,1,1),JSON_ARRAY(1,1,1,1,1,1,1),JSON_ARRAY(1,1,1,1,1,1,1),JSON_ARRAY(0,1,1,1,1,1,0),JSON_ARRAY(0,0,1,1,1,0,0))),
('oval_transition', 'Oval Transition Pattern', 'early_stage_review', 'oval', 'Intermediate pattern used for early-stage review and template matching demonstration.', JSON_ARRAY(JSON_ARRAY(0,0,0,1,0,0,0),JSON_ARRAY(0,0,1,1,1,0,0),JSON_ARRAY(0,1,1,1,1,1,0),JSON_ARRAY(1,1,1,1,1,1,1),JSON_ARRAY(0,1,1,1,1,1,0),JSON_ARRAY(0,0,1,1,1,0,0),JSON_ARRAY(0,0,0,1,0,0,0))),
('irregular_malignant', 'Irregular Malignant Pattern', 'malignant_review', 'irregular', 'Irregular pattern associated with malignant mass behavior in the paper discussion.', JSON_ARRAY(JSON_ARRAY(0,1,0,1,1,0,0),JSON_ARRAY(1,1,1,1,0,1,0),JSON_ARRAY(0,1,1,1,1,1,0),JSON_ARRAY(1,1,0,1,1,1,1),JSON_ARRAY(0,1,1,1,0,1,1),JSON_ARRAY(0,0,1,1,1,0,1),JSON_ARRAY(0,0,0,1,0,1,0)))
ON DUPLICATE KEY UPDATE label = VALUES(label), category = VALUES(category), shape = VALUES(shape), description = VALUES(description), matrix_json = VALUES(matrix_json);

INSERT INTO experiments (title, objective, feature_count, template_count, status) VALUES
('Fourier mammogram analysis baseline', 'Represent the paper workflow: statistical characterization, enhancement concepts, edge estimation, and Fourier-inspired template matching.', 10, 3, 'completed'),
('Validated mammogram dataset integration', 'Connect de-identified benchmark mammogram datasets and store reviewed feature vectors.', 10, 3, 'planned'),
('Clinical review workflow extension', 'Add expert review, annotation provenance, and audit-ready interpretation controls.', 10, 3, 'planned')
ON DUPLICATE KEY UPDATE objective = VALUES(objective), feature_count = VALUES(feature_count), template_count = VALUES(template_count), status = VALUES(status);
