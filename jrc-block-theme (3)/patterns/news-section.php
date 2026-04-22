<?php
/**
 * Title: News Section
 * Slug: jrc-block-theme/news-section
 * Categories: featured
 * Description: Latest news posts in a card grid layout with featured images
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem","left":"2rem","right":"2rem"}}},"backgroundColor":"light","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-light-background-color has-background" style="padding-top:4rem;padding-right:2rem;padding-bottom:4rem;padding-left:2rem">
  <!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"3rem"}}},"fontSize":"xxx-large","fontFamily":"outfit"} -->
  <h2 class="has-text-align-center has-outfit-font-family has-xxx-large-font-size" style="margin-bottom:3rem">Latest <span class="highlight">News</span></h2>
  <!-- /wp:heading -->
  
  <!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
  <div class="wp-block-query">
    <!-- wp:post-template {"style":{"spacing":{"blockGap":"2rem"}},"layout":{"type":"grid","columnCount":3}} -->
      <!-- wp:group {"style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"className":"is-style-news-card","layout":{"type":"constrained"}} -->
      <div class="wp-block-group is-style-news-card" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
        <!-- wp:post-featured-image {"isLink":true,"height":"200px"} /-->
        
        <!-- wp:group {"style":{"spacing":{"padding":{"top":"1.5rem","right":"1.5rem","bottom":"1.5rem","left":"1.5rem"}}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group" style="padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
          <!-- wp:post-date {"fontSize":"small","style":{"color":{"text":"var(--wp--preset--color--gray-600)"}}} /-->
          
          <!-- wp:post-title {"isLink":true,"style":{"spacing":{"margin":{"top":"0.5rem","bottom":"0.5rem"}}},"textColor":"navy","fontSize":"large"} /-->
          
          <!-- wp:post-excerpt {"moreText":"","excerptLength":20,"style":{"color":{"text":"var(--wp--preset--color--gray-700)"},"typography":{"fontSize":"0.95rem"}}} /-->
          
          <!-- wp:read-more {"content":"Read More →","style":{"typography":{"fontSize":"0.9rem"}}} /-->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->
    <!-- /wp:post-template -->
    
    <!-- wp:query-no-results -->
      <!-- wp:paragraph {"align":"center","style":{"color":{"text":"var(--wp--preset--color--gray-600)"}}} -->
      <p class="has-text-align-center" style="color:var(--wp--preset--color--gray-600)">No news posts yet. Create some posts to see them here.</p>
      <!-- /wp:paragraph -->
    <!-- /wp:query-no-results -->
  </div>
  <!-- /wp:query -->
</div>
<!-- /wp:group -->
