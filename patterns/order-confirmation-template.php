<?php
/**
 * Title: Order Confirmation Template
 * Slug: restoiva-restaurant-and-online-food/order-confirmation-template
 * Categories: restoiva-restaurant-and-online-food
 *
 * @package Restoiva
 * @since 1.0.0
 */
?>
<!-- wp:group {"tagName":"main","align":"full","style":{"spacing":{"padding":{"top":"70px","bottom":"70px","left":"40px","right":"40px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"white","layout":{"type":"constrained","contentSize":"900px"}} -->
<main class="wp-block-group alignfull has-white-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:70px;padding-right:40px;padding-bottom:70px;padding-left:40px"><!-- wp:paragraph {"align":"center","className":"rt-kicker","style":{"typography":{"textTransform":"uppercase","letterSpacing":"2px","fontSize":"13px"}},"textColor":"primary"} -->
<p class="has-text-align-center rt-kicker has-primary-color has-text-color" style="font-size:13px;letter-spacing:2px;text-transform:uppercase"><?php echo esc_html__( 'Thank You', 'restoiva-restaurant-and-online-food' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"40px","textTransform":"uppercase"},"spacing":{"margin":{"top":"8px","bottom":"28px"}}},"textColor":"black","fontFamily":"merriweather"} -->
<h2 class="wp-block-heading has-text-align-center has-black-color has-text-color has-merriweather-font-family" style="margin-top:8px;margin-bottom:28px;font-size:40px;text-transform:uppercase"><?php echo esc_html__( 'Order Confirmed', 'restoiva-restaurant-and-online-food' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/order-confirmation-status {"fontSize":"large"} /-->

<!-- wp:woocommerce/order-confirmation-summary /-->

<!-- wp:woocommerce/order-confirmation-totals-wrapper {"align":"wide"} -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px","textTransform":"uppercase"}},"fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-merriweather-font-family" style="font-size:22px;text-transform:uppercase"><?php echo esc_html__( 'Order details', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/order-confirmation-totals {"lock":{"remove":true}} /-->
<!-- /wp:woocommerce/order-confirmation-totals-wrapper -->

<!-- wp:woocommerce/order-confirmation-downloads-wrapper {"align":"wide"} -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px","textTransform":"uppercase"}},"fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-merriweather-font-family" style="font-size:22px;text-transform:uppercase"><?php echo esc_html__( 'Downloads', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/order-confirmation-downloads {"lock":{"remove":true}} /-->
<!-- /wp:woocommerce/order-confirmation-downloads-wrapper -->

<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:woocommerce/order-confirmation-shipping-wrapper {"align":"wide"} -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px","textTransform":"uppercase"}},"fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-merriweather-font-family" style="font-size:22px;text-transform:uppercase"><?php echo esc_html__( 'Shipping address', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/order-confirmation-shipping-address {"lock":{"remove":true}} /-->
<!-- /wp:woocommerce/order-confirmation-shipping-wrapper --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:woocommerce/order-confirmation-billing-wrapper {"align":"wide"} -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px","textTransform":"uppercase"}},"fontFamily":"merriweather"} -->
<h3 class="wp-block-heading has-merriweather-font-family" style="font-size:22px;text-transform:uppercase"><?php echo esc_html__( 'Billing address', 'restoiva-restaurant-and-online-food' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/order-confirmation-billing-address {"lock":{"remove":true}} /-->
<!-- /wp:woocommerce/order-confirmation-billing-wrapper --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:woocommerce/order-confirmation-additional-information /--></main>
<!-- /wp:group -->
