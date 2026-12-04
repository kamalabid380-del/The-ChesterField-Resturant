<?php
/**
 * Title: Archive Template
 * Slug: restoiva-restaurant-and-online-food/archive-template
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
?>
<!-- wp:group {"tagName":"main","align":"full","style":{"spacing":{"padding":{"top":"70px","bottom":"70px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"white","layout":{"type":"constrained","contentSize":"1200px"}} -->
<main class="wp-block-group alignfull has-white-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:70px;padding-right:40px;padding-bottom:70px;padding-left:40px"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"40px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"68%"} -->
<div class="wp-block-column" style="flex-basis:68%"><!-- wp:query {"queryId":23,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":2}} -->
<!-- wp:group {"className":"rt-blog-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group rt-blog-card"><!-- wp:post-featured-image {"isLink":true,"height":"220px"} /-->

<!-- wp:post-date {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"1px","fontSize":"12px"},"spacing":{"margin":{"top":"16px"}}},"textColor":"primary"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"fontSize":"22px"}},"fontFamily":"merriweather"} /-->

<!-- wp:post-excerpt {"excerptLength":16} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"32%"} -->
<div class="wp-block-column" style="flex-basis:32%"><!-- wp:template-part {"slug":"sidebar","theme":"restoiva-restaurant-and-online-food"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></main>
<!-- /wp:group -->
