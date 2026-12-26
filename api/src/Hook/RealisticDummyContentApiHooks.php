<?php

namespace Drupal\realistic_dummy_content_api\Hook;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\realistic_dummy_content_api\Framework\Framework;

/**
 * Hook implementations for RealisticDummyContentApi.
 */
class RealisticDummyContentApiHooks {

  /**
   * The module handler.
   *
   * @var \Drupal\Core\Extension\ModuleHandlerInterface
   */
  protected $moduleHandler;

  /**
   * Constructs the hook implementation.
   */
  public function __construct(ModuleHandlerInterface $moduleHandler) {
    $this->moduleHandler = $moduleHandler;
  }

  /**
   * Implements hook_entity_presave().
   */
  #[Hook('entity_presave')]
  public function entityPresave(EntityInterface $entity): void {
    Framework::instance()->hookEntityPresave($entity);
  }

  /**
   * Implements hook_realistic_dummy_content_attribute_manipulator_alter().
   */
  #[Hook('realistic_dummy_content_attribute_manipulator_alter')]
  public function rardcaManipulatorAlter(&$class, &$info): void {
    // If realistic_dummy_content_ai is installed, it handles text generation.
    switch (Framework::instance()->fieldTypeMachineName($info)) {
      case 'text_with_summary':
        if (!$this->moduleHandler->moduleExists('realistic_dummy_content_ai')) {
          $class = '\Drupal\realistic_dummy_content_api\includes\RealisticDummyContentTextWithSummaryField';
        }
        break;

      case 'taxonomy_term_reference':
        $class = '\Drupal\realistic_dummy_content_api\includes\RealisticDummyContentTermReferenceField';
        break;

      case 'image':
        $class = '\Drupal\realistic_dummy_content_api\includes\RealisticDummyContentImageField';
        break;
    }
  }

  /**
   * Implements hook_realistic_dummy_content_api_dummy().
   */
  #[Hook('realistic_dummy_content_api_dummy')]
  public function rdcardcad($entity, $type) {
    return Framework::instance()->entityIsDummy($entity, $type);
  }

  /**
   * Implements hook_realistic_dummy_content_api_class().
   */
  #[Hook('realistic_dummy_content_api_class')]
  public function rdcrdcac($entity, $type, $filter = []) {
    return [
      '\Drupal\realistic_dummy_content_api\includes\RealisticDummyContentFieldModifier',
    ];
  }

}
