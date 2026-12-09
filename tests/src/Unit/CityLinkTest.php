<?php

declare(strict_types=1);

namespace Drupal\Tests\coworkingview_city_links\Unit;

use Drupal\Tests\UnitTestCase;
use Drupal\coworkingview_city_links\CityLink;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests slugs, languages, URLs and links.
 *
 * @coversDefaultClass \Drupal\coworkingview_city_links\CityLink
 * @group coworkingview_city_links
 */
#[CoversClass(CityLink::class)]
#[Group('coworkingview_city_links')]
final class CityLinkTest extends UnitTestCase {

  /**
   * Builds the expected link.
   */
  private static function link(string $href, string $text): string {
    return '<a href="' . $href . '" target="_blank" rel="noopener">' . $text . '</a>';
  }

  /**
   * Cities and their slugs.
   *
   * @return array<string, array{string|null, string}>
   *   City and expected slug.
   */
  public static function slugProvider(): array {
    return [
      'Berlin' => ['Berlin', 'berlin'],
      'New York' => ['New York', 'new-york'],
      'Düsseldorf' => ['Düsseldorf', 'dusseldorf'],
      'Málaga' => ['Málaga', 'malaga'],
      'A Coruña' => ['A Coruña', 'a-coruna'],
      'spaces and signs' => ['  Frankfurt (am Main)!  ', 'frankfurt-am-main'],
      'sharp s' => ['Groß-Gerau', 'gross-gerau'],
      'Polish l' => ['Łódź', 'lodz'],
      'empty' => ['', ''],
      'null' => [NULL, ''],
      'only signs' => [' -- ! ', ''],
    ];
  }

  /**
   * @covers ::slug
   * @dataProvider slugProvider
   */
  #[DataProvider('slugProvider')]
  public function testSlug(?string $city, string $expected): void {
    $this->assertSame($expected, CityLink::slug($city));
  }

  /**
   * @covers ::slug
   * @dataProvider slugProvider
   */
  #[DataProvider('slugProvider')]
  public function testSlugWithoutIntl(?string $city, string $expected): void {
    $this->assertSame($expected, CityLink::slug($city, FALSE));
  }

  /**
   * Language codes and the supported language they give.
   *
   * @return array<string, array{string|null, string}>
   *   Input and expected language.
   */
  public static function languageProvider(): array {
    return [
      'en' => ['en', 'en'],
      'es' => ['es', 'es'],
      'de with spaces and upper case' => [' DE ', 'de'],
      'unsupported' => ['fr', 'en'],
      'invalid' => ['klingon', 'en'],
      'empty' => ['', 'en'],
      'null' => [NULL, 'en'],
    ];
  }

  /**
   * @covers ::language
   * @dataProvider languageProvider
   */
  #[DataProvider('languageProvider')]
  public function testLanguage(?string $language, string $expected): void {
    $this->assertSame($expected, CityLink::language($language));
  }

  /**
   * Tests the URLs.
   */
  public function testUrl(): void {
    $this->assertSame('https://coworkingview.com/en/coworking/berlin', CityLink::url('Berlin'));
    $this->assertSame('https://coworkingview.com/es/coworking/a-coruna', CityLink::url('A Coruña', 'es'));
    $this->assertSame('https://coworkingview.com/en/coworking/madrid', CityLink::url('Madrid', 'xx'));
    $this->assertSame('https://coworkingview.com', CityLink::url('', 'de'));
  }

  /**
   * Arguments for html() and the expected link.
   *
   * @return array<string, array{array<int, string|null>, string}>
   *   Arguments and expected HTML.
   */
  public static function htmlProvider(): array {
    return [
      'Berlin' => [
        ['Berlin'],
        self::link('https://coworkingview.com/en/coworking/berlin', 'Berlin'),
      ],
      'New York' => [
        ['New York', 'en'],
        self::link('https://coworkingview.com/en/coworking/new-york', 'New York'),
      ],
      'Düsseldorf in German' => [
        ['Düsseldorf', 'de'],
        self::link('https://coworkingview.com/de/coworking/dusseldorf', 'Düsseldorf'),
      ],
      'Málaga' => [
        ['Málaga'],
        self::link('https://coworkingview.com/en/coworking/malaga', 'Málaga'),
      ],
      'A Coruña in Spanish' => [
        ['A Coruña', 'es'],
        self::link('https://coworkingview.com/es/coworking/a-coruna', 'A Coruña'),
      ],
      'empty city' => [['', 'es'], self::link('https://coworkingview.com', 'CoworkingView')],
      'invalid language' => [
        ['Berlin', 'klingon'],
        self::link('https://coworkingview.com/en/coworking/berlin', 'Berlin'),
      ],
      'link text' => [
        ['Madrid', 'es', 'Coworking en Madrid'],
        self::link('https://coworkingview.com/es/coworking/madrid', 'Coworking en Madrid'),
      ],
      'escaped markup' => [
        ['<script>alert(1)</script>'],
        self::link('https://coworkingview.com/en/coworking/script-alert-1-script', '&lt;script&gt;alert(1)&lt;/script&gt;'),
      ],
      'escaped quotes' => [
        ['Berlin', 'en', '"Berlin" \'x\''],
        self::link('https://coworkingview.com/en/coworking/berlin', '&quot;Berlin&quot; &#039;x&#039;'),
      ],
    ];
  }

