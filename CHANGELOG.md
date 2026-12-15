# Changelog

All notable changes of this bundle. The versions follow [Semantic Versioning](https://semver.org/).

## [1.4.2] - 2026-12-15

### Fixed

- The logo fits into the page header: `logo_width` is its largest width, its height is at most 10 mm, the aspect ratio stays. A tall logo ran through the rule below the header before.
- `profiles.<name>.enabled: false` switches the bundled profiles for pages and articles off as well; before, only the event profile and profiles of their own honoured it.

### Changed

- `composer.json`: homepage and support links; this changelog.

## [1.4.1] - 2026-10-06

### Fixed

- GLightbox links around images are unwrapped as well (`data-lightbox`, `data-glightbox`, class `glightbox`).

## [1.4.0] - 2026-10-05

### Added

- Responsive images (`srcset`, `picture`) and AVIF in the PDF.

## [1.3.1] - 2026-10-01

### Documentation

- Articles: the excerpt switch is recommended; version 2.0 of the article configuration bundle has no PDF fields.

## [1.3.0] - 2026-10-01

### Added

- PDF switches in the excerpt tab of articles and events, too.

## [1.2.1] - 2026-10-01

### Fixed

- The PDF section comes last in the excerpt tab of pages.

## [1.2.0] - 2026-10-01

### Added

- PDF switches for pages in the excerpt tab, Twig function `sulu_pdf_available()`.

## [1.1.0] - 2026-10-01

### Added

- Profiles for events and pages, header lines from a profile's own data, badges and workflows.

## [1.0.0] - 2026-09-30

- First version: PDF download for Sulu content.
