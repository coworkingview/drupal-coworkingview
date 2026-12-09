<?php

declare(strict_types=1);

namespace Drupal\Tests\coworkingview_city_links\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\coworkingview_city_links\Plugin\Filter\CityLinkFilter;
use Drupal\filter\Entity\FilterFormat;
use Drupal\filter\FilterFormatInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the text format filter and the Twig filter.
 *
 * @group coworkingview_city_links
 */
#[Group('coworkingview_city_links')]
#[RunTestsInSeparateProcesses]
final class CityLinkFilterTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'filter', 'coworkingview_city_links'];

  /**
   * Creates a text format with the filter.
   */
  private function createFormat(string $id, string $defaultLanguage = 'en'): FilterFormatInterface {
    $format = FilterFormat::create([
      'format' => $id,
      'name' => $id,
      'filters' => [
        'coworkingview_city_links' => [
          'status' => TRUE,
          'settings' => ['default_language' => $defaultLanguage],
        ],
      ],
    ]);
    $format->save();
    return $format;
  }

  /**
   * Renders text through a format.
   */
  private function renderText(string $text, string $format): string {
    $build = [
      '#type' => 'processed_text',
      '#text' => $text,
      '#format' => $format,
    ];
    return (string) $this->container->get('renderer')->renderInIsolation($build);
  }

  /**
   * Tests shortcodes with and without lang, and the default language.
   */
  public function testShortcodes(): void {
    $this->createFormat('cwv_en');
    $this->createFormat('cwv_es', 'es');

    $this->assertSame(
      '<p><a href="https://coworkingview.com/en/coworking/malaga" target="_blank" rel="noopener">Málaga</a></p>',
      $this->renderText('<p>[coworkingview]Málaga[/coworkingview]</p>', 'cwv_en')
    );
    $this->assertSame(
      '<a href="https://coworkingview.com/es/coworking/a-coruna" target="_blank" rel="noopener">A Coruña</a>',
      $this->renderText('[coworkingview lang=es]A Coruña[/coworkingview]', 'cwv_en')
    );
    $this->assertSame(
      '<a href="https://coworkingview.com/de/coworking/dusseldorf" target="_blank" rel="noopener">Düsseldorf</a>',
      $this->renderText('[coworkingview lang="de"]Düsseldorf[/coworkingview]', 'cwv_es')
    );
    $this->assertSame(
      '<a href="https://coworkingview.com/es/coworking/new-york" target="_blank" rel="noopener">New York</a>',
      $this->renderText('[coworkingview]New York[/coworkingview]', 'cwv_es')
    );
    $this->assertSame(
      '<a href="https://coworkingview.com/en/coworking/berlin" target="_blank" rel="noopener">Berlin</a>',
      $this->renderText('[coworkingview lang=fr]Berlin[/coworkingview]', 'cwv_en')
    );
    $this->assertSame(
      '<a href="https://coworkingview.com" target="_blank" rel="noopener">CoworkingView</a>',
      $this->renderText('[coworkingview][/coworkingview]', 'cwv_en')
    );
  }

  /**
   * Tests that text without shortcodes is left as it is.
   */
  public function testTextWithoutShortcodes(): void {
    $this->createFormat('cwv');
    $text = '<p>Coworking in <strong>Berlin</strong> and [other]Madrid[/other].</p>';
    $this->assertSame($text, $this->renderText($text, 'cwv'));
  }

  /**
   * Tests that the city is escaped.
   */
  public function testEscaping(): void {
    $this->createFormat('cwv');
    $this->assertSame(
      '<a href="https://coworkingview.com/en/coworking/img-src-x-onerror-alert-1" target="_blank" rel="noopener">&lt;img src=x onerror=alert(1)&gt;</a>',
      $this->renderText('[coworkingview]&lt;img src=x onerror=alert(1)&gt;[/coworkingview]', 'cwv')
    );
    $this->assertSame(
      '<a href="https://coworkingview.com/en/coworking/a-b" target="_blank" rel="noopener">A&amp;B</a>',
      $this->renderText('[coworkingview]<b onclick="x()">A&amp;B</b>[/coworkingview]', 'cwv')
    );
  }

  /**
   * Tests the settings and the tips.
   */
  public function testSettingsAndTips(): void {
    $format = $this->createFormat('cwv', 'de');
    $filter = $format->filters('coworkingview_city_links');
    $this->assertInstanceOf(CityLinkFilter::class, $filter);
    $this->assertSame('de', $filter->settings['default_language']);
    $this->assertStringContainsString('[coworkingview lang=es]', (string) $filter->tips());
    $this->assertStringContainsString('German', (string) $filter->tips(TRUE));

    $data = $this->config('filter.format.cwv')->get();
    $this->assertIsArray($data);
    $errors = $this->container->get('config.typed')
      ->createFromNameAndData('filter.format.cwv', $data)
      ->validate();
    $this->assertCount(0, $errors);
  }

  /**
   * Tests the coworkingview_city Twig filter.
   */
  public function testTwigFilter(): void {
    $build = [
      '#type' => 'inline_template',
      '#template' => "{{ 'Málaga'|coworkingview_city }} {{ 'A Coruña'|coworkingview_city('es') }} {{ 'Berlin'|coworkingview_city('de', 'Coworking <Berlin>') }} {{ city|coworkingview_city }}",
      '#context' => ['city' => '<script>x</script>'],
    ];
    $output = (string) $this->container->get('renderer')->renderInIsolation($build);

    $this->assertSame(
      '<a href="https://coworkingview.com/en/coworking/malaga" target="_blank" rel="noopener">Málaga</a>'
      . ' <a href="https://coworkingview.com/es/coworking/a-coruna" target="_blank" rel="noopener">A Coruña</a>'
      . ' <a href="https://coworkingview.com/de/coworking/berlin" target="_blank" rel="noopener">Coworking &lt;Berlin&gt;</a>'
      . ' <a href="https://coworkingview.com/en/coworking/script-x-script" target="_blank" rel="noopener">&lt;script&gt;x&lt;/script&gt;</a>',
      $output
    );
  }

}
