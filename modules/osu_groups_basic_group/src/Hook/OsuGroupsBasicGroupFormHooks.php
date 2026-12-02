<?php

declare(strict_types=1);

namespace Drupal\osu_groups_basic_group\Hook;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\node\NodeInterface;
use Drupal\osu_groups\OsuGroupsHandler;

/**
 * Basic Group Form Hooks.
 */
class OsuGroupsBasicGroupFormHooks {

  use StringTranslationTrait;

  public function __construct(
    protected readonly ConfigFactoryInterface $configFactory,
    protected readonly OsuGroupsHandler $osuGroups,
  ) {}

  /**
   * Implements hook_form_FORM_ID_alter().
   */
  #[Hook('form_group_settings_alter')]
  public function groupSettingsFormAlter(&$form, FormStateInterface $form_state, $form_id) {
    $form['osu_groups_page_title'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Automatically add the Group name to the Page title'),
      '#default_value' => $this->configFactory->get('group.settings')->get('osu_groups_page_title'),
      '#description' => $this->t('Automatically have the group name added to the Page title.'),
    ];
    // Add a custom submit handler to save the setting.
    $form['#submit'][] = [$this, 'groupSettingsFormSubmit'];

    return $form;
  }

  /**
   * Submit handler for the form.
   */
  public function groupSettingsFormSubmit(array $form, FormStateInterface $form_state) {
    $this->configFactory
      ->getEditable('group.settings')
      ->set('osu_groups_page_title', $form_state->getValue('osu_groups_page_title'))
      ->save();
  }

  /**
   * Implements hook_form_BASE_FORM_ID_alter().
   */
  #[Hook('form_node_form_alter')]
  public function nodeFormAlter(&$form, FormStateInterface $form_state) {
    /** @var \Drupal\node\Entity\Node $node */
    $node = $form_state->getFormObject()->getEntity();

    // If node is new and created in group context
    // OR node is a group page and does not have a normal menu entry.
    // For drupal 11.4+ replace menu_ui_get_menu_link_defaults with
    // !$this->menuUiUtility->getMenuLinkDefaults($node)['id'] && $this->isGroupNode($node))) {
    if (($form_state->get('group') && $node->isNew())
      || (!menu_ui_get_menu_link_defaults($node)['id'] && $this->isGroupNode($node))) {
      $form['menu']['link']['menu_parent']['#default_value'] = 'Group Menu:';
    }
  }

  /**
   * Determines if existing page is a group page.
   */
  private function isGroupNode(NodeInterface $node) {
    return (bool) $this->osuGroups->getGroupRelationshipFromNode($node);
  }

}
