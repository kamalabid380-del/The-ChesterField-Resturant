<?php
/**
 * Title: Latest News
 * Slug: restoiva-restaurant-and-online-food/latest-news
 * Categories: restoiva-restaurant-and-online-food, latest-news
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"70px","bottom":"70px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"white","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-white-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:70px;padding-right:40px;padding-bottom:70px;padding-left:40px"><!-- wp:paragraph {"align":"center","className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"13px"}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker has-primary-color has-text-color" style="font-size:13px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'From the Journal', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"44px","lineHeight":"1.2","textTransform":"uppercase"},"spacing":{"margin":{"top":"8px","bottom":"40px"}}},"textColor":"black","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-text-align-center has-black-color has-text-color has-merriweather-font-family" style="margin-top:8px;margin-bottom:40px;font-size:44px;line-height:1.2;text-transform:uppercase"><?php echo esc_html__( 'Stories & News', 'restoiva-restaurant-and-online-food' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":13,"query":{"perPage":"3","pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"rt-blog-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group rt-blog-card"><!-- wp:post-featured-image {"isLink":true,"height":"240px"} /-->

<!-- wp:post-date {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"1px","fontSize":"12px"},"spacing":{"margin":{"top":"16px"}}},"textColor":"primary"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"fontSize":"22px","lineHeight":"1.3"},"spacing":{"margin":{"top":"8px"}}},"fontFamily":"merriweather"} /-->

<!-- wp:post-excerpt {"excerptLength":18} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"40px"}}}} -->
<div class="wp-block-buttons" style="margin-top:40px"><!-- wp:button {"backgroundColor":"primary","textColor":"white","style":{"border":{"radius":"0px"},"spacing":{"padding":{"left":"28px","right":"28px","top":"14px","bottom":"14px"}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-white-color has-primary-background-color has-text-color has-background wp-element-button" href="#" style="border-radius:0px;padding-top:14px;padding-right:28px;padding-bottom:14px;padding-left:28px"><?php echo esc_html__( 'View All News', 'restoiva-restaurant-and-online-food' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
