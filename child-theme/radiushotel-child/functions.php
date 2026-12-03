<?php
/**
 * RadiusHotel Child functions.
 *
 * RadiusHotel loads first; add your own PHP below. Template files copied into this folder
 * with the same path (e.g. template-parts/blog/content.php) replace the parent's copy.
 *
 * @package radiushotel-child
 */

defined( 'ABSPATH' ) || exit;

/**
 * The child stylesheet, after RadiusHotel's own CSS (priority 888) and the Customizer colours (999).
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$file = get_stylesheet_directory() . '/style.css';
		wp_enqueue_style(
			'radiushotel-child',
			get_stylesheet_uri(),
			[ 'radiushotel-main' ],
			file_exists( $file ) ? (string) filemtime( $file ) : wp_get_theme()->get( 'Version' )
		);
	},
	1000
);

/**
 * Translations for strings you add in the child theme: languages/radiushotel-child-{locale}.mo
 */
add_action(
	'after_setup_theme',
	function () {
		load_child_theme_textdomain( 'radiushotel-child', get_stylesheet_directory() . '/languages' );
	}
);

/*
 * Examples (remove the comment marks to use them).
 *
 * Show something below the site header on every page:
 *
 * add_action( 'radiushotel_after_header', function () {
 *     echo '<div class="container">Hello from the child theme</div>';
 * } );
 */
