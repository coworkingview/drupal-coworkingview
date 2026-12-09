<?php

declare(strict_types=1);

namespace Drupal\coworkingview_city_links\Plugin\Filter;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\coworkingview_city_links\CityLink;
use Drupal\filter\Attribute\Filter;
use Drupal\filter\FilterProcessResult;
use Drupal\filter\Plugin\FilterBase;
use Drupal\filter\Plugin\FilterInterface;

/**
 * Turns [coworkingview]City[/coworkingview] into a link to the city page.
 *
 * Only the rendered text changes: the stored content keeps the shortcodes.
 */
#[Filter(
  id: 'coworkingview_city_links',
  title: new TranslatableMarkup('CoworkingView city links'),
  type: FilterInterface::TYPE_TRANSFORM_REVERSIBLE,
  description: new TranslatableMarkup('Turns <code>[coworkingview]City[/coworkingview]</code> into a link to the coworking page of that city on CoworkingView.'),
  weight: 10,
  settings: [
    'default_language' => 'en',
  ],
)]
final class CityLinkFilter extends FilterBase {

  /**
   * {@inheritdoc}
   */
  public function process($text, $langcode): FilterProcessResult {
    return new FilterProcessResult(CityLink::filter((string) $text, $this->defaultLanguage()));
  }

  /**
   * {@inheritdoc}
   *
   * @param array<string, mixed> $form
   *   The settings form.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   The form state.
   *
   * @return array<string, mixed>
   *   The settings form with the default language.
   */
  public function settingsForm(array $form, FormStateInterface $form_state): array {
    $form['default_language'] = [
      '#type' => 'select',
      '#title' => $this->t('Default language'),
      '#description' => $this->t('Language of the CoworkingView page when a shortcode has no <code>lang</code> attribute.'),
      '#options' => $this->languageOptions(),
      '#default_value' => $this->defaultLanguage(),
    ];
    return $form;
  }

  /**
   * {@inheritdoc}
   *
   * @param bool $long
   *   Whether to return the long version of the tips.
   *
   * @return string
   *   The tips.
   */
  public function tips($long = FALSE): string {
    $languages = $this->languageOptions();
    if (!$long) {
      return (string) $this->t('Link a city to its coworking page on CoworkingView with <code>[coworkingview]City[/coworkingview]</code>, or choose the page language with <code>[coworkingview lang=es]City[/coworkingview]</code>.');
    }

    $arguments = [
      '@default' => $languages[$this->defaultLanguage()],
      '@en' => $languages['en'],
      '@es' => $languages['es'],
      '@de' => $languages['de'],
    ];
    return (string) $this->t('<p>Link a city to its coworking page on CoworkingView:</p><ul><li><code>[coworkingview]Málaga[/coworkingview]</code> links to the page in the default language (@default).</li><li><code>[coworkingview lang=es]A Coruña[/coworkingview]</code> links to the Spanish page. <code>lang</code> can be <code>en</code> (@en), <code>es</code> (@es) or <code>de</code> (@de).</li></ul><p>The link text is the city as written. Links open in a new tab.</p>', $arguments);
  }

  /**
   * Returns the configured default language.
   */
  private function defaultLanguage(): string {
    return CityLink::language($this->settings['default_language'] ?? NULL);
  }

  /**
   * Returns the supported languages, keyed by code.
   *
   * @return array<string, \Drupal\Core\StringTranslation\TranslatableMarkup>
   *   The language names.
   */
  private function languageOptions(): array {
    return [
      'en' => $this->t('English'),
      'es' => $this->t('Spanish'),
      'de' => $this->t('German'),
    ];
  }

}
