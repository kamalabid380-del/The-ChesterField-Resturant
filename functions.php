<?php
/**
 * Restoiva functions and definitions
 *
 * @package Restoiva
 */

if ( ! function_exists( 'restoiva_setup' ) ) :
function restoiva_setup() {
	
	if ( ! isset( $content_width ) )
		$content_width = 640; /* pixels */

	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array(
		'height'      => 240,
		'width'       => 240,
		'flex-height' => true,
	) );
	
	add_theme_support( 'custom-background', array(
		'default-color' => 'ffffff'
	) );
	
	// Add support for Block Styles.
	add_theme_support( 'wp-block-styles' );

	// Add support for full and wide align images.
	add_theme_support( 'align-wide' );
			
	// Add support for responsive embedded content.
	add_theme_support( 'responsive-embeds' );

	// Load theme stylesheet in the Site Editor / block editor canvas
	// so Custom HTML patterns (header, footer, menu, etc.) match the frontend.
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );

	add_filter( 'should_load_separate_core_block_assets', '__return_false' );

	$theme = wp_get_theme();
	if ( method_exists( $theme, 'delete_pattern_cache' ) ) {
		$theme->delete_pattern_cache();
	}
}
endif; // restoiva_setup
add_action( 'after_setup_theme', 'restoiva_setup' );

/**
 * Enqueue theme styles on the frontend and in the block editor iframe.
 *
 * Using enqueue_block_assets ensures Custom HTML header/footer/section
 * patterns receive the same layout CSS in the Site Editor as on the frontend.
 */
function restoiva_scripts() {
	wp_enqueue_style(
		'restoiva-restaurant-and-online-food-basic-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'enqueue_block_assets', 'restoiva_scripts' );

// Block Patterns.
require get_template_directory() . '/block-patterns.php';

/**
 * Info
 */
require get_theme_file_path( '/inc/admin/info.php' );
