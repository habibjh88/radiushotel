<?php

namespace RadiusHotel\Options;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Api\Customizer;
use RadiusHotel\Traits\SingletonTraits;

/**
 * Options class
 * Store all data though of this class
 */
class Opt {

	use SingletonTraits;

	// Sitewide static variables
	public static $options = null;
	public static $layout = null;
	public static $sidebar = null;
	public static $header_style = null;

	public static $nav_drawer_style = null;
	public static $topbar_style = null;
	public static $footer_style = null;
	public static $footer_schema = null;
	public static $banner_style = null;
	public static $has_banner = null;
	public static $has_breadcrumb = null;
	public static $breadcrumb_title = null;
	public static $banner_image = '';
	public static $banner_color;
	public static $banner_height = '';
	public static $header_width = null;
	public static $menu_alignment = null;
	public static $padding_top = null;
	public static $padding_bottom = null;
	public static $has_tr_header;
	public static $has_top_bar;
	public static $single_style;
	public static $pagebgimg;
	public static $pagebgcolor;

	/**
	 * Class Constructor
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'set_options' ], 99999 );
		add_action( 'customize_preview_init', [ $this, 'set_options' ] );
		add_action( 'load-customize.php', [ $this, 'reset_options' ] );
	}

	/**
	 * Set Options Data
	 *
	 * @return void
	 */
	public function set_options() {
		$newData  = [];
		$defaults = Customizer::$default_value;
		foreach ( $defaults as $key => $dValue ) {
			$newData[ $key ] = get_theme_mod( $key, $dValue );
		}

		// Demo links (e.g. ?radiushotel_header_style=3) may switch a style or layout option,
		// but only to one of that control's own choices. Free text, colors and switches never come from the URL.
		foreach ( self::url_options() as $key ) {
			if ( ! isset( $_GET[ $key ], Customizer::$choices[ $key ] ) || ! is_string( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				continue;
			}
			$value = sanitize_text_field( wp_unslash( $_GET[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( in_array( $value, Customizer::$choices[ $key ], true ) ) {
				$newData[ $key ] = $value;
			}
		}

		self::$options = $newData;
	}

	/**
	 * Option keys that a URL query string may override: style and layout choices only.
	 *
	 * @return string[]
	 */
	public static function url_options() {
		$keys = array_filter(
			array_keys( Customizer::$choices ),
			function ( $key ) {
				return (bool) preg_match( '/_(style|layout)$/', $key );
			}
		);

		return apply_filters( 'radiushotel_url_options', array_values( $keys ) );
	}

	/**
	 * Reset all Customizer options to their defaults.
	 * Runs only on customize.php, for users who can edit theme options, with a valid nonce.
	 *
	 * @return void
	 */
	public function reset_options() {
		if ( empty( $_GET['reset_theme_mod'] ) || ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}

		check_admin_referer( 'radiushotel_reset_customize' );

		foreach ( array_keys( Customizer::$default_value ) as $key ) {
			remove_theme_mod( $key );
		}

		wp_safe_redirect( admin_url( 'customize.php' ) );
		exit;
	}

}

