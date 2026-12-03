<?php
/**
 * @author  radiushotel
 * @since   1.0.0
 * @version 1.1.0
 */

namespace RadiusHotel\Modules;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Traits\SingletonTraits;

require_once get_template_directory() . '/inc/Lib/class-tgm-plugin-activation.php'; // The parent theme's copy: a child theme does not have one.
class TgmConfig {

	use SingletonTraits;

	public $base;
	public $path;

	public function __construct() {
		$this->base = 'radiushotel';
		$this->path = get_template_directory() . '/plugin-bundle/';

		add_action( 'tgmpa_register', [ $this, 'register_required_plugins' ] );
	}

	public function register_required_plugins() {
		$plugins = [
			// Bundled
			[
				'name'     => 'RadiusHotel Core',
				'slug'     => 'radiushotel-core',
				'source'   => 'radiushotel-core.zip',
				'required' => true,
				'version'  => '1.0.0'
			],

			// Repository
			[
				'name'     => esc_html__('Breadcrumb NavXT','radiushotel'),
				'slug'     => 'breadcrumb-navxt',
				'required' => false,
			],
			[
				'name'     => esc_html__('Elementor Page Builder','radiushotel'),
				'slug'     => 'elementor',
				'required' => false,
			],
			[
				'name'     => esc_html__('WP Fluent Forms','radiushotel'),
				'slug'     => 'fluentform',
				'required' => false,
			],
			[
				'name'     => esc_html__( 'One Click Demo Import', 'radiushotel' ),
				'slug'     => 'one-click-demo-import',
				'required' => false,
			],
		];

		$config = [
			'id'           => $this->base,
			// Unique ID for hashing notices for multiple instances of TGMPA.
			'default_path' => $this->path,
			// Default absolute path to bundled plugins.
			'menu'         => $this->base . '-install-plugins',
			// Menu slug.
			'has_notices'  => true,
			// Show admin notices or not.
			'dismissable'  => true,
			// If false, a user cannot dismiss the nag message.
			'dismiss_msg'  => '',
			// If 'dismissable' is false, this message will be output at top of nag.
			'is_automatic' => false,
			// Automatically activate plugins after installation or not.
			'message'      => '',
			// Message to output right before the plugins table.
		];

		tgmpa( $plugins, $config );
	}
}
