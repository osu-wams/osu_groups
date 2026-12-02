<?php

declare(strict_types=1);

namespace Drupal\osu_groups_basic_group\Hook;

use Drupal\Core\Block\BlockPluginInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\osu_groups_basic_group\OsuGroupsBasicGroupSystemBrandingBlockAlter;

/**
 * View Hooks for OSU Groups Basic Group.
 */
class OsuGroupsBasicGroupViewHooks {

  public function __construct() {}

  /**
   * Implements hook_block_view_BASE_BLOCK_ID_alter().
   */
  #[Hook('block_view_system_branding_block_alter')]
  public function blockViewAlter(array &$build, BlockPluginInterface $block): void {
    $build['#pre_render'][] = [
      OsuGroupsBasicGroupSystemBrandingBlockAlter::class,
      'preRender',
    ];
  }

}