  /**
   * @covers ::html
   * @dataProvider htmlProvider
   *
   * @param array<int, string|null> $arguments
   *   Arguments for html().
   * @param string $expected
   *   The expected link.
   */
  #[DataProvider('htmlProvider')]
  public function testHtml(array $arguments, string $expected): void {
    $this->assertSame($expected, CityLink::html(...$arguments));
  }

  /**
   * HTML with shortcodes and the expected result.
   *
   * @return array<string, array{string, string}>
   *   Input and expected HTML.
   */
  public static function filterProvider(): array {
    return [
      'plain' => [
        '<p>[coworkingview]Berlin[/coworkingview]</p>',
        '<p>' . self::link('https://coworkingview.com/en/coworking/berlin', 'Berlin') . '</p>',
      ],
      'lang=es' => [
        '[coworkingview lang=es]A Coruña[/coworkingview]',
        self::link('https://coworkingview.com/es/coworking/a-coruna', 'A Coruña'),
      ],
      'lang="de"' => [
        '[coworkingview lang="de"]Düsseldorf[/coworkingview]',
        self::link('https://coworkingview.com/de/coworking/dusseldorf', 'Düsseldorf'),
      ],
      'encoded quotes' => [
        '[coworkingview lang=&quot;es&quot;]Madrid[/coworkingview]',
        self::link('https://coworkingview.com/es/coworking/madrid', 'Madrid'),
      ],
      'nbsp before lang' => [
        '[coworkingview&nbsp;lang=es]Madrid[/coworkingview]',
        self::link('https://coworkingview.com/es/coworking/madrid', 'Madrid'),
      ],
      'invalid lang' => [
        '[coworkingview lang=fr]Berlin[/coworkingview]',
        self::link('https://coworkingview.com/en/coworking/berlin', 'Berlin'),
      ],
      'upper case tag' => [
        '[CoworkingView]New York[/CoworkingView]',
        self::link('https://coworkingview.com/en/coworking/new-york', 'New York'),
      ],
      'entities' => [
        '[coworkingview]M&aacute;laga[/coworkingview]',
        self::link('https://coworkingview.com/en/coworking/malaga', 'Málaga'),
      ],
      'markup inside' => [
        '[coworkingview]<strong>Berlin</strong>[/coworkingview]',
        self::link('https://coworkingview.com/en/coworking/berlin', 'Berlin'),
      ],
      'empty' => [
        '[coworkingview][/coworkingview]',
        self::link('https://coworkingview.com', 'CoworkingView'),
      ],
      'escaped' => [
        '[coworkingview]A&amp;B &lt;i&gt;<script></script>[/coworkingview]',
        self::link('https://coworkingview.com/en/coworking/a-b-i', 'A&amp;B &lt;i&gt;'),
      ],
      'no shortcode' => ['<p>No tags here.</p>', '<p>No tags here.</p>'],
      'unclosed' => ['<p>[coworkingview]Berlin</p>', '<p>[coworkingview]Berlin</p>'],
    ];
  }

  /**
   * @covers ::filter
   * @dataProvider filterProvider
   */
  #[DataProvider('filterProvider')]
  public function testFilter(string $html, string $expected): void {
    $this->assertSame($expected, CityLink::filter($html));
  }

  /**
   * Tests the default language of shortcodes without lang.
   */
  public function testFilterDefaultLanguage(): void {
    $this->assertSame(
      self::link('https://coworkingview.com/de/coworking/berlin', 'Berlin') . ' ' . self::link('https://coworkingview.com/es/coworking/madrid', 'Madrid'),
      CityLink::filter('[coworkingview]Berlin[/coworkingview] [coworkingview lang=es]Madrid[/coworkingview]', 'de')
    );
  }

}
