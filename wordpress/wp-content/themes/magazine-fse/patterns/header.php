<?php

/**
 * Title: Header Default ( Magazine FSE )
 * Slug: magazine-fse/header
 * Categories: header, magazine-fse-patterns
 * Block Types: core/template-part/header
 */
?>
<!-- wp:group {"metadata":{"name":"Header"},"align":"full","className":"is-style-default","style":{"spacing":{"blockGap":"0"},"border":{"bottom":{"color":"var:preset|color|secondary-100","width":"1px"},"top":[],"right":[],"left":[]}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull is-style-default" style="border-bottom-color:var(--wp--preset--color--secondary-100);border-bottom-width:1px"><!-- wp:group {"className":"is-style-default","style":{"spacing":{"padding":{"top":"var:preset|spacing|24","bottom":"var:preset|spacing|24"}},"border":{"bottom":{"color":"var:preset|color|secondary-100","width":"1px"}}},"layout":{"type":"constrained"}} -->
  <div class="wp-block-group is-style-default" style="border-bottom-color:var(--wp--preset--color--secondary-100);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--24);padding-bottom:var(--wp--preset--spacing--24)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|6"}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
      <div class="wp-block-group"><!-- wp:site-logo {"width":28,"shouldSyncIcon":false,"align":"center","style":{"color":{"duotone":"var:preset|duotone|primary-and-base"}}} /-->

        <!-- wp:site-title {"level":0,"textAlign":"center","className":"is-style-text-lead","fontFamily":"secondary"} /-->
      </div>
      <!-- /wp:group -->

      <!-- wp:site-tagline {"textAlign":"center","className":"is-style-text-summary-2"} /-->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->

  <!-- wp:group {"className":"is-style-default","style":{"spacing":{"padding":{"top":"var:preset|spacing|8","bottom":"var:preset|spacing|8"}}},"layout":{"type":"constrained"}} -->
  <div class="wp-block-group is-style-default" style="padding-top:var(--wp--preset--spacing--8);padding-bottom:var(--wp--preset--spacing--8)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|8"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
    <div class="wp-block-group alignwide"><!-- wp:navigation {"metadata":{"ignoredHookedBlocks":["woocommerce/customer-account","woocommerce/mini-cart"]},"className":"is-style-navigation-basic nav-sm-hide","style":{"typography":{"fontStyle":"normal","fontWeight":"700"}},"fontSize":"minute"} -->
      <!-- wp:navigation-link {"label":"<?php esc_html_e('Home', 'magazine-fse'); ?>","url":"<?php echo esc_url(home_url('/')); ?>","kind":"custom"} /-->
      <!-- wp:navigation-link {"label":"<?php esc_html_e('Culture', 'magazine-fse'); ?>","url":"#!","kind":"custom"} /-->
      <!-- wp:navigation-link {"label":"<?php esc_html_e('Business', 'magazine-fse'); ?>","url":"#!","kind":"custom"} /-->
      <!-- wp:navigation-link {"label":"<?php esc_html_e('Tech', 'magazine-fse'); ?>","url":"#!","kind":"custom"} /-->
      <!-- wp:navigation-link {"label":"<?php esc_html_e('Politics', 'magazine-fse'); ?>","url":"#!","kind":"custom"} /-->
      <!-- wp:navigation-link {"label":"<?php esc_html_e('Arts', 'magazine-fse'); ?>","url":"#!","kind":"custom"} /-->
      <!-- wp:navigation-link {"label":"<?php esc_html_e('Video', 'magazine-fse'); ?>","url":"#!","kind":"custom"} /-->
      <!-- wp:navigation-link {"label":"<?php esc_html_e('World', 'magazine-fse'); ?>","url":"#!","kind":"custom"} /-->
      <!-- wp:navigation-link {"label":"<?php esc_html_e('Contact', 'magazine-fse'); ?>","url":"#!","kind":"custom"} /-->
      <!-- /wp:navigation -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</div>
<!-- /wp:group -->
