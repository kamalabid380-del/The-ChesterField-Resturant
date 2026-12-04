<?php
/**
 * Title: Shop New Product
 * Slug: restoiva-restaurant-and-online-food/shop-new-product
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
$rt_img = esc_url( get_template_directory_uri() . '/assets/images' );
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"70px","bottom":"70px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"black","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-black-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:70px;padding-right:40px;padding-bottom:70px;padding-left:40px"><!-- wp:paragraph {"align":"center","className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"13px"}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker has-primary-color has-text-color" style="font-size:13px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'This Week', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"44px","lineHeight":"1.2","textTransform":"uppercase"},"spacing":{"margin":{"top":"8px","bottom":"40px"}}},"textColor":"white","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-merriweather-font-family" style="margin-top:8px;margin-bottom:40px;font-size:44px;line-height:1.2;text-transform:uppercase"><?php echo esc_html__( 'Chef Specials', 'restoiva-restaurant-and-online-food' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"24px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"className":"rt-promo-card"} -->
<div class="wp-block-column rt-promo-card"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $rt_img; ?>/gallery-images-1.jpg" alt="<?php echo esc_attr__( 'New dishes', 'restoiva-restaurant-and-online-food' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center","className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"12px"},"spacing":{"margin":{"top":"16px"}}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker has-primary-color has-text-color" style="margin-top:16px;font-size:12px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Just Arrived', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"22px","textTransform":"uppercase"}},"textColor":"white","fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-text-align-center has-white-color has-text-color has-merriweather-font-family" style="font-size:22px;text-transform:uppercase"><?php echo esc_html__( 'New Dishes', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"rt-promo-card"} -->
<div class="wp-block-column rt-promo-card"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $rt_img; ?>/gallery-images-3.jpg" alt="<?php echo esc_attr__( 'Seasonal menu', 'restoiva-restaurant-and-online-food' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center","className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"12px"},"spacing":{"margin":{"top":"16px"}}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker has-primary-color has-text-color" style="margin-top:16px;font-size:12px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Limited Time', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"22px","textTransform":"uppercase"}},"textColor":"white","fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-text-align-center has-white-color has-text-color has-merriweather-font-family" style="font-size:22px;text-transform:uppercase"><?php echo esc_html__( 'Seasonal Menu', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"rt-promo-card"} -->
<div class="wp-block-column rt-promo-card"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $rt_img; ?>/gallery-images-5.jpg" alt="<?php echo esc_attr__( 'Dessert board', 'restoiva-restaurant-and-online-food' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center","className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"12px"},"spacing":{"margin":{"top":"16px"}}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker has-primary-color has-text-color" style="margin-top:16px;font-size:12px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Sweet Finish', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"22px","textTransform":"uppercase"}},"textColor":"white","fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-text-align-center has-white-color has-text-color has-merriweather-font-family" style="font-size:22px;text-transform:uppercase"><?php echo esc_html__( 'Dessert Board', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
