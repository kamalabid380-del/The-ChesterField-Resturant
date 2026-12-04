<?php
/**
 * Title: Header
 * Slug: restoiva-restaurant-and-online-food/header
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
$rt_img = esc_url( get_template_directory_uri() . '/assets/images' );
?>
<!-- wp:html -->
<div class="rt-site-header">
	<div class="rt-topbar">
		<div class="rt-header-inner">
			<div class="rt-topbar-left">
				<span class="rt-topbar-item"><img src="<?php echo $rt_img; ?>/icon-pin.svg" alt="" width="14" height="14"><?php echo esc_html__( 'Silk St, Barbican, London EC2Y 8DS, UK', 'restoiva-restaurant-and-online-food' ); ?></span>
				<span class="rt-topbar-item"><img src="<?php echo $rt_img; ?>/icon-phone.svg" alt="" width="14" height="14"><?php echo esc_html__( '+1-212-555-6767', 'restoiva-restaurant-and-online-food' ); ?></span>
				<span class="rt-topbar-item"><img src="<?php echo $rt_img; ?>/icon-mail.svg" alt="" width="14" height="14"><?php echo esc_html__( 'example@example.com', 'restoiva-restaurant-and-online-food' ); ?></span>
			</div>
			<div class="rt-topbar-social">
				<span aria-label="Facebook"><img src="<?php echo $rt_img; ?>/icon-facebook.svg" alt="" width="14" height="14"></span>
				<span aria-label="Twitter"><img src="<?php echo $rt_img; ?>/icon-twitter.svg" alt="" width="14" height="14"></span>
				<span aria-label="Instagram"><img src="<?php echo $rt_img; ?>/icon-instagram.svg" alt="" width="14" height="14"></span>
				<span aria-label="Pinterest"><img src="<?php echo $rt_img; ?>/icon-pinterest.svg" alt="" width="14" height="14"></span>
			</div>
		</div>
	</div>
	<div class="rt-main-header">
		<div class="rt-header-inner">
			<a class="rt-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
			<div class="rt-header-right">
				<nav class="rt-nav" aria-label="<?php echo esc_attr__( 'Primary', 'restoiva-restaurant-and-online-food' ); ?>">
					<ul>
						<li class="is-active"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home', 'restoiva-restaurant-and-online-food' ); ?></a></li>
						<li><a href="#welcome"><?php echo esc_html__( 'About', 'restoiva-restaurant-and-online-food' ); ?></a></li>
						<li class="has-caret"><a href="#menu"><?php echo esc_html__( 'Menus', 'restoiva-restaurant-and-online-food' ); ?></a></li>
						<li><a href="#events"><?php echo esc_html__( 'Private Dining', 'restoiva-restaurant-and-online-food' ); ?></a></li>
						<li><a href="#"><?php echo esc_html__( 'Blog', 'restoiva-restaurant-and-online-food' ); ?></a></li>
						<li><a href="#"><?php echo esc_html__( 'Shop', 'restoiva-restaurant-and-online-food' ); ?></a></li>
						<li class="has-caret"><a href="#visit"><?php echo esc_html__( 'Contact', 'restoiva-restaurant-and-online-food' ); ?></a></li>
					</ul>
				</nav>
				<a class="rt-find-table" href="#book-a-table"><?php echo esc_html__( 'Find a Table', 'restoiva-restaurant-and-online-food' ); ?></a>
			</div>
		</div>
	</div>
</div>
<!-- /wp:html -->
