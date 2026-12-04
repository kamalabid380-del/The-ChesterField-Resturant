<?php
/**
 * Title: Inner Promos
 * Slug: restoiva-restaurant-and-online-food/banner-inner
 * Categories: restoiva-restaurant-and-online-food, banner-inner
 */
$rt_img = esc_url( get_template_directory_uri() . '/assets/images' );
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"70px","bottom":"70px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"black","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-black-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:70px;padding-right:40px;padding-bottom:70px;padding-left:40px"><!-- wp:paragraph {"align":"center","className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"13px"}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker has-primary-color has-text-color" style="font-size:13px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Taste the Moment', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"44px","lineHeight":"1.2","textTransform":"uppercase"},"spacing":{"margin":{"top":"8px","bottom":"40px"}}},"textColor":"white","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-merriweather-font-family" style="margin-top:8px;margin-bottom:40px;font-size:44px;line-height:1.2;text-transform:uppercase"><?php echo esc_html__( 'Signature Dining Experiences', 'restoiva-restaurant-and-online-food' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"24px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"className":"rt-promo-card"} -->
<div class="wp-block-column rt-promo-card"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $rt_img; ?>/gallery-images-1.jpg" alt="<?php echo esc_attr__( 'Private dining', 'restoiva-restaurant-and-online-food' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"rt-promo-card"} -->
<div class="wp-block-column rt-promo-card"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $rt_img; ?>/gallery-images-4.jpg" alt="<?php echo esc_attr__( 'Chef specials', 'restoiva-restaurant-and-online-food' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
