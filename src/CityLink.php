<?php

declare(strict_types=1);

namespace Drupal\coworkingview_city_links;

use Drupal\Component\Utility\Html;

/**
 * Builds links to city pages on CoworkingView.
 *
 * Everything happens locally: no network requests are made.
 */
final class CityLink {

  /**
   * The CoworkingView home page.
   */
  public const BASE_URL = 'https://coworkingview.com';

  /**
   * Language used when none or an unsupported one is given.
   */
  public const DEFAULT_LANGUAGE = 'en';

  /**
   * Link text when there is no city.
   */
  public const BRAND = 'CoworkingView';

  /**
   * Languages that have city pages.
   */
  public const LANGUAGES = ['en', 'es', 'de'];

  /**
   * Matches [coworkingview]City[/coworkingview] in HTML.
   *
   * An optional lang attribute may be quoted, also with the HTML-encoded
   * quotes that rich text editors save.
   */
  public const SHORTCODE = '~\[coworkingview(?:(?:\s|&nbsp;|&#160;|\xC2\xA0)+lang\s*=\s*(?:"|\'|&quot;|&#0*34;|&#0*39;|&apos;)?([A-Za-z-]*)(?:"|\'|&quot;|&#0*34;|&#0*39;|&apos;)?)?(?:\s|&nbsp;|&#160;|\xC2\xA0)*\](.*?)\[/coworkingview\]~isu';

  /**
   * Letters that Unicode decomposition does not reduce to plain ASCII.
   */
  private const SPECIAL = [
    'ß' => 'ss',
    'ẞ' => 'ss',
    'æ' => 'ae',
    'Æ' => 'ae',
    'œ' => 'oe',
    'Œ' => 'oe',
    'ø' => 'o',
    'Ø' => 'o',
    'đ' => 'd',
    'Đ' => 'd',
    'ð' => 'd',
    'Ð' => 'd',
    'ł' => 'l',
    'Ł' => 'l',
    'þ' => 'th',
    'Þ' => 'th',
    'ı' => 'i',
  ];

  /**
   * Accent table, used when the intl extension is not available.
   */
  private const ACCENTS = [
    'à' => 'a',
    'á' => 'a',
    'â' => 'a',
    'ã' => 'a',
    'ä' => 'a',
    'å' => 'a',
    'ā' => 'a',
    'ą' => 'a',
    'ă' => 'a',
    'ç' => 'c',
    'ć' => 'c',
    'č' => 'c',
    'ĉ' => 'c',
    'ď' => 'd',
    'è' => 'e',
    'é' => 'e',
    'ê' => 'e',
    'ë' => 'e',
    'ē' => 'e',
    'ę' => 'e',
    'ě' => 'e',
    'ė' => 'e',
    'ğ' => 'g',
    'ì' => 'i',
    'í' => 'i',
    'î' => 'i',
    'ï' => 'i',
    'ī' => 'i',
    'į' => 'i',
    'İ' => 'i',
    'ľ' => 'l',
    'ĺ' => 'l',
    'ñ' => 'n',
    'ń' => 'n',
    'ň' => 'n',
    'ò' => 'o',
    'ó' => 'o',
    'ô' => 'o',
    'õ' => 'o',
    'ö' => 'o',
    'ō' => 'o',
    'ő' => 'o',
    'ŕ' => 'r',
    'ř' => 'r',
    'ś' => 's',
    'š' => 's',
    'ş' => 's',
    'ș' => 's',
    'ť' => 't',
    'ţ' => 't',
    'ț' => 't',
    'ù' => 'u',
    'ú' => 'u',
    'û' => 'u',
    'ü' => 'u',
    'ū' => 'u',
    'ů' => 'u',
    'ű' => 'u',
    'ų' => 'u',
    'ý' => 'y',
    'ÿ' => 'y',
    'ź' => 'z',
    'ż' => 'z',
    'ž' => 'z',
  ];

