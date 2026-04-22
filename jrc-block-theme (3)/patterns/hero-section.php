<?php
/**
 * Title: Hero Section
 * Slug: jrc-block-theme/hero-section
 * Categories: featured
 * Description: Hero section with heading, description, and circular image
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"5rem","bottom":"5rem","left":"2rem","right":"2rem"}},"color":{"background":"#EFF6FB"}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull" style="background-color:#EFF6FB;padding-top:5rem;padding-right:2rem;padding-bottom:5rem;padding-left:2rem">
  <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"3rem","left":"4rem"}}}} -->
  <div class="wp-block-columns are-vertically-aligned-center">
    <!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
      <!-- wp:group {"style":{"spacing":{"blockGap":"1.5rem"}},"layout":{"type":"constrained"}} -->
      <div class="wp-block-group">
        <!-- wp:paragraph {"className":"badge"} -->
        <p class="badge">EST. 1972</p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(2.2rem, 4vw, 3.2rem)","lineHeight":"1.15","fontWeight":"800"},"color":{"text":"#002B5B"}},"fontFamily":"outfit"} -->
        <h1 class="has-outfit-font-family" style="font-size:clamp(2.2rem,4vw,3.2rem);line-height:1.15;font-weight:800;color:#002B5B">Regulating with <br><span class="highlight">Fairness &amp;<br>Transparency</span></h1>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.05rem"},"color":{"text":"#334155"}}} -->
        <p style="font-size:1.05rem;color:#334155">The Jamaica Racing Commission is committed to the highest standards of integrity in the thoroughbred racing industry.</p>
        <!-- /wp:paragraph -->

        <!-- wp:buttons {"style":{"spacing":{"blockGap":"1rem"}}} -->
        <div class="wp-block-buttons">
          <!-- wp:button {"style":{"color":{"background":"#002B5B","text":"#ffffff"},"border":{"radius":"6px"},"spacing":{"padding":{"top":"0.75rem","right":"1.75rem","bottom":"0.75rem","left":"1.75rem"}}}} -->
          <div class="wp-block-button"><a class="wp-block-button__link wp-element-button" style="background-color:#002B5B;color:#ffffff;border-radius:6px;padding-top:0.75rem;padding-right:1.75rem;padding-bottom:0.75rem;padding-left:1.75rem">Learn More</a></div>
          <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
      <!-- wp:group {"className":"hero-image-wrapper","layout":{"type":"constrained"}} -->
      <div class="wp-block-group hero-image-wrapper">
        <!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"hero-circle-image"} -->
        <figure class="wp-block-image size-large hero-circle-image"><img src="" alt="Horse Racing at Caymanas Park"/></figure>
        <!-- /wp:image -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->
  </div>
  <!-- /wp:columns -->
</div>
<!-- /wp:group -->
