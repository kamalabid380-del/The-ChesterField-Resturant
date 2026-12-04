<?php
/**
 * Title: Footer
 * Slug: restoiva-restaurant-and-online-food/footer
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
$rt_img = esc_url( get_template_directory_uri() . '/assets/images' );
?>
<!-- wp:cover {"url":"<?php echo $rt_img; ?>/banner.jpg","dimRatio":70,"overlayColor":"black","minHeight":420,"align":"full","anchor":"book-a-table","style":{"spacing":{"padding":{"top":"80px","bottom":"80px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-cover alignfull" id="book-a-table" style="margin-top:0;margin-bottom:0;padding-top:80px;padding-right:40px;padding-bottom:80px;padding-left:40px;min-height:420px"><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim-70 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo $rt_img; ?>/banner.jpg" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"constrained","contentSize":"1100px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","className":"rt-kicker rt-kicker-line","style":{"typography":{"fontSize":"13px","letterSpacing":"2px","textTransform":"uppercase"}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker rt-kicker-line has-primary-color has-text-color" style="font-size:13px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Online Reservation', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"48px","textTransform":"uppercase"},"spacing":{"margin":{"top":"8px","bottom":"36px"}}},"textColor":"white","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-merriweather-font-family" style="margin-top:8px;margin-bottom:36px;font-size:48px;text-transform:uppercase"><?php echo esc_html__( 'Book a Table', 'restoiva-restaurant-and-online-food' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:html -->
<form class="rt-reserve-form" action="#" method="post">
	<select class="rt-field" name="guests" aria-label="<?php echo esc_attr__( 'Guests', 'restoiva-restaurant-and-online-food' ); ?>">
		<option><?php echo esc_html__( '1 Person', 'restoiva-restaurant-and-online-food' ); ?></option>
		<option><?php echo esc_html__( '2 People', 'restoiva-restaurant-and-online-food' ); ?></option>
		<option><?php echo esc_html__( '4 People', 'restoiva-restaurant-and-online-food' ); ?></option>
		<option><?php echo esc_html__( '6+ People', 'restoiva-restaurant-and-online-food' ); ?></option>
	</select>
	<input class="rt-field" type="date" name="date" value="2026-08-13" aria-label="<?php echo esc_attr__( 'Date', 'restoiva-restaurant-and-online-food' ); ?>">
	<input class="rt-field" type="time" name="time" value="09:00" aria-label="<?php echo esc_attr__( 'Time', 'restoiva-restaurant-and-online-food' ); ?>">
	<button class="rt-btn" type="submit"><?php echo esc_html__( 'Book Now', 'restoiva-restaurant-and-online-food' ); ?></button>
</form>
<!-- /wp:html --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:html -->
<div class="rt-footer">
	<div class="rt-footer-inner">
		<div class="rt-footer-grid">
			<div class="rt-footer-brand">
				<a class="rt-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
				<p class="rt-footer-tag"><?php echo esc_html__( 'An elegant restaurant and cafe experience with seasonal menus, warm hospitality, and unforgettable dining.', 'restoiva-restaurant-and-online-food' ); ?></p>
				<div class="rt-footer-social">
					<a href="#" aria-label="<?php echo esc_attr__( 'Facebook', 'restoiva-restaurant-and-online-food' ); ?>"><img src="<?php echo $rt_img; ?>/icon-facebook.svg" alt="" width="14" height="14"></a>
					<a href="#" aria-label="<?php echo esc_attr__( 'Twitter', 'restoiva-restaurant-and-online-food' ); ?>"><img src="<?php echo $rt_img; ?>/icon-twitter.svg" alt="" width="14" height="14"></a>
					<a href="#" aria-label="<?php echo esc_attr__( 'Instagram', 'restoiva-restaurant-and-online-food' ); ?>"><img src="<?php echo $rt_img; ?>/icon-instagram.svg" alt="" width="14" height="14"></a>
					<a href="#" aria-label="<?php echo esc_attr__( 'Pinterest', 'restoiva-restaurant-and-online-food' ); ?>"><img src="<?php echo $rt_img; ?>/icon-pinterest.svg" alt="" width="14" height="14"></a>
				</div>
			</div>
			<div class="rt-footer-col">
				<h4 class="rt-footer-title"><?php echo esc_html__( 'Working Hours', 'restoiva-restaurant-and-online-food' ); ?></h4>
				<ul class="rt-footer-hours">
					<li><span><?php echo esc_html__( 'Monday – Friday', 'restoiva-restaurant-and-online-food' ); ?></span><span>09:00 – 22:00</span></li>
					<li><span><?php echo esc_html__( 'Saturday', 'restoiva-restaurant-and-online-food' ); ?></span><span>09:00 – 01:00</span></li>
					<li><span><?php echo esc_html__( 'Sunday', 'restoiva-restaurant-and-online-food' ); ?></span><span>09:00 – 23:00</span></li>
				</ul>
				<p class="rt-hours-note">* <?php echo esc_html__( 'Happy hour 17:00 – 21:00', 'restoiva-restaurant-and-online-food' ); ?></p>
			</div>
			<div class="rt-footer-col">
				<h4 class="rt-footer-title"><?php echo esc_html__( 'Our Address', 'restoiva-restaurant-and-online-food' ); ?></h4>
				<ul class="rt-footer-contact">
					<li><img src="<?php echo $rt_img; ?>/icon-pin.svg" alt="" width="14" height="14"><?php echo esc_html__( 'Silk St, Barbican, London EC2Y 8DS, UK', 'restoiva-restaurant-and-online-food' ); ?></li>
					<li><img src="<?php echo $rt_img; ?>/icon-phone.svg" alt="" width="14" height="14"><a href="tel:+390551234567">+39 055 1234567</a></li>
					<li><img src="<?php echo $rt_img; ?>/icon-mail.svg" alt="" width="14" height="14"><a href="mailto:example@example.com">example@example.com</a></li>
				</ul>
			</div>
			<div class="rt-footer-col">
				<h4 class="rt-footer-title"><?php echo esc_html__( 'Newsletter', 'restoiva-restaurant-and-online-food' ); ?></h4>
				<p class="rt-footer-tag"><?php echo esc_html__( 'Receive the latest news from us.', 'restoiva-restaurant-and-online-food' ); ?></p>
				<form class="rt-newsletter" action="#" method="post">
					<div class="rt-newsletter-row">
						<input type="email" name="newsletter" placeholder="<?php echo esc_attr__( 'Your Email Address', 'restoiva-restaurant-and-online-food' ); ?>" aria-label="<?php echo esc_attr__( 'Email', 'restoiva-restaurant-and-online-food' ); ?>">
						<button type="submit"><?php echo esc_html__( 'Join', 'restoiva-restaurant-and-online-food' ); ?></button>
					</div>
					<label class="rt-newsletter-agree"><input type="checkbox"> <?php echo esc_html__( 'I agree to the Privacy Policy', 'restoiva-restaurant-and-online-food' ); ?></label>
				</form>
			</div>
		</div>
		<div class="rt-footer-bottom">
			<p><?php echo esc_html__( '© Copyright Restoiva WordPress Theme for Restaurant & Cafe.', 'restoiva-restaurant-and-online-food' ); ?></p>
			<p class="rt-footer-links"><a href="#"><?php echo esc_html__( 'Privacy', 'restoiva-restaurant-and-online-food' ); ?></a><a href="#"><?php echo esc_html__( 'Term of Use', 'restoiva-restaurant-and-online-food' ); ?></a><a href="#"><?php echo esc_html__( 'Policy', 'restoiva-restaurant-and-online-food' ); ?></a></p>
		</div>
	</div>
</div>
<!-- /wp:html -->
