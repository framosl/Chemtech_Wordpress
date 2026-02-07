<?php

/**
 * Title: Essential Pattern Lite
 * Slug: magazine-fse/pattern-essential-lite
 * Categories: posts, magazine-fse-patterns
 */
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Essential Pattern Lite"},"align":"full","className":"is-style-section-2","style":{"spacing":{"margin":{"top":"var:preset|spacing|64","bottom":"var:preset|spacing|64"},"padding":{"top":"var:preset|spacing|64","bottom":"var:preset|spacing|64"}}},"layout":{"type":"constrained","contentSize":""}} -->
<section class="wp-block-group alignfull is-style-section-2" style="margin-top:var(--wp--preset--spacing--64);margin-bottom:var(--wp--preset--spacing--64);padding-top:var(--wp--preset--spacing--64);padding-bottom:var(--wp--preset--spacing--64)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|12"}},"layout":{"type":"default"}} -->
  <div class="wp-block-group alignwide"><!-- wp:heading {"className":"is-style-text-lead-3","fontFamily":"secondary"} -->
    <h2 class="wp-block-heading is-style-text-lead-3 has-secondary-font-family"><?php esc_html_e('Trending News', 'magazine-fse'); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:separator {"className":"is-style-separator"} -->
    <hr class="wp-block-separator has-alpha-channel-opacity is-style-separator" />
    <!-- /wp:separator -->
  </div>
  <!-- /wp:group -->

  <!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
  <div class="wp-block-group alignwide"><!-- wp:query {"queryId":8,"query":{"perPage":12,"pages":0,"offset":"","postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"layout":{"type":"default"}} -->
    <div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":null}} -->
      <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|16"}},"layout":{"type":"default"}} -->
      <div class="wp-block-group"><!-- wp:group {"layout":{"type":"default"}} -->
        <div class="wp-block-group"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"is-style-image-shine-2"} /--></div>
        <!-- /wp:group -->

        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|8"}},"layout":{"type":"default"}} -->
        <div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"default"}} -->
          <div class="wp-block-group"><!-- wp:post-terms {"term":"category","className":"is-style-default"} /-->

            <!-- wp:post-title {"isLink":true,"className":"is-style-text-summary-2"} /-->
          </div>
          <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->
      <!-- /wp:post-template -->
    </div>
    <!-- /wp:query -->
  </div>
  <!-- /wp:group -->
</section>
<!-- /wp:group -->
