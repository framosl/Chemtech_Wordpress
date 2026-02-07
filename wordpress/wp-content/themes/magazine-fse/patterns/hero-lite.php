<?php

/**
 * Title: Hero Lite
 * Slug: magazine-fse/hero-lite
 * Categories: banner, call-to-action, intro, magazine-fse-patterns
 */
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Hero Lite"},"align":"full","className":"is-style-default","style":{"spacing":{"margin":{"top":"var:preset|spacing|32","bottom":"var:preset|spacing|32"}}},"layout":{"type":"constrained","contentSize":""}} -->
<section class="wp-block-group alignfull is-style-default" style="margin-top:var(--wp--preset--spacing--32);margin-bottom:var(--wp--preset--spacing--32)"><!-- wp:group {"align":"wide","className":"is-style-default","style":{"layout":{"columnSpan":1,"rowSpan":1}},"layout":{"type":"default"}} -->
  <div class="wp-block-group alignwide is-style-default"><!-- wp:query {"queryId":0,"query":{"perPage":6,"pages":0,"offset":"","postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"layout":{"type":"default"}} -->
    <div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":null}} -->
      <!-- wp:cover {"useFeaturedImage":true,"isUserOverlayColor":true,"minHeightUnit":"px","gradient":"black-fadeup","contentPosition":"bottom center","className":"aspect-sm-portrait aspect-md-portrait","style":{"dimensions":{"aspectRatio":"4/3"}},"layout":{"type":"constrained"}} -->
      <div class="wp-block-cover has-custom-content-position is-position-bottom-center aspect-sm-portrait aspect-md-portrait"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-black-fadeup-gradient-background"></span>
        <div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|8"}},"layout":{"type":"constrained","contentSize":"450px"}} -->
          <div class="wp-block-group"><!-- wp:group {"className":"is-style-default","style":{"typography":{"lineHeight":"1"},"spacing":{"blockGap":"var:preset|spacing|4"},"layout":{"selfStretch":"fit","flexSize":null}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
            <div class="wp-block-group is-style-default" style="line-height:1"><!-- wp:post-terms {"term":"category","className":"is-style-post-terms","fontSize":"minuscule"} /--></div>
            <!-- /wp:group -->

            <!-- wp:post-title {"textAlign":"center","isLink":true,"className":"is-style-text-subtitle-2","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"textColor":"base"} /-->

            <!-- wp:post-date {"textAlign":"center","format":"M j, Y","isLink":true,"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"is-style-text-note-2","style":{"elements":{"link":{"color":{"text":"var:preset|color|secondary-200"}}}},"textColor":"secondary-200"} /-->
          </div>
          <!-- /wp:group -->
        </div>
      </div>
      <!-- /wp:cover -->
      <!-- /wp:post-template -->
    </div>
    <!-- /wp:query -->
  </div>
  <!-- /wp:group -->
</section>
<!-- /wp:group -->
