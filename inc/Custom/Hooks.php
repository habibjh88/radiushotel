<?php

namespace RadiusHotel\Custom;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Traits\SingletonTraits;

/**
 * Hooks Class
 */
class Hooks {

	use SingletonTraits;

	/**
	 * register default hooks and actions for WordPress
	 */
	public function __construct() {
		add_action( 'init', [ __CLASS__, '__init' ] );
		add_filter( 'wp_kses_allowed_html', [ __CLASS__, 'custom_wpkses_post_tags' ], 10, 2 );
		add_action( 'wp_footer', [ __CLASS__, 'wp_footer_hook' ] );
		// Archive headings read "Politics", not "Category: Politics".
		add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
	}

	public static function __init() {
		if ( ! radiushotel_option( 'radiushotel_image_srcset' ) ) {
			add_filter( 'wp_calculate_image_srcset_meta', '__return_false' );
		}
	}

	/**
	 * Add exceptions in wp_kses_post tags.
	 *
	 * @param array $tags Allowed tags, attributes, and/or entities.
	 * @param string $context Context to judge allowed tags by. Allowed values are 'post'.
	 *
	 * @return array
	 */
	public static function custom_wpkses_post_tags( $tags, $context ) {
		if ( 'post' === $context ) {
			$tags['iframe'] = [
				'src'             => true,
				'height'          => true,
				'width'           => true,
				'frameborder'     => true,
				'allowfullscreen' => true,
			];

			$tags['svg'] = [
				'class'           => true,
				'aria-hidden'     => true,
				'aria-labelledby' => true,
				'role'            => true,
				'xmlns'           => true,
				'width'           => true,
				'height'          => true,
				'viewbox'         => true,
				'stroke'          => true,
				'fill'            => true,
			];

			$tags['g']     = [ 'fill' => true ];
			$tags['title'] = [ 'title' => true ];
			$tags['path']  = [
				'class'           => true,
				'd'               => true,
				'fill'            => true,
				'stroke-width'    => true,
				'stroke-linecap'  => true,
				'stroke-linejoin' => true,
				'fill-rule'       => true,
				'clip-rule'       => true,
				'stroke'          => true,
			];
		}

		return $tags;
	}

	/**
	 * push style in wp_footer
	 *
	 * @return void
	 */
	public static function wp_footer_hook() {
		echo '<style>.radiushotel-header-footer .site-header {opacity: 1}</style>';
	}

}
