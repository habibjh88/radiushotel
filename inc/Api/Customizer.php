<?php
/**
 * Theme Customizer
 *
 * @package radiushotel
 */

namespace RadiusHotel\Api;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Api\Customizer\Pannels;
use RadiusHotel\Traits\SingletonTraits;

/**
 * Customizer class
 */
class Customizer {

	use SingletonTraits;

	public $customizeClasses;
	public static $default_value = [];
	public static $choices = [];
	public $namespace = 'RadiusHotel\\Api\\Customizer\\Sections\\';

	/**
	 * register default hooks and actions for WordPress
	 *
	 * @return
	 */
	public function __construct() {
		new Pannels();
		add_action( 'init', [ $this, 'register_controls' ] );
		add_action( 'init', [ $this, 'get_controls_default_value' ] );
		add_action( 'init', [ $this, 'add_controls' ], 0 );
	}

	/**
	 * Add customize controls
	 *
	 * @return string[]
	 */
	public function add_controls() {
		$this->customizeClasses = [
			'General',
			'SiteIdentity',
			'Header',
			'Topbar',
			'navDrawer',
			'Banner',
			'TypographyBody',
			'TypographyHeading',
			'TypographyMenu',
			'Blog',
			'BlogSingle',
			'Contact',
			'Socials',
			'ColorSite',
			'ColorDark',
			'ColorTopbar',
			'ColorHeader',
			'ColorBanner',
			'ColorMouse',
			'ColorFooter',
			'Labels',
			'LayoutsPage',
			'LayoutsBlogs',
			'LayoutsSingle',
			'LayoutsError',
			'Footer',
			'Error',
//			'ZControllerExample',
		];

		if ( class_exists( 'WooCommerce' ) ) {
			$this->customizeClasses[] = 'LayoutsWooSingle';
			$this->customizeClasses[] = 'LayoutsWooArchive';
		}
	}

	/**
	 * Register all controls dynamically
	 *
	 * @param string $section_general
	 */
	public function register_controls() {

		foreach ( $this->customizeClasses as $class ) {
			$full_class = $this->namespace . $class;
			if ( class_exists( $full_class ) ) {
				$control = new $full_class();
				if ( method_exists( $control, 'register' ) ) {
					$control->register();
				}
			}
		}
	}

	/**
	 * Get controls default value
	 *
	 * @return void
	 */

	public function get_controls_default_value() {
		foreach ( $this->customizeClasses as $class ) {
			$full_class = $this->namespace . $class;
			if ( class_exists( $full_class ) ) {
				$control = new $full_class();
				if ( method_exists( $control, 'get_controls' ) ) {
					$controls = $control->get_controls();
					foreach ( $controls as $id => $control ) {
						self::$default_value[ $id ] = $control['default'] ?? '';
						if ( ! empty( $control['choices'] ) && is_array( $control['choices'] ) ) {
							self::$choices[ $id ] = array_map( 'strval', array_keys( $control['choices'] ) );
						}
					}
				}
			}
		}
	}


}
