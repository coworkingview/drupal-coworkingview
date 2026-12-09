# CoworkingView City Links

A free Drupal module that turns city names into links to their coworking space
and office pages on [CoworkingView](https://coworkingview.com), a directory of
coworking spaces and offices in Europe and around the world.

It adds:

- the **CoworkingView city links** text format filter, for shortcodes such as
  `[coworkingview]Málaga[/coworkingview]`, and
- the **`coworkingview_city`** Twig filter, for themes and templates.

## Requirements

- Drupal 10.3 or later, or Drupal 11
- PHP 8.1 or later (the same minimum as Drupal 10.3)
- The core Filter module
- The PHP `intl` extension is optional. Without it, accents are removed with a
  built-in table.

No other modules or libraries are needed.

## Installation

Install with Composer:

```bash
composer require drupal/coworkingview_city_links
drush en coworkingview_city_links
```

You can also enable the module in **Extend** (`/admin/modules`). For other ways
to install it, see
[Installing modules](https://www.drupal.org/docs/extending-drupal/installing-drupal-modules).

## Configuration

1. Go to **Configuration > Content authoring > Text formats and editors**
   (`/admin/config/content/formats`).
2. Edit a text format, for example *Basic HTML*, or add a new one.
3. Under **Enabled filters**, check **CoworkingView city links**.
4. Under **Filter settings**, choose the **Default language**: English, Spanish
   or German.
5. Save the text format.

The filter works with CKEditor 5 and with the *Limit allowed HTML tags* filter.

## Usage

### Shortcodes in text

Write the shortcode in any field that uses the text format:

```
Coworking in [coworkingview]Málaga[/coworkingview].
Coworking in [coworkingview lang=es]A Coruña[/coworkingview].
```

With English as the default language, it is displayed as:

```html
Coworking in <a href="https://coworkingview.com/en/coworking/malaga"
  target="_blank" rel="noopener">Málaga</a>.
Coworking in <a href="https://coworkingview.com/es/coworking/a-coruna"
  target="_blank" rel="noopener">A Coruña</a>.
```

- `lang` accepts `en`, `es` or `de`, with or without quotes. Any other value
  uses `en`.
- Without `lang`, the link uses the default language of the text format.
- The link text is the city as written.

The shortcodes are replaced only when the text is displayed. The content saved
in the database stays as you wrote it, so you can keep editing the shortcodes.

### Twig

```twig
{{ 'Málaga'|coworkingview_city }}
{{ 'A Coruña'|coworkingview_city('es') }}
{{ 'Berlin'|coworkingview_city('de', 'Coworking in Berlin') }}
```

The first argument is the language and the second is an optional link text. Both
the city and the text are escaped.

### How the city becomes a URL

The URL is `https://coworkingview.com/{lang}/coworking/{slug}`. The slug is the
city in lowercase, without accents, with every run of spaces or punctuation
turned into a single hyphen.

| City | URL |
| --- | --- |
| `Berlin` | `https://coworkingview.com/en/coworking/berlin` |
| `New York` | `https://coworkingview.com/en/coworking/new-york` |
| `Düsseldorf` | `https://coworkingview.com/en/coworking/dusseldorf` |
| `Málaga` | `https://coworkingview.com/en/coworking/malaga` |
| `A Coruña` (`es`) | `https://coworkingview.com/es/coworking/a-coruna` |
| *(empty)* | `https://coworkingview.com` (link text: *CoworkingView*) |

Tip: use the English city name (for example *Munich* rather than *München*),
since that is the form CoworkingView uses in its URLs.

## Uninstalling

Drupal does not uninstall a module whose filter is still enabled in a text
format. Uncheck **CoworkingView city links** in each text format first, then
uninstall the module. The shortcodes are then shown as plain text.

## Privacy

The module only builds HTML links. It makes no network requests, collects no
data and needs no API key. Links open in a new tab with `rel="noopener"`, and
all text and attributes are escaped with `Html::escape()`.

## Compatibility

Tested with:

- Drupal 11.4 on PHP 8.3: installing, adding a text format with the filter,
  enabling it in *Basic HTML* with CKEditor 5, rendering content and
  uninstalling.
- Drupal 10.3 on PHP 8.3: installing, enabling the filter in *Basic HTML* with
  CKEditor 5 and rendering content.
- Unit and Kernel tests on both versions.

## Development

```bash
vendor/bin/phpcs --standard=Drupal,DrupalPractice \
  --extensions=php,module,inc,install,test,profile,theme,info,txt,md,yml \
  web/modules/contrib/coworkingview_city_links
vendor/bin/phpstan analyse -c web/modules/contrib/coworkingview_city_links/phpstan.neon
vendor/bin/phpunit -c web/core web/modules/contrib/coworkingview_city_links/tests
```

## License

GPL-2.0-or-later, as required for projects hosted on Drupal.org. See
[LICENSE.txt](LICENSE.txt).

## Maintainers

- [CoworkingView](https://coworkingview.com)
