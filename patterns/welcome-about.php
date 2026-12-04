<?php
/**
 * Title: Welcome About
 * Slug: restoiva-restaurant-and-online-food/welcome-about
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
$rt_img = esc_url( get_template_directory_uri() . '/assets/images' );
?>
<!-- wp:group {"align":"full","anchor":"welcome","style":{"spacing":{"padding":{"top":"70px","bottom":"40px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"white","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-white-background-color has-background" id="welcome" style="margin-top:0;margin-bottom:0;padding-top:70px;padding-right:40px;padding-bottom:40px;padding-left:40px"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"50px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:paragraph {"className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"13px"}},"textColor":"primary"} -->
<p class="rt-kicker has-primary-color has-text-color" style="font-size:13px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Welcome to Restoiva Tea House', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"48px","lineHeight":"1.2","textTransform":"uppercase"},"spacing":{"margin":{"top":"10px","bottom":"20px"}}},"textColor":"black","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-black-color has-text-color has-merriweather-font-family" style="margin-top:10px;margin-bottom:20px;font-size:48px;line-height:1.2;text-transform:uppercase"><?php echo esc_html__( 'Come & Meet at Restoiva', 'restoiva-restaurant-and-online-food' ); ?> <em class="rt-script"><?php echo esc_html__( 'Us', 'restoiva-restaurant-and-online-food' ); ?></em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","lineHeight":"1.8"}},"textColor":"black"} -->
<p class="has-black-color has-text-color" style="font-size:16px;line-height:1.8"><?php echo esc_html__( 'Simple and balanced. We bring together flavors and specialties from Italy and beyond to create a culinary world full of surprising artistry, warmth, and hospitality.', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"rt-underline-link","style":{"spacing":{"margin":{"top":"24px"}}}} -->
<p class="rt-underline-link" style="margin-top:24px"><a href="#philosophy"><?php echo esc_html__( 'Discover Our Concept', 'restoiva-restaurant-and-online-food' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"52%"} -->
<div class="wp-block-column" style="flex-basis:52%"><!-- wp:html -->
<div class="rt-overlap">
	<img class="rt-img-back" src="<?php echo $rt_img; ?>/about-us-1.jpg" alt="<?php echo esc_attr__( 'Restaurant interior', 'restoiva-restaurant-and-online-food' ); ?>">
	<img class="rt-img-front" src="<?php echo $rt_img; ?>/about-us-2.jpg" alt="<?php echo esc_attr__( 'Table setting', 'restoiva-restaurant-and-online-food' ); ?>">
</div>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
