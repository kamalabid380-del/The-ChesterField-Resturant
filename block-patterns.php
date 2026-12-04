<?php
/**
 * Restoiva: Block Patterns
 *
 * @since Restoiva 1.0.1
 */

/**
 * Registers block patterns and categories.
 *
 * @since Restoiva 1.0.1
 *
 * @return void
 */
function restoiva_register_block_patterns() {
	$block_pattern_categories = array(
		'restoiva-restaurant-and-online-food'    => array( 'label' => __( 'restoiva-restaurant-and-online-food', 'restoiva-restaurant-and-online-food' ) ),
	);

	$block_pattern_categories = apply_filters( 'restoiva_block_pattern_categories', $block_pattern_categories );

	foreach ( $block_pattern_categories as $name => $properties ) {
		if ( ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( $name ) ) {
			register_block_pattern_category( $name, $properties );
		}
	}
}
add_action( 'init', 'restoiva_register_block_patterns', 9 );
