<?php

namespace RadiusHotel\Setup;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Helpers\Constants;
use RadiusHotel\Options\Opt;
use RadiusHotel\Traits\SingletonTraits;

/**
 * Enqueue Class
 */
class Enqueue {

	use SingletonTraits;

	/**
	 * register default hooks and actions for WordPress
	 */
	public function __construct() {
		add_action( 'admin_enqueue_scripts', [ $this, 'radiushotel_admin_enqueue' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'register_scripts' ], 12 );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ], 888 );
	}

	/**
	 * Register all scripts
	 *
	 * @return void
	 */
	public function register_scripts() {
		wp_register_style( 'radiushotel-gfonts', $this->fonts_url(), [], Constants::get_version() );

		wp_register_script( 'radiushotel-counterup', radiushotel_get_js( 'counterup' ), [ 'jquery' ], Constants::get_version(), true );
		wp_register_script( 'radiushotel-waypoints', radiushotel_get_js( 'waypoints' ), [ 'jquery' ], Constants::get_version(), true );
		wp_register_script( 'radiushotel-parallex', radiushotel_get_js( 'parallex' ), [ 'jquery' ], Constants::get_version(), true );
		wp_register_script( 'radiushotel-appear', radiushotel_get_js( 'appear' ), [ 'jquery' ], Constants::get_version(), true );
		wp_register_script( 'radiushotel-magnific-popup', radiushotel_get_js( 'magnific-popup' ), [ 'jquery' ], Constants::get_version(), true );
		wp_register_script( 'radiushotel-nice-select', radiushotel_get_js( 'nice-select' ), [ 'jquery' ], Constants::get_version(), true );
		wp_register_script( 'radiushotel-wow', radiushotel_get_js( 'wow.min' ), [ 'jquery' ], Constants::get_version(), true );
		wp_register_script( 'radiushotel-script', radiushotel_get_js( 'scripts' ), [ 'jquery' ], Constants::get_version(), true );
	}


	/**
	 * Making google font url
	 *
	 * @return string
	 */
	public function fonts_url() {
		if ( 'off' === _x( 'on', 'Google font: on or off', 'radiushotel' ) ) {
			return '';
		}

		// Default variable.
		$subsets = '';

		$body_font = json_decode( radiushotel_option( 'radiushotel_body_typo' ), true );
		$menu_font = json_decode( radiushotel_option( 'radiushotel_menu_typo' ), true );
		$h_font    = json_decode( radiushotel_option( 'radiushotel_all_heading_typo' ), true );

		$bodyFont = $body_font['font'] ?? 'Urbanist'; // Body Font.
		$menuFont = $menu_font['font'] ?? $bodyFont; // Menu Font.
		$hFont    = $h_font['font'] ?? $body_font; // Heading Font.
		$hFontW   = $h_font['regularweight'] ?? null;

		$heading_fonts = [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ];

		foreach ( $heading_fonts as $heading ) {
			$heading_font         = json_decode( radiushotel_option( "radiushotel_heading_{$heading}_typo" ), true );
			${$heading . '_font'} = $heading_font;
			${$heading . 'Font'}  = ''; // Assign default value if not exist the value.
			if ( ! empty( $heading_font['font'] ) ) {
				${$heading . 'Font'}  = $heading_font['font'] == 'Inherit' ? $hFont : $heading_font['font'];
				${$heading . 'FontW'} = $heading_font['font'] == 'Inherit' ? $hFontW : $heading_font['regularweight'];
			}
		}

		$check_families = [];
		$font_families  = [];

		// Body Font
		$font_families[]  = $bodyFont . ':300,400,500,600,700,800,900';
		$check_families[] = $bodyFont;

		// Menu Font
		if ( ! in_array( $menuFont, $check_families ) ) {
			$font_families[]  = $menuFont . ':300,400,500,600,700,800,900';
			$check_families[] = $menuFont;
		}

		// Heading Font
		if ( ! in_array( $hFont, $check_families ) ) {
			$font_families[]  = $hFont . ':300,400,500,600,700,800,900';
			$check_families[] = $hFont;
		}

		// Check all heading fonts
		foreach ( $heading_fonts as $heading ) {
			$hDynamic = ${$heading . '_font'};
			if ( ! empty( $hDynamic['font'] ) ) {
				if ( ! in_array( ${$heading . 'Font'}, $check_families ) ) {
					$font_families[]  = ${$heading . 'Font'} . ':' . ${$heading . 'FontW'};
					$check_families[] = ${$heading . 'Font'};
				}
			}
		}

		$final_fonts = array_unique( $font_families );
		$query_args  = [
			'family'  => urlencode( implode( '|', $final_fonts ) ),
			'display' => urlencode( 'fallback' ),
		];

		$fonts_url = add_query_arg( $query_args, '//fonts.googleapis.com/css' );

		return esc_url_raw( $fonts_url );
	}

	/**
	 * Enqueue all necessary scripts and styles for the theme
	 *
	 * @return void
	 */
	public function enqueue_scripts() {
		// CSS.
		wp_enqueue_style( 'radiushotel-gfonts' );
		wp_enqueue_style( 'radiushotel-main', radiushotel_get_css( 'style', true ), [], Constants::get_version() );

		// JS.
		if ( radiushotel_option( 'radiushotel_blog_masonry' ) && ( is_home() || is_archive() ) ) {
			wp_enqueue_script( 'jquery-masonry' );
		}
		wp_enqueue_script( 'radiushotel-appear', radiushotel_get_js( 'appear' ), [ 'jquery' ], Constants::get_version(), true );
		wp_enqueue_script( 'radiushotel-wow' );
		wp_enqueue_script( 'radiushotel-script' );

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}

	/**
	 * Admin Enqueue Scripts
	 *
	 * @param $hook
	 *
	 * @return void
	 */
	public function radiushotel_admin_enqueue( $hook ) {
		if ( $hook !== 'nav-menus.php' ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'radiushotel-admin', radiushotel_get_js( 'admin' ), [ 'jquery' ], Constants::get_version(), true );
	}
}
