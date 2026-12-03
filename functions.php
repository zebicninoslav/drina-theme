<?php
/**
 * Drina functions and definitions.
 *
 * Everything visual lives in theme.json. This file only wires up the few
 * things a block theme still needs from PHP.
 *
 * @package Drina
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DRINA_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports.
 */
function drina_setup() {
	load_theme_textdomain( 'drina', get_template_directory() . '/languages' );

	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'style.css', 'assets/css/blocks.css' ) );

	// WooCommerce: let the store use the theme's design tokens.
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'drina_setup' );

/**
 * Front-end styles. No JavaScript is enqueued by the theme.
 */
function drina_enqueue_assets() {
	wp_enqueue_style( 'drina-style', get_stylesheet_uri(), array(), DRINA_VERSION );
	wp_enqueue_style( 'drina-blocks', get_template_directory_uri() . '/assets/css/blocks.css', array( 'drina-style' ), DRINA_VERSION );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'drina-woocommerce', get_template_directory_uri() . '/assets/css/woocommerce.css', array( 'drina-style' ), DRINA_VERSION );
	}
}
add_action( 'wp_enqueue_scripts', 'drina_enqueue_assets' );

/**
 * Custom block styles, selectable in the editor's Styles panel.
 */
function drina_register_block_styles() {
	register_block_style(
		'core/list',
		array(
			'name'  => 'drina-checks',
			'label' => __( 'Checkmarks', 'drina' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'drina-card',
			'label' => __( 'Card', 'drina' ),
		)
	);

	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'drina-eyebrow',
			'label' => __( 'Eyebrow', 'drina' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'drina-arrow',
			'label' => __( 'Arrow link', 'drina' ),
		)
	);
}
add_action( 'init', 'drina_register_block_styles' );

/**
 * Pattern categories.
 */
function drina_register_pattern_categories() {
	register_block_pattern_category(
		'drina',
		array(
			'label'       => __( 'Drina', 'drina' ),
			'description' => __( 'Sections designed for the Drina theme.', 'drina' ),
		)
	);
	register_block_pattern_category(
		'drina-shop',
		array(
			'label'       => __( 'Drina: Shop', 'drina' ),
			'description' => __( 'Store sections that work with WooCommerce.', 'drina' ),
		)
	);
}
add_action( 'init', 'drina_register_pattern_categories' );

/**
 * Helper: URL of a bundled demo image.
 *
 * @param string $file File name inside assets/images.
 * @return string
 */
function drina_image( $file ) {
	return esc_url( get_template_directory_uri() . '/assets/images/' . $file );
}
