<?php

namespace RadiusHotel\Core;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Helpers\Constants;
use RadiusHotel\Helpers\Fns;
use RadiusHotel\Traits\SingletonTraits;

/**
 * Sidebar Class
 */
class Sidebar {
	use SingletonTraits;

	/**
	 * register default hooks and actions for WordPress
	 * @return
	 */
	public function __construct() {
		add_action( 'widgets_init', [ $this, 'widgets_init' ] );
	}

	/**
	 * widgets init
	 *
	 * @return void
	 */
	public function widgets_init() {
		foreach ( Fns::default_sidebar() as $sidebar ) {
			$classes = $sidebar['class'] ?? '';

			register_sidebar( [
				'id'            => $sidebar['id'],
				'name'          => sprintf( esc_html_x( '%s', 'Widget Name', 'radiushotel' ), $sidebar['name'] ),
				'description'   => $sidebar['description'] ?? '',
				'before_widget' => '<section id="%1$s" class="widget ' . $classes . ' %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			] );
		}
	}
}
