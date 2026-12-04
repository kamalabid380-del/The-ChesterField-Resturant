<?php
/**
 * Title: About Us Template
 * Slug: restoiva-restaurant-and-online-food/about-us-template
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
$rt_img = esc_url( get_template_directory_uri() . '/assets/images' );
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"70px","bottom":"70px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"white","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-white-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:70px;padding-right:40px;padding-bottom:70px;padding-left:40px"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"50px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"width":"48%"} -->
<div class="wp-block-column" style="flex-basis:48%"><!-- wp:paragraph {"className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"13px"}},"textColor":"primary"} -->
<p class="rt-kicker has-primary-color has-text-color" style="font-size:13px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Our Story', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"48px","lineHeight":"1.2","textTransform":"uppercase"},"spacing":{"margin":{"top":"10px","bottom":"20px"}}},"textColor":"black","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-black-color has-text-color has-merriweather-font-family" style="margin-top:10px;margin-bottom:20px;font-size:48px;line-height:1.2;text-transform:uppercase"><?php echo esc_html__( 'A House of Flavor Since 1998', 'restoiva-restaurant-and-online-food' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","lineHeight":"1.8"}},"textColor":"black"} -->
<p class="has-black-color has-text-color" style="font-size:16px;line-height:1.8"><?php echo esc_html__( 'Simple and balanced. We bring together flavors from Italy and beyond to create a culinary world full of artistry, warmth, and hospitality.', 'restoiva-restaurant-and-online-food' ); ?></p>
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
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"margin":{"top":"60px"}}}} -->
<div class="wp-block-columns" style="margin-top:60px"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"36px","fontWeight":"700"}},"textColor":"primary","fontFamily":"merriweather"} -->
<p class="has-text-align-center has-primary-color has-text-color has-merriweather-font-family" style="font-size:36px;font-weight:700">25+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"textTransform":"uppercase","letterSpacing":"1px","fontSize":"13px"}},"textColor":"black"} -->
<p class="has-text-align-center has-black-color has-text-color" style="font-size:13px;letter-spacing:1px;text-transform:uppercase"><?php echo esc_html__( 'Years of Craft', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"36px","fontWeight":"700"}},"textColor":"primary","fontFamily":"merriweather"} -->
<p class="has-text-align-center has-primary-color has-text-color has-merriweather-font-family" style="font-size:36px;font-weight:700">12k+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"textTransform":"uppercase","letterSpacing":"1px","fontSize":"13px"}},"textColor":"black"} -->
<p class="has-text-align-center has-black-color has-text-color" style="font-size:13px;letter-spacing:1px;text-transform:uppercase"><?php echo esc_html__( 'Happy Guests', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"36px","fontWeight":"700"}},"textColor":"primary","fontFamily":"merriweather"} -->
<p class="has-text-align-center has-primary-color has-text-color has-merriweather-font-family" style="font-size:36px;font-weight:700">48</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"textTransform":"uppercase","letterSpacing":"1px","fontSize":"13px"}},"textColor":"black"} -->
<p class="has-text-align-center has-black-color has-text-color" style="font-size:13px;letter-spacing:1px;text-transform:uppercase"><?php echo esc_html__( 'Signature Dishes', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
