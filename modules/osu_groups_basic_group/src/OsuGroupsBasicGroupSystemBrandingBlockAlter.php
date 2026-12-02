<?php

declare(strict_types=1);

namespace Drupal\osu_groups_basic_group;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Render\Element\RenderCallbackInterface;
use Drupal\group\Entity\GroupInterface;
use Drupal\node\NodeInterface;

/**
 * Provides a trusted callback to alter the system branding block.
 *
 * @see osu_groups_basic_group_block_view_system_branding_block_alter()
 */
class OsuGroupsBasicGroupSystemBrandingBlockAlter implements RenderCallbackInterface {

  /**
   * Pre Render Callback Sets site name if node is in a group.
   */
  public static function preRender($build) {
    // Start with a URL path Cache context.
    $cacheability = CacheableMetadata::createFromRenderArray($build)
      ->addCacheContexts(['url.path']);

    /** @var \Drupal\osu_groups\OsuGroupsHandler $osu_groups */
    $osu_groups = \Drupal::service('osu_groups.group_handler');
    $route_match = \Drupal::routeMatch();

    $node = $route_match->getParameter('node');
    $group = $route_match->getParameter('group');

    if ($node instanceof NodeInterface) {
      $group_relationship = $osu_groups->getGroupRelationshipFromNode($node);

      if ($group_relationship) {
        $group_name = $osu_groups->getGroupNameFromNode($node);
        $related_group = $group_relationship->getGroup();
        // Add the Group entity as a cache context.
        $cacheability->addCacheableDependency(($related_group));

        // Set the group name, path in the site branding block.
        $build['content']['group_name_link'] = [
          '#type' => 'link',
          '#title' => $group_name,
          '#url' => $related_group->toUrl(),
          '#attributes' => [
            'class' => [
              'site-name__group-link',
              'text-decoration-none',
              'osu-text-osuorange',
              'fw-bolder',
            ],
          ],
        ];
      }
    }
    // For Group Entities Only we return an H1 as the current theme shows this
    // in the header block.
    elseif ($group instanceof GroupInterface) {
      $group_name = $osu_groups->getGroupnameFromGroup($group);
      // Add the Group as a cache context.
      $cacheability->addCacheableDependency($group);

      // Set the group name, path in the site branding block.
      $build['content']['group_name_link'] = [
        '#type' => 'link',
        '#title' => [
          '#type' => 'html_tag',
          '#tag' => 'h1',
          '#value' => $group_name,
          '#attributes' => [
            'class' => [
              'site-name__group-link__heading',
            ],
          ],
        ],
        '#attributes' => [
          'class' => [
            'site-name__group-link',
            'site-name__group-front',
            'text-decoration-none',
            'osu-text-osuorange',
            'fw-bolder',
          ],
        ],
        '#url' => $group->toUrl(),
      ];
    }

    $cacheability->applyTo($build);

    return $build;
  }

}
