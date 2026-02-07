<?php

// Exit if accessed directly.
if (! defined('ABSPATH')) {
  exit;
}

// Theme Object
$fresh_blog_lite_theme = wp_get_theme();
?>

<div class="notice notice-info is-dismissible fresh-blog-lite-notice">
  <h2><?php echo esc_html($fresh_blog_lite_theme->get('Name')); ?></h2>
  <p><?php esc_html_e('Use the discount code WPLOVE to upgrade to the Pro version today! Unlock advanced blocks, premium patterns, and priority support.', 'fresh-blog-lite'); ?></p>
  <p>
    <a href="<?php echo esc_url($fresh_blog_lite_theme->get('ThemeURI')); ?>" class="button button-primary" target="_blank" rel="noopener noreferrer nofollow">
      <?php esc_html_e('Upgrade Now', 'fresh-blog-lite'); ?>
    </a>
    <a href="<?php echo esc_url(admin_url('themes.php?page=fresh-blog-lite-page')); ?>" class="button button-secondary">
      <?php esc_html_e('Theme Info', 'fresh-blog-lite'); ?>
    </a>
  </p>
</div>
