<?php

namespace RadiusHotel\Setup;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Traits\SingletonTraits;

/**
 * Setup Class for the theme
 */
class Setup {
	use SingletonTraits;

	/**
	 * register default hooks and actions for WordPress
	 * @return void
	 */
	public function __construct() {
		add_action( 'after_setup_theme', [ $this, 'setup' ] );
		add_action( 'after_setup_theme', [ $this, 'content_width' ], 0 );
		add_filter( 'upload_mimes', [ $this, 'radiushotel_mime_types' ], 10, 2 );
		add_filter( 'wp_handle_upload_prefilter', [ $this, 'check_svg_upload' ] );
	}

	/**
	 * Setup Theme
	 * @return void
	 */
	public function setup() {
		load_theme_textdomain( 'radiushotel', get_template_directory() . '/languages' );

		$this->add_theme_support();
		//$this->add_image_size();
	}

	/**
	 * Add Image Size
	 * @return void
	 */
	private function add_image_size() {
		$sizes = [
			'radiushotel-square' => [ 600, 600, true ],
		];

		$sizes = apply_filters( 'radiushotel_image_size', $sizes );

		foreach ( $sizes as $size => $value ) {
			add_image_size( $size, $value[0], $value[1], $value[2] );
		}
	}

	/**
	 * Add Theme Support
	 * @return void
	 */
	private function add_theme_support() {

		//Default Theme Support options better have
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'customize-selective-refresh-widgets' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'html5', [ 'comment-list', 'comment-form', 'search-form', 'gallery', 'caption' ] );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'custom-logo' );
		// Raw Addons header / footer templates render inside our header.php / footer.php.
		add_theme_support( 'raw-addons-header-footer' );
		add_theme_support( "custom-header" );
		add_theme_support( "custom-background" );

		//Add woocommerce support and woocommerce override
//		add_theme_support( 'woocommerce' );

		//Activate Post formats if you need
		add_theme_support( 'post-formats', [
			'aside',
			'gallery',
			'link',
			'image',
			'quote',
			'status',
			'video',
			'audio',
			'chat',
		] );
	}

	/**
	 * Define a max content width to allow WordPress to properly resize your images
	 *
	 * @return void
	 */
	public function content_width() {
		$GLOBALS['content_width'] = apply_filters( 'content_width', 1440 );
	}


	/**
	 * Enable svg upload.
	 * An SVG can carry scripts, so only users who may already post unfiltered HTML (administrators) can upload it.
	 *
	 * @param array $mimes
	 * @param int|\WP_User|null $user
	 *
	 * @return array
	 */
	function radiushotel_mime_types( $mimes, $user = null ) {
		if ( ! radiushotel_option( 'radiushotel_svg_enable' ) ) {
			return $mimes;
		}

		$can_upload = $user ? user_can( $user, 'unfiltered_html' ) : current_user_can( 'unfiltered_html' );
		if ( $can_upload ) {
			$mimes['svg'] = 'image/svg+xml';
		}

		return $mimes;
	}

	/**
	 * Reject SVG files that contain scripts, event handlers, external entities or embedded HTML.
	 *
	 * @param array $file Upload data from $_FILES.
	 *
	 * @return array
	 */
	public function check_svg_upload( $file ) {
		$ext = strtolower( pathinfo( $file['name'] ?? '', PATHINFO_EXTENSION ) );
		if ( 'svg' !== $ext && 'svgz' !== $ext ) {
			return $file;
		}

		if ( 'svgz' === $ext ) {
			$file['error'] = __( 'Compressed SVG (.svgz) files are not allowed.', 'radiushotel' );

			return $file;
		}

		$content = ! empty( $file['tmp_name'] ) && is_readable( $file['tmp_name'] ) ? file_get_contents( $file['tmp_name'] ) : false; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( false === $content ) {
			$file['error'] = __( 'The SVG file could not be read.', 'radiushotel' );

			return $file;
		}

		$unsafe = [
			'/<\s*script/i',                          // Script elements.
			'/\son[a-z]+\s*=/i',                      // Event handlers: onload=, onclick=...
			'/(href|src)\s*=\s*["\']?\s*(javascript|vbscript|data:text\/html)/i',
			'/javascript\s*:/i',
			'/<\s*(foreignObject|iframe|embed|object|meta|link)\b/i',
			'/<!ENTITY/i',                              // Entity declarations (XXE).
			'/<!DOCTYPE[^>]*\[/i',                       // DOCTYPE with an internal subset.
			'/<\?xml-stylesheet/i',
		];
		foreach ( $unsafe as $pattern ) {
			if ( preg_match( $pattern, $content ) ) {
				$file['error'] = __( 'This SVG contains scripts or other unsafe code and was not uploaded.', 'radiushotel' );

				return $file;
			}
		}

		return $file;
	}

}
