<?php
/**
 * Theme Customizer Pannels
 *
 * @package radiushotel
 */

namespace RadiusHotel\Api\Customizer;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Traits\SingletonTraits;
use RadiusHotel\Framework\Customize\Customize;

/**
 * Pannels class
 */
class Pannels {

	use SingletonTraits;

	/**
	 * register default hooks and actions for WordPress
	 *
	 * @return
	 */
	public function __construct() {
//		$this->add_panels();
		add_action( 'init', [ $this, 'add_panels' ] );
	}

	/**
	 * Add Panels
	 *
	 * @return void
	 */
	public function add_panels() {
		Customize::add_panels(
			[
				[
					'id'          => 'radiushotel_header_panel',
					'title'       => esc_html__( 'Header', 'radiushotel' ),
					'description' => esc_html__( 'RadiusHotel Header', 'radiushotel' ),
					'priority'    => 22,
				],
				[
					'id'          => 'radiushotel_typography_panel',
					'title'       => esc_html__( 'Typography', 'radiushotel' ),
					'description' => esc_html__( 'RadiusHotel Typography', 'radiushotel' ),
					'priority'    => 24,
				],
				[
					'id'          => 'radiushotel_color_panel',
					'title'       => esc_html__( 'Colors', 'radiushotel' ),
					'description' => esc_html__( 'RadiusHotel Color Settings', 'radiushotel' ),
					'priority'    => 28,
				],
				[
					'id'          => 'radiushotel_layouts_panel',
					'title'       => esc_html__( 'Layout Settings', 'radiushotel' ),
					'description' => esc_html__( 'RadiusHotel Layout Settings', 'radiushotel' ),
					'priority'    => 34,
				],
				[
					'id'          => 'radiushotel_contact_social_panel',
					'title'       => esc_html__( 'Contact & Socials', 'radiushotel' ),
					'description' => esc_html__( 'RadiusHotel Contact & Socials', 'radiushotel' ),
					'priority'    => 24,
				],

			]
		);
	}

}
