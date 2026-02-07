<?php

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

// Theme Object
$magazine_fse_theme = wp_get_theme();
?>

<div class="notice notice-info is-dismissible magazine-fse-notice">
  <h2><?php echo esc_html($magazine_fse_theme->get('Name')); ?></h2>
  <p><?php esc_html_e('Use the discount code WPLOVE to upgrade to the Pro version today! Unlock advanced blocks, premium patterns, and priority support.', 'magazine-fse'); ?></p>
  <p>
    <a href="<?php echo esc_url($magazine_fse_theme->get('ThemeURI')); ?>" class="button button-primary" target="_blank" rel="noopener noreferrer nofollow">
      <?php esc_html_e('Upgrade Now', 'magazine-fse'); ?>
    </a>
    <a href="<?php echo esc_url(admin_url('themes.php?page=magazine-fse-page')); ?>" class="button button-secondary">
      <?php esc_html_e('Theme Info', 'magazine-fse'); ?>
    </a>
  </p>
</div>
