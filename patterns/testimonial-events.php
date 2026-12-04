<?php
/**
 * Title: Testimonial and Events
 * Slug: restoiva-restaurant-and-online-food/testimonial-events
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
$rt_img = esc_url( get_template_directory_uri() . '/assets/images' );
?>
<!-- wp:group {"align":"full","anchor":"events","style":{"spacing":{"padding":{"top":"80px","bottom":"80px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"black","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-black-background-color has-background" id="events" style="margin-top:0;margin-bottom:0;padding-top:80px;padding-right:40px;padding-bottom:80px;padding-left:40px"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"42px"},"spacing":{"margin":{"bottom":"10px"}}},"textColor":"primary"} -->
<p class="has-text-align-center has-primary-color has-text-color" style="margin-bottom:10px;font-size:42px">“</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"28px","lineHeight":"1.5","fontStyle":"italic"},"spacing":{"margin":{"bottom":"16px"}}},"textColor":"white","fontFamily":"merriweather"} -->
<p class="has-text-align-center has-white-color has-text-color has-merriweather-font-family" style="margin-bottom:16px;font-size:28px;font-style:italic;line-height:1.5"><?php echo esc_html__( 'Food is the foundation of true happiness. Lorem ipsum dolor sit amet, consectetuer adipiscing elit aenean commodo. Donec quam felis ultri nec.', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"14px","letterSpacing":"1px","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"60px"}}},"textColor":"white"} -->
<p class="has-text-align-center has-white-color has-text-color" style="margin-bottom:60px;font-size:14px;letter-spacing:1px;text-transform:uppercase"><?php echo esc_html__( 'Alice Wayne', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"rt-split-card","style":{"spacing":{"blockGap":{"left":"0"}}}} -->
<div class="wp-block-columns rt-split-card"><!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:cover {"url":"<?php echo $rt_img; ?>/events.jpg","dimRatio":60,"overlayColor":"black","minHeight":560,"style":{"spacing":{"padding":{"top":"40px","bottom":"40px","left":"36px","right":"36px"}}}} -->
<div class="wp-block-cover" style="padding-top:40px;padding-right:36px;padding-bottom:40px;padding-left:36px;min-height:560px"><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim-60 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo $rt_img; ?>/events.jpg" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"28px","lineHeight":"1.3"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"white","fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-text-align-center has-white-color has-text-color has-merriweather-font-family" style="margin-bottom:12px;font-size:28px;line-height:1.3"><?php echo esc_html__( 'Host Your Private Events and Parties with Us', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"14px"},"spacing":{"margin":{"bottom":"24px"}}},"textColor":"white"} -->
<p class="has-text-align-center has-white-color has-text-color" style="margin-bottom:24px;font-size:14px"><?php echo esc_html__( 'Celebrate birthdays, dinners, and gatherings in an elegant private dining setting.', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<form class="rt-events-form" action="#" method="post">
	<select class="rt-field" name="guests" aria-label="<?php echo esc_attr__( 'Guests', 'restoiva-restaurant-and-online-food' ); ?>">
		<option><?php echo esc_html__( '1 Person', 'restoiva-restaurant-and-online-food' ); ?></option>
		<option><?php echo esc_html__( '2 People', 'restoiva-restaurant-and-online-food' ); ?></option>
		<option><?php echo esc_html__( '4 People', 'restoiva-restaurant-and-online-food' ); ?></option>
		<option><?php echo esc_html__( '6 People', 'restoiva-restaurant-and-online-food' ); ?></option>
	</select>
	<input class="rt-field" type="date" name="date" value="2026-08-13" aria-label="<?php echo esc_attr__( 'Date', 'restoiva-restaurant-and-online-food' ); ?>">
	<input class="rt-field" type="time" name="time" value="10:00" aria-label="<?php echo esc_attr__( 'Time', 'restoiva-restaurant-and-online-food' ); ?>">
	<input class="rt-field" type="text" name="name" placeholder="<?php echo esc_attr__( 'Your Name', 'restoiva-restaurant-and-online-food' ); ?>">
	<input class="rt-field" type="email" name="email" placeholder="<?php echo esc_attr__( 'Email', 'restoiva-restaurant-and-online-food' ); ?>">
	<input class="rt-field" type="tel" name="phone" placeholder="<?php echo esc_attr__( 'Phone', 'restoiva-restaurant-and-online-food' ); ?>">
	<textarea class="rt-field rt-events-note" name="notes" rows="2" placeholder="<?php echo esc_attr__( 'Special Requests', 'restoiva-restaurant-and-online-food' ); ?>"></textarea>
	<button class="rt-btn rt-events-note" type="submit"><?php echo esc_html__( 'Make a Reservation', 'restoiva-restaurant-and-online-food' ); ?></button>
</form>
<!-- /wp:html --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $rt_img; ?>/events2.jpg" alt="<?php echo esc_attr__( 'Restaurant bread and olive oil', 'restoiva-restaurant-and-online-food' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
