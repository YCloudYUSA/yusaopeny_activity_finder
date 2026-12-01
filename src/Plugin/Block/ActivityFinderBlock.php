<?php

namespace Drupal\openy_activity_finder\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\path_alias\AliasManagerInterface;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\openy_activity_finder\ActivityFinderBackendManager;
use Drupal\openy_activity_finder\OpenyActivityFinderBackendInterface;
use Drupal\node\NodeInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a 'Activity Finder' block.
 *
 * @Block(
 *   id = "activity_finder_block",
 *   admin_label = @Translation("Activity Finder Block [deprecated]"),
 *   category = @Translation("Paragraph Blocks")
 * )
 */
class ActivityFinderBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * The configuration factory.
   *
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected $configFactory;

  /**
   * The entity query factory.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * The alias manager that caches alias lookups based on the request.
   *
   * @var \Drupal\path_alias\AliasManagerInterface
   */
  protected $aliasManager;

  /**
   * The route match.
   *
   * @var \Drupal\Core\Routing\RouteMatchInterface
   */
  protected $routeMatch;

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
    EntityTypeManagerInterface $entity_type_manager,
    AliasManagerInterface $alias_manager,
    RouteMatchInterface $route_match,
    ActivityFinderBackendManager $backend_manager,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->configFactory = $config_factory;
    $this->entityTypeManager = $entity_type_manager;
    $this->aliasManager = $alias_manager;
    $this->routeMatch = $route_match;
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
      $container->get('entity_type.manager'),
      $container->get('path_alias.manager'),
      $container->get('current_route_match'),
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
    $node = $this->routeMatch->getParameter('node');
    $alias = '';
    if ($node instanceof NodeInterface) {
      $alias = $this->aliasManager->getAliasByPath('/node/' . $node->id());
    }

    $locationsMapping = [];
    if ($backend_service_id == 'daxko') {
      $openy_daxko2_config = $this->configFactory->get('openy_daxko2.settings');
      if (!empty($openy_daxko2_config->get('locations'))) {
        $node_storage = $this->entityTypeManager->getStorage('node');
        $nids = $node_storage->getQuery()
          ->condition('type', ['branch', 'camp', 'facility'], 'IN')
          ->condition('status', 1)
          ->sort('title', 'ASC')
          ->accessCheck(FALSE)
          ->execute();
        $locations = $node_storage->loadMultiple($nids);
        $config_rows = explode("\n", $openy_daxko2_config->get('locations'));
        foreach ($config_rows as $row) {
          $line = explode(', ', $row);
          foreach ($locations as $nid => $location) {
            if (isset($line[1]) && $line[1] == $location->getTitle()) {
              $locationsMapping[$nid] = $line[0];
            }
          }
        }
      }
    }

    return [
      '#theme' => 'openy_activity_finder_program_search',
      '#data' => [],
      '#ages' => $backend->getAges(),
      '#days' => $backend->getDaysOfWeek(),
      '#categories' => $backend->getCategoriesTopLevel(),
      '#categories_type' => $backend->getCategoriesType(),
      '#activities' => $backend->getCategories(),
      '#locations' => $backend->getLocations(),
      '#expanderSectionsConfig' => $config->getRawData(),
      '#attached' => [
        'drupalSettings' => [
          'activityFinder' => [
            'alias' => $alias,
            'is_search_box_disabled' => $config->get('disable_search_box'),
            'locationsNidToDaxkoIdMapping' => $locationsMapping,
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
