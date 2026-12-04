<?php
/**
 * Title: Products Category List
 * Slug: restoiva-restaurant-and-online-food/products-categories
 * Categories: restoiva-restaurant-and-online-food, products-categories
 */
$rt_img = esc_url( get_template_directory_uri() . '/assets/images' );
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"70px","bottom":"70px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"white","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-white-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:70px;padding-right:40px;padding-bottom:70px;padding-left:40px"><!-- wp:paragraph {"align":"center","className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"13px"}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker has-primary-color has-text-color" style="font-size:13px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'From the Kitchen', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"44px","lineHeight":"1.2","textTransform":"uppercase"},"spacing":{"margin":{"top":"8px","bottom":"40px"}}},"textColor":"black","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-text-align-center has-black-color has-text-color has-merriweather-font-family" style="margin-top:8px;margin-bottom:40px;font-size:44px;line-height:1.2;text-transform:uppercase"><?php echo esc_html__( 'Menu Categories', 'restoiva-restaurant-and-online-food' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"24px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"className":"rt-category-card"} -->
<div class="wp-block-column rt-category-card"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $rt_img; ?>/gallery-images-1.jpg" alt="<?php echo esc_attr__( 'Appetizers', 'restoiva-restaurant-and-online-food' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"18px","textTransform":"uppercase"},"spacing":{"margin":{"top":"16px"}}},"textColor":"black","fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-text-align-center has-black-color has-text-color has-merriweather-font-family" style="margin-top:16px;font-size:18px;text-transform:uppercase"><?php echo esc_html__( 'Appetizers', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"rt-category-card"} -->
<div class="wp-block-column rt-category-card"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $rt_img; ?>/gallery-images-3.jpg" alt="<?php echo esc_attr__( 'Grill', 'restoiva-restaurant-and-online-food' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"18px","textTransform":"uppercase"},"spacing":{"margin":{"top":"16px"}}},"textColor":"black","fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-text-align-center has-black-color has-text-color has-merriweather-font-family" style="margin-top:16px;font-size:18px;text-transform:uppercase"><?php echo esc_html__( 'From the Grill', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"rt-category-card"} -->
<div class="wp-block-column rt-category-card"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $rt_img; ?>/gallery-images-4.jpg" alt="<?php echo esc_attr__( 'Beverages', 'restoiva-restaurant-and-online-food' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"18px","textTransform":"uppercase"},"spacing":{"margin":{"top":"16px"}}},"textColor":"black","fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-text-align-center has-black-color has-text-color has-merriweather-font-family" style="margin-top:16px;font-size:18px;text-transform:uppercase"><?php echo esc_html__( 'Beverages', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"rt-category-card"} -->
<div class="wp-block-column rt-category-card"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $rt_img; ?>/gallery-images-5.jpg" alt="<?php echo esc_attr__( 'Sweets', 'restoiva-restaurant-and-online-food' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"18px","textTransform":"uppercase"},"spacing":{"margin":{"top":"16px"}}},"textColor":"black","fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-text-align-center has-black-color has-text-color has-merriweather-font-family" style="margin-top:16px;font-size:18px;text-transform:uppercase"><?php echo esc_html__( 'Sweets', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
