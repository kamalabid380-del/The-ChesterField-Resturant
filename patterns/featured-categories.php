<?php
/**
 * Title: Featured Categories
 * Slug: restoiva-restaurant-and-online-food/featured-categories
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
$rt_img = esc_url( get_template_directory_uri() . '/assets/images' );
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"70px","bottom":"70px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"black","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-black-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:70px;padding-right:40px;padding-bottom:70px;padding-left:40px"><!-- wp:paragraph {"align":"center","className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"13px"}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker has-primary-color has-text-color" style="font-size:13px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Explore the Menu', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"48px","lineHeight":"1.2","textTransform":"uppercase"},"spacing":{"margin":{"top":"8px","bottom":"40px"}}},"textColor":"white","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-merriweather-font-family" style="margin-top:8px;margin-bottom:40px;font-size:48px;line-height:1.2;text-transform:uppercase"><?php echo esc_html__( 'Choose by Category', 'restoiva-restaurant-and-online-food' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div class="rt-category-grid">
	<div class="rt-category-card">
		<img src="<?php echo $rt_img; ?>/gallery-images-1.jpg" alt="<?php echo esc_attr__( 'Starters', 'restoiva-restaurant-and-online-food' ); ?>">
		<span class="rt-category-line"></span>
		<a class="rt-category-btn" href="#"><?php echo esc_html__( 'Starters', 'restoiva-restaurant-and-online-food' ); ?></a>
	</div>
	<div class="rt-category-card">
		<img src="<?php echo $rt_img; ?>/gallery-images-3.jpg" alt="<?php echo esc_attr__( 'Mains', 'restoiva-restaurant-and-online-food' ); ?>">
		<span class="rt-category-line"></span>
		<a class="rt-category-btn" href="#"><?php echo esc_html__( 'Mains', 'restoiva-restaurant-and-online-food' ); ?></a>
	</div>
	<div class="rt-category-card">
		<img src="<?php echo $rt_img; ?>/gallery-images-4.jpg" alt="<?php echo esc_attr__( 'Drinks', 'restoiva-restaurant-and-online-food' ); ?>">
		<span class="rt-category-line"></span>
		<a class="rt-category-btn" href="#"><?php echo esc_html__( 'Drinks', 'restoiva-restaurant-and-online-food' ); ?></a>
	</div>
	<div class="rt-category-card">
		<img src="<?php echo $rt_img; ?>/gallery-images-5.jpg" alt="<?php echo esc_attr__( 'Desserts', 'restoiva-restaurant-and-online-food' ); ?>">
		<span class="rt-category-line"></span>
		<a class="rt-category-btn" href="#"><?php echo esc_html__( 'Desserts', 'restoiva-restaurant-and-online-food' ); ?></a>
	</div>
</div>
<!-- /wp:html -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"40px","lineHeight":"1.2","textTransform":"uppercase"},"spacing":{"margin":{"top":"60px","bottom":"30px"}}},"textColor":"white","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-merriweather-font-family" style="margin-top:60px;margin-bottom:30px;font-size:40px;line-height:1.2;text-transform:uppercase"><?php echo esc_html__( 'Latest Dishes', 'restoiva-restaurant-and-online-food' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":25,"query":{"perPage":"8","pages":0,"offset":0,"postType":"product","order":"asc","orderBy":"title","author":"","search":"","exclude":[],"sticky":"","inherit":false,"__woocommerceAttributes":[],"__woocommerceStockStatus":["instock","outofstock","onbackorder"]},"namespace":"woocommerce/product-query"} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"products-block-post-template","layout":{"type":"grid","columnCount":4},"__woocommerceNamespace":"woocommerce/product-query/product-template"} -->
<!-- wp:woocommerce/product-image {"imageSizing":"thumbnail","isDescendentOfQueryLoop":true} /-->

<!-- wp:post-title {"textAlign":"center","level":3,"isLink":true,"style":{"spacing":{"margin":{"bottom":"8px","top":"16px"}}},"textColor":"white","fontFamily":"merriweather","__woocommerceNamespace":"woocommerce/product-query/product-title"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"textAlign":"center","textColor":"primary"} /-->

<!-- wp:woocommerce/product-button {"textAlign":"center","isDescendentOfQueryLoop":true,"fontSize":"small"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
