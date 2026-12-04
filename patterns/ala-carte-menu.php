<?php
/**
 * Title: A La Carte Menu
 * Slug: restoiva-restaurant-and-online-food/ala-carte-menu
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
$rt_img = esc_url( get_template_directory_uri() . '/assets/images' );

$rt_item = static function( $image, $name, $desc, $price, $tag = '' ) {
	$tag_html = $tag ? '<span class="rt-menu-tag">' . esc_html( $tag ) . '</span>' : '';
	return '<div class="rt-menu-item"><img src="' . esc_url( $image ) . '" alt="' . esc_attr( $name ) . '" /><div class="rt-menu-body"><div class="rt-menu-top"><span class="rt-menu-name">' . esc_html( $name ) . '</span>' . $tag_html . '<span class="rt-menu-dots"></span><span class="rt-menu-price">' . esc_html( $price ) . '</span></div><p class="rt-menu-desc">' . esc_html( $desc ) . '</p></div></div>';
};
?>
<!-- wp:group {"align":"full","anchor":"menu","style":{"spacing":{"padding":{"top":"90px","bottom":"90px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"white","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-white-background-color has-background" id="menu" style="margin-top:0;margin-bottom:0;padding-top:90px;padding-right:40px;padding-bottom:90px;padding-left:40px"><!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"52px","fontStyle":"italic","fontWeight":"500"},"spacing":{"margin":{"bottom":"8px"}}},"textColor":"primary","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-text-align-center has-primary-color has-text-color has-merriweather-font-family" style="margin-bottom:8px;font-size:52px;font-style:italic;font-weight:500"><?php echo esc_html__( 'À la Carte', 'restoiva-restaurant-and-online-food' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"50px"}},"typography":{"fontSize":"18px"}},"textColor":"primary"} -->
<p class="has-text-align-center has-primary-color has-text-color" style="margin-bottom:50px;font-size:18px">✦</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"40px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"48%"} -->
<div class="wp-block-column" style="flex-basis:48%"><!-- wp:paragraph {"align":"center","className":"rt-kicker rt-kicker-line","style":{"typography":{"fontSize":"12px","letterSpacing":"2px","textTransform":"uppercase"}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker rt-kicker-line has-primary-color has-text-color" style="font-size:12px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Best Drinks', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"26px","textTransform":"uppercase","letterSpacing":"1px"},"spacing":{"margin":{"bottom":"28px"}}},"textColor":"black","fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-text-align-center has-black-color has-text-color has-merriweather-font-family" style="margin-bottom:28px;font-size:26px;letter-spacing:1px;text-transform:uppercase"><?php echo esc_html__( 'Coffees & Teas', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:html -->
<?php
echo $rt_item( $rt_img . '/gallery-images-1.jpg', __( 'Marbled Iced Latte', 'restoiva-restaurant-and-online-food' ), __( 'Condensed Milk, Ice cubes, Espresso.', 'restoiva-restaurant-and-online-food' ), '$3.65', __( 'Seasonal', 'restoiva-restaurant-and-online-food' ) );
echo $rt_item( $rt_img . '/gallery-images-3.jpg', __( 'Hot Vanilla Latte', 'restoiva-restaurant-and-online-food' ), __( 'Vanilla, Steamed Milk, Espresso.', 'restoiva-restaurant-and-online-food' ), '$3.25' );
echo $rt_item( $rt_img . '/gallery-images-4.jpg', __( 'Almondmilk Latte', 'restoiva-restaurant-and-online-food' ), __( 'Almondmilk, Espresso, Light Foam.', 'restoiva-restaurant-and-online-food' ), '$4.25', __( 'New', 'restoiva-restaurant-and-online-food' ) );
echo $rt_item( $rt_img . '/gallery-images-5.jpg', __( 'Cappuccino', 'restoiva-restaurant-and-online-food' ), __( 'Espresso, Steamed Milk, Foam.', 'restoiva-restaurant-and-online-food' ), '$3.65' );
echo $rt_item( $rt_img . '/gallery-images-2.jpg', __( 'Double Shot Espresso', 'restoiva-restaurant-and-online-food' ), __( 'Rich double espresso shot.', 'restoiva-restaurant-and-online-food' ), '$2.25' );
echo $rt_item( $rt_img . '/about-us-2.jpg', __( 'Black Tea with Milk', 'restoiva-restaurant-and-online-food' ), __( 'Black tea, Warm milk, Honey.', 'restoiva-restaurant-and-online-food' ), '$2.55' );
?>
<!-- /wp:html --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"4%"} -->
<div class="wp-block-column" style="flex-basis:4%"><!-- wp:html -->
<div class="rt-menu-divider"></div>
<!-- /wp:html --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"48%"} -->
<div class="wp-block-column" style="flex-basis:48%"><!-- wp:paragraph {"align":"center","className":"rt-kicker rt-kicker-line","style":{"typography":{"fontSize":"12px","letterSpacing":"2px","textTransform":"uppercase"}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker rt-kicker-line has-primary-color has-text-color" style="font-size:12px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Delicious Food', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontSize":"26px","textTransform":"uppercase","letterSpacing":"1px"},"spacing":{"margin":{"bottom":"28px"}}},"textColor":"black","fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-text-align-center has-black-color has-text-color has-merriweather-font-family" style="margin-bottom:28px;font-size:26px;letter-spacing:1px;text-transform:uppercase"><?php echo esc_html__( 'Bakery & Lunch', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:html -->
<?php
echo $rt_item( $rt_img . '/about-us-1.jpg', __( 'Breakfast Sandwich', 'restoiva-restaurant-and-online-food' ), __( 'Egg, Cheese, Toasted bun.', 'restoiva-restaurant-and-online-food' ), '$4.25' );
echo $rt_item( $rt_img . '/hot-deals-2.jpg', __( 'Croissant Bun', 'restoiva-restaurant-and-online-food' ), __( 'Butter croissant, Light glaze.', 'restoiva-restaurant-and-online-food' ), '$3.75' );
echo $rt_item( $rt_img . '/hot-deals-3.jpg', __( 'Sausage Sandwich', 'restoiva-restaurant-and-online-food' ), __( 'Sausage, Herbs, Fresh bread.', 'restoiva-restaurant-and-online-food' ), '$4.25' );
echo $rt_item( $rt_img . '/phylo01.jpg', __( 'Iced Lemon Pound Cake', 'restoiva-restaurant-and-online-food' ), __( 'Lemon cake, Icing sugar.', 'restoiva-restaurant-and-online-food' ), '$2.45', __( 'New', 'restoiva-restaurant-and-online-food' ) );
echo $rt_item( $rt_img . '/gallery-images-3.jpg', __( 'Chilli Turkey Sandwich', 'restoiva-restaurant-and-online-food' ), __( 'Turkey, Chilli, Garden greens.', 'restoiva-restaurant-and-online-food' ), '$4.75' );
echo $rt_item( $rt_img . '/gallery-images-5.jpg', __( 'Blueberry Waffles', 'restoiva-restaurant-and-online-food' ), __( 'Waffles, Blueberries, Maple.', 'restoiva-restaurant-and-online-food' ), '$4.95' );
?>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"48px"}}}} -->
<div class="wp-block-buttons" style="margin-top:48px"><!-- wp:button {"backgroundColor":"primary","textColor":"white","style":{"border":{"radius":"0px"},"spacing":{"padding":{"left":"32px","right":"32px","top":"14px","bottom":"14px"}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-white-color has-primary-background-color has-text-color has-background wp-element-button" href="#" style="border-radius:0px;padding-top:14px;padding-right:32px;padding-bottom:14px;padding-left:32px"><?php echo esc_html__( 'Online Order', 'restoiva-restaurant-and-online-food' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
