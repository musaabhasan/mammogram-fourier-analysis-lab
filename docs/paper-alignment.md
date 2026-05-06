# Paper Alignment

This repository is aligned with the research paper:

ElZahra, F., Hateem, A., Mohammad, M., & Tarique, M. (2015). **Fourier Transform Based Early Detection of Breast Cancer by Mammogram Image Processing**. *Journal of Biomedical Engineering and Medical Imaging*, 2(4), 17-32. https://doi.org/10.14738/jbemi.24.1308

Publisher article record: https://journals.scholarpublishing.org/index.php/BJHR/article/view/1308

## Research Contribution Reflected in the Portal

The paper proposes a computer-aided mammogram image-processing workflow that includes:

- Initial screening of mammogram images.
- Statistical characterization of benign and malignant mass patterns.
- Image enhancement using logarithmic transformation and Gaussian filtering concepts.
- Edge detection through horizontal and vertical boundary components.
- Region-of-interest separation.
- Fourier-transform template matching for mass-stage review.

## Portal Translation

This repository translates those ideas into a PHP/MySQL research lab:

- `MatrixParser` accepts de-identified grayscale intensity matrices.
- `FeatureExtractor` calculates statistical and structural image features.
- `TemplateMatcher` compares mass patterns against circular, oval, and irregular templates.
- `AnalysisService` combines features, correlations, and labels into an explainable result.
- `mass_templates` stores reference template metadata.
- `analyses` stores feature and template evidence for reviewed samples.

## Scope Note

The portal is a research and education scaffold. It does not process full clinical DICOM images, does not include validated clinical datasets, and must not be used for diagnosis. It is designed so validated image loaders, clinical review workflows, and regulatory controls can be integrated later.
