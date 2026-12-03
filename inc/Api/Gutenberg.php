<?php
/**
 * Build Gutenberg Blocks
 *
 * @package radiushotel
 */

namespace RadiusHotel\Api;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Custom\DynamicStyles;
use RadiusHotel\Helpers\Fns;
use RadiusHotel\Setup\Enqueue;
use RadiusHotel\Traits\SingletonTraits;

/**
 * Gutenberg class
 */
class Gutenberg {
	use SingletonTraits;

	/**
	 * Register default hooks and actions for WordPress
	 *
	 * @return WordPress add_action()
	 */
	public function __construct() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}

		add_action( 'init', [ $this, 'gutenberg_init' ] );
		add_action( 'enqueue_block_assets', [ $this, 'editor_assets' ] );

	}

	/**
	 * Custom Gutenberg settings
	 * @return
	 */
	public function gutenberg_init() {
		add_theme_support( 'gutenberg', [
			// Theme supports responsive video embeds
			'responsive-embeds' => true,
			// Theme supports wide images, galleries and videos.
			'wide-images'       => true,
		] );

		add_theme_support( 'editor-color-palette', [
			[
				'name' => esc_html__( 'Primary Color', 'radiushotel' ),
				'slug' => 'radiushotel-primary',
				'color' => '#004BFF',
			],
			[
				'name' => esc_html__( 'Secondary Color', 'radiushotel' ),
				'slug' => 'radiushotel-secondary',
				'color' => '#013bc5',
			],
			[
				'name' => esc_html__( 'Yellow Color', 'radiushotel' ),
				'slug' => 'radiushotel-yellow',
				'color' => '#F9BA19',
			],
			[
				'name' => esc_html__( 'Dark gray', 'radiushotel' ),
				'slug' => 'radiushotel-dark-gray',
				'color' => '#696969',
			],
			[
				'name' => esc_html__( 'light gray', 'radiushotel' ),
				'slug' => 'radiushotel-light-gray',
				'color' => '#f8f8f7',
			],
			[
				'name' => esc_html__( 'white', 'radiushotel' ),
				'slug' => 'radiushotel-white',
				'color' => '#ffffff',
			],
		] );

		add_theme_support( 'editor-font-sizes', [
			[
				'name' => esc_html__( 'Small', 'radiushotel' ),
				'size' => 16,
				'slug' => 'small'
			],
			[
				'name' => esc_html__( 'Normal', 'radiushotel' ),
				'size' => 24,
				'slug' => 'normal'
			],
			[
				'name' => esc_html__( 'Large', 'radiushotel' ),
				'size' => 36,
				'slug' => 'large'
			],
			[
				'name' => esc_html__( 'Huge', 'radiushotel' ),
				'size' => 44,
				'slug' => 'huge'
			]
		] );
	}

	/**
	 * Load the customizer fonts and CSS variables inside the block editor,
	 * so the editor content looks the same as the front-end.
	 *
	 * @return void
	 */
	public function editor_assets() {
		if ( ! is_admin() ) {
			return;
		}

		$fonts_url = Enqueue::instance()->fonts_url();
		if ( $fonts_url ) {
			wp_enqueue_style( 'radiushotel-editor-gfonts', $fonts_url, [], null );
		}

		wp_register_style( 'radiushotel-editor-vars', false, [], null );
		wp_enqueue_style( 'radiushotel-editor-vars' );
		wp_add_inline_style( 'radiushotel-editor-vars', DynamicStyles::instance()->editor_css( $this->editor_content_width() ) );
	}

	/**
	 * Content column width (px) of the current post on the front-end.
	 * Mirrors Fns::single_content_colums() / Fns::content_columns(): the bootstrap column minus its 30px gutter.
	 *
	 * @return int
	 */
	private function editor_content_width() {
		$container = (int) radiushotel_option( 'container_width', '1280' );
		$container = max( 992, $container );
		$is_page   = 'page' === get_post_type();
		$post_id   = get_the_ID();

		$layout = $post_id ? Fns::layout_meta( $post_id, 'layout' ) : '';
		if ( empty( $layout ) || 'default' === $layout ) {
			$layout = radiushotel_option( ( $is_page ? 'page' : 'single_post' ) . '_layout', 'default' );
		}
		if ( 'default' === $layout ) {
			$layout = radiushotel_option( 'radiushotel_layout', 'right-sidebar' );
		}

		$has_sidebar = 'full-width' !== $layout && is_active_sidebar( Fns::default_sidebar( $is_page ? 'page' : 'single' ) );
		$columns     = $has_sidebar ? 8 : ( $is_page ? 12 : 10 );

		return (int) round( $container * $columns / 12 ) - 30;
	}
}
