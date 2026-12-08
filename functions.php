<?php
/**
 * Theme functions and definitions.
 *
 * @package Plinth
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PLINTH_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Set up theme support and menus.
 */
function plinth_setup() {
	load_theme_textdomain( 'plinth', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'plinth' ),
			'footer'  => __( 'Footer Menu', 'plinth' ),
		)
	);
}
add_action( 'after_setup_theme', 'plinth_setup' );

/**
 * Load styles and scripts.
 */
function plinth_assets() {
	wp_enqueue_style( 'plinth-style', get_stylesheet_uri(), array(), PLINTH_VERSION );
}
add_action( 'wp_enqueue_scripts', 'plinth_assets' );
