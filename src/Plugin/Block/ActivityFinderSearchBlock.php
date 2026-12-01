<?php

namespace Drupal\openy_activity_finder\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\openy_activity_finder\ActivityFinderBackendManager;
use Drupal\openy_activity_finder\OpenyActivityFinderBackendInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a 'PEF Programs' block.
 *
 * @Block(
 *   id = "activity_finder_search_block",
 *   admin_label = @Translation("Activity Finder Search Block [deprecated]"),
 *   category = @Translation("Paragraph Blocks")
 * )
 */
class ActivityFinderSearchBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * The configuration factory.
   *
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected $configFactory;

  /**
   * The Activity Finder backend plugin manager.
   *
   * @var \Drupal\openy_activity_finder\ActivityFinderBackendManager
   */
  protected $backendManager;

  /**
   * {@inheritdoc}
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    ConfigFactoryInterface $config_factory,
    ActivityFinderBackendManager $backend_manager,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->configFactory = $config_factory;
    $this->backendManager = $backend_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('config.factory'),
      $container->get('plugin.manager.activity_finder_backend')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $config = $this->configFactory->get('openy_activity_finder.settings');
    $backend_service_id = $config->get('backend');
    $backend = $this->backendManager->createInstance($backend_service_id);

    return [
      '#theme' => 'openy_activity_finder_program_search_page',
      '#locations' => $backend->getLocations(),
      '#categories' => $backend->getCategories(),
      '#categories_type' => $backend->getCategoriesType(),
      '#ages' => $backend->getAges(),
      '#days' => $backend->getDaysOfWeek(),
      '#expanderSectionsConfig' => $config->getRawData(),
      '#weeks' => $backend->getWeeks(),
      '#is_search_box_disabled' => $config->get('disable_search_box'),
      '#is_spots_available_disabled' => $config->get('disable_spots_available'),
      '#sort_options' => $backend->getSortOptions(),
      '#attached' => [
        'drupalSettings' => [
          'activityFinder' => [
            'is_search_box_disabled' => $config->get('disable_search_box'),
            'is_spots_available_disabled' => $config->get('disable_spots_available'),
          ],
        ],
      ],
      '#cache' => [
        'tags' => $this->getCacheTags(),
        'contexts' => $this->getCacheContexts(),
        'max-age' => $this->getCacheMaxAge(),
      ],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheTags() {
    return Cache::mergeTags(parent::getCacheTags(), [OpenyActivityFinderBackendInterface::CACHE_TAG]);
  }

}
