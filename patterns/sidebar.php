<?php
/**
 * Title: Sidebar
 * Slug: restoiva-restaurant-and-online-food/sidebar
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
?>
<!-- wp:group {"className":"site-sidebar","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group site-sidebar"><!-- wp:group {"className":"rt-sidebar-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group rt-sidebar-box"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php echo esc_html__( 'Search', 'restoiva-restaurant-and-online-food' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Search...","buttonText":"Search","buttonPosition":"button-inside","buttonUseIcon":true} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"rt-sidebar-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group rt-sidebar-box"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php echo esc_html__( 'Recent Posts', 'restoiva-restaurant-and-online-food' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:query {"queryId":15,"query":{"perPage":"4","pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:post-featured-image {"width":"72px","height":"72px"} /-->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":6,"isLink":true} /-->

<!-- wp:post-date {"fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"rt-sidebar-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group rt-sidebar-box"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php echo esc_html__( 'Categories', 'restoiva-restaurant-and-online-food' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:categories /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"rt-sidebar-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group rt-sidebar-box"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php echo esc_html__( 'Tags', 'restoiva-restaurant-and-online-food' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:tag-cloud /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
