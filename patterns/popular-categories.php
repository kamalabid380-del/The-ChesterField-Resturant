<?php
/**
 * Title: Popular Categories
 * Slug: restoiva-restaurant-and-online-food/popular-categories
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
$rt_img = esc_url( get_template_directory_uri() . '/assets/images' );
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"70px","bottom":"70px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"black","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-black-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:70px;padding-right:40px;padding-bottom:70px;padding-left:40px"><!-- wp:paragraph {"align":"center","className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"13px"}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker has-primary-color has-text-color" style="font-size:13px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Welcome to Restoiva Tea House', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"48px","lineHeight":"1.2","textTransform":"uppercase"},"spacing":{"margin":{"top":"8px","bottom":"40px"}}},"textColor":"white","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-merriweather-font-family" style="margin-top:8px;margin-bottom:40px;font-size:48px;line-height:1.2;text-transform:uppercase"><?php echo esc_html__( 'Come Experience The Taste of', 'restoiva-restaurant-and-online-food' ); ?> <em class="rt-script"><?php echo esc_html__( 'Joy', 'restoiva-restaurant-and-online-food' ); ?></em></h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div class="rt-category-grid">
	<div class="rt-category-card">
		<img src="<?php echo $rt_img; ?>/gallery-images-1.jpg" alt="<?php echo esc_attr__( 'Tea and drinks', 'restoiva-restaurant-and-online-food' ); ?>">
		<span class="rt-category-line"></span>
		<a class="rt-category-btn" href="#menu"><?php echo esc_html__( 'Tea & Drinks', 'restoiva-restaurant-and-online-food' ); ?></a>
	</div>
	<div class="rt-category-card">
		<img src="<?php echo $rt_img; ?>/gallery-images-2.jpg" alt="<?php echo esc_attr__( 'Afternoon tea', 'restoiva-restaurant-and-online-food' ); ?>">
		<span class="rt-category-line"></span>
		<a class="rt-category-btn" href="#menu"><?php echo esc_html__( 'Afternoon Tea', 'restoiva-restaurant-and-online-food' ); ?></a>
	</div>
	<div class="rt-category-card">
		<img src="<?php echo $rt_img; ?>/gallery-images-3.jpg" alt="<?php echo esc_attr__( 'Special drinks', 'restoiva-restaurant-and-online-food' ); ?>">
		<span class="rt-category-line"></span>
		<a class="rt-category-btn" href="#menu"><?php echo esc_html__( 'Special Drinks', 'restoiva-restaurant-and-online-food' ); ?></a>
	</div>
	<div class="rt-category-card">
		<img src="<?php echo $rt_img; ?>/gallery-images-6.jpg" alt="<?php echo esc_attr__( 'Desserts', 'restoiva-restaurant-and-online-food' ); ?>">
		<span class="rt-category-line"></span>
		<a class="rt-category-btn" href="#menu"><?php echo esc_html__( 'Desserts', 'restoiva-restaurant-and-online-food' ); ?></a>
	</div>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->
