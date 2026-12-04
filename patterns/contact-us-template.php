<?php
/**
 * Title: Contact Us Template
 * Slug: restoiva-restaurant-and-online-food/contact-us-template
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
$rt_img = esc_url( get_template_directory_uri() . '/assets/images' );
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"70px","bottom":"70px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"white","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-white-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:70px;padding-right:40px;padding-bottom:70px;padding-left:40px"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"50px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:paragraph {"className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"13px"}},"textColor":"primary"} -->
<p class="rt-kicker has-primary-color has-text-color" style="font-size:13px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Get in Touch', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"44px","lineHeight":"1.2","textTransform":"uppercase"},"spacing":{"margin":{"top":"10px","bottom":"18px"}}},"textColor":"black","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-black-color has-text-color has-merriweather-font-family" style="margin-top:10px;margin-bottom:18px;font-size:44px;line-height:1.2;text-transform:uppercase"><?php echo esc_html__( 'Visit Our Restaurant', 'restoiva-restaurant-and-online-food' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","lineHeight":"1.8"}},"textColor":"black"} -->
<p class="has-black-color has-text-color" style="font-size:16px;line-height:1.8"><?php echo esc_html__( 'Silk St, Barbican, London EC2Y 8DS, UK', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","lineHeight":"1.8"}},"textColor":"black"} -->
<p class="has-black-color has-text-color" style="font-size:16px;line-height:1.8"><?php echo esc_html__( '+1-212-555-6767', 'restoiva-restaurant-and-online-food' ); ?><br><?php echo esc_html__( 'example@example.com', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $rt_img; ?>/events2.jpg" alt="<?php echo esc_attr__( 'Restaurant contact', 'restoiva-restaurant-and-online-food' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
