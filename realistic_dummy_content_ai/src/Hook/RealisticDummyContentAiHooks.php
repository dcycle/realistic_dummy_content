<?php

namespace Drupal\realistic_dummy_content_api\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\realistic_dummy_content_api\Framework\Framework;

/**
 * Hook implementations for RealisticDummyContentAi module.
 */
class RealisticDummyContentAiHooks {
  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function realisticDummyContentAiHelp($route_name) {
    switch ($route_name) {
      case 'help.page.realistic_dummy_content_ai':
        return '<p>' . $this->t('Provides AI-generated content and images for realistic dummy content.') . '</p>';
    }
  }

  /**
   * Implements hook_realistic_dummy_content_attribute_manipulator_alter().
   */
  #[Hook('realistic_dummy_content_attribute_manipulator_alter')]
  public function rdcardcama(&$class, &$info) {
    $field_type = Framework::instance()->fieldTypeMachineName($info);
    switch ($field_type) {
      case 'string_long':
      case 'text_long':
      case 'text_with_summary':
        $class = '\Drupal\realistic_dummy_content_ai\Includes\RealisticDummyContentAITextWithSummaryField';
        break;
    }
  }

}
