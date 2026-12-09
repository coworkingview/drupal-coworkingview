<?php

declare(strict_types=1);

namespace Drupal\coworkingview_city_links\Twig;

use Drupal\Component\Render\MarkupInterface;
use Drupal\Core\Render\Markup;
use Drupal\coworkingview_city_links\CityLink;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Provides the coworkingview_city Twig filter.
 *
 * @code
 * {{ 'Málaga'|coworkingview_city }}
 * {{ 'A Coruña'|coworkingview_city('es') }}
 * {{ 'Berlin'|coworkingview_city('de', 'Coworking in Berlin') }}
 * @endcode
 */
final class CityLinkTwigExtension extends AbstractExtension {

  /**
   * {@inheritdoc}
   */
  public function getFilters(): array {
    return [
      new TwigFilter('coworkingview_city', [$this, 'cityLink']),
    ];
  }

  /**
   * Returns the link to the city page.
   *
   * @param mixed $city
   *   The city name. Any markup is escaped and shown as text.
   * @param string|null $language
   *   The page language: "en", "es" or "de".
   * @param string|null $text
   *   Optional link text.
   *
   * @return \Drupal\Component\Render\MarkupInterface|string
   *   The link, already escaped.
   */
  public function cityLink(mixed $city, ?string $language = CityLink::DEFAULT_LANGUAGE, ?string $text = ''): MarkupInterface|string {
    $city = is_scalar($city) || $city instanceof \Stringable ? (string) $city : '';
    return Markup::create(CityLink::html($city, $language, $text));
  }

}