  /**
   * Turns a city name into a URL slug.
   *
   * For example "Málaga" becomes "malaga" and "New York" becomes "new-york".
   *
   * @param string|null $city
   *   The city name.
   * @param bool $useIntl
   *   Whether to use the intl Normalizer when it is available.
   *
   * @return string
   *   The slug, or an empty string when the city has no letters or digits.
   */
  public static function slug(?string $city, bool $useIntl = TRUE): string {
    $slug = strtr(trim((string) $city), self::SPECIAL);

    if ($useIntl && class_exists(\Normalizer::class)) {
      $decomposed = \Normalizer::normalize($slug, \Normalizer::FORM_D);
      if (is_string($decomposed)) {
        $stripped = preg_replace('/\p{Mn}+/u', '', $decomposed);
        if (is_string($stripped)) {
          $slug = $stripped;
        }
      }
    }

    $slug = mb_strtolower($slug, 'UTF-8');
    $slug = strtr($slug, self::ACCENTS);
    $slug = (string) preg_replace('/[^a-z0-9]+/', '-', $slug);

    return trim($slug, '-');
  }

  /**
   * Returns a supported language code.
   *
   * @param string|null $language
   *   A language code such as "es".
   *
   * @return string
   *   "en", "es" or "de". Anything else gives "en".
   */
  public static function language(?string $language): string {
    $language = strtolower(trim((string) $language));
    return in_array($language, self::LANGUAGES, TRUE) ? $language : self::DEFAULT_LANGUAGE;
  }

  /**
   * Returns the URL of the city page.
   *
   * @param string|null $city
   *   The city name.
   * @param string|null $language
   *   The page language.
   *
   * @return string
   *   The city page, or the home page when the city is empty.
   */
  public static function url(?string $city, ?string $language = self::DEFAULT_LANGUAGE): string {
    $slug = self::slug($city);
    if ($slug === '') {
      return self::BASE_URL;
    }
    return self::BASE_URL . '/' . self::language($language) . '/coworking/' . $slug;
  }

  /**
   * Returns the HTML link to the city page.
   *
   * @param string|null $city
   *   The city name, as plain text.
   * @param string|null $language
   *   The page language.
   * @param string|null $text
   *   The link text, as plain text. Defaults to the city, or "CoworkingView"
   *   when the city is empty.
   *
   * @return string
   *   The escaped HTML link.
   */
  public static function html(?string $city, ?string $language = self::DEFAULT_LANGUAGE, ?string $text = ''): string {
    $city = trim((string) $city);
    $text = trim((string) $text);
    if ($text === '') {
      $text = self::slug($city) === '' ? self::BRAND : $city;
    }

    return '<a href="' . Html::escape(self::url($city, $language)) . '" target="_blank" rel="noopener">'
      . Html::escape($text) . '</a>';
  }

  /**
   * Replaces the shortcodes in HTML.
   *
   * @param string $html
   *   The HTML to filter.
   * @param string|null $defaultLanguage
   *   The language of shortcodes without a lang attribute.
   *
   * @return string
   *   The HTML with links in place of the shortcodes.
   */
  public static function filter(string $html, ?string $defaultLanguage = self::DEFAULT_LANGUAGE): string {
    if (stripos($html, '[coworkingview') === FALSE) {
      return $html;
    }

    $result = preg_replace_callback(
      self::SHORTCODE,
      static function (array $match) use ($defaultLanguage): string {
        $language = $match[1] !== '' ? $match[1] : $defaultLanguage;
        return self::html(self::plainText($match[2]), $language);
      },
      $html
    );

    return is_string($result) ? $result : $html;
  }

  /**
   * Returns the text between the tags as a reader sees it.
   *
   * @param string $html
   *   The HTML between the tags.
   *
   * @return string
   *   Plain text, without tags or entities.
   */
  private static function plainText(string $html): string {
    $text = Html::decodeEntities(strip_tags($html));
    return trim(str_replace("\xC2\xA0", ' ', $text));
  }

}
