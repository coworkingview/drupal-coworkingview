# Changelog

All notable changes to this module are documented here. The format follows [Keep
a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses
[Semantic Versioning](https://semver.org/).

## [1.0.0] - 2026-12-09

### Added

- **CoworkingView city links** text format filter:
  `[coworkingview]City[/coworkingview]` and `[coworkingview
  lang=es]City[/coworkingview]` become links to the city page on CoworkingView.
  Only the rendered text changes; the saved content keeps the shortcodes.
- Filter setting for the default language (English, Spanish or German) and
  filter tips that explain the syntax.
- `coworkingview_city` Twig filter: `{{ 'Málaga'|coworkingview_city('es') }}`.
- URL slugs without accents, with spaces and punctuation turned into hyphens.
  Text and attributes are escaped with `Html::escape()`.
- Unit and Kernel tests.

[1.0.0]: https://github.com/coworkingview/drupal-coworkingview/releases/tag/v1.0.0
