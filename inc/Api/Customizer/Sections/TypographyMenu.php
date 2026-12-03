<?php
/**
 * Theme Customizer - Menu Typography
 *
 * @package radiushotel
 */

namespace RadiusHotel\Api\Customizer\Sections;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Api\Customizer;
use RadiusHotel\Framework\Customize\Customize;

/**
 * TypographyMenu class
 */
class TypographyMenu extends Customizer {

	protected $section_id = 'radiushotel_menu_typo_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_id,
			'title'       => __( 'Menu Typography', 'radiushotel' ),
			'description' => __( 'Menu Typography Section', 'radiushotel' ),
			'panel'       => 'radiushotel_typography_panel',
			'priority'    => 3
		] );

		Customize::add_controls( $this->section_id, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_menu_typo_section', [

			'radiushotel_menu_typo' => [
				'type'    => 'typography',
				'label'   => __( 'Menu Typography', 'radiushotel' ),
				'default' => json_encode(
					[
						'font'          => 'Urbanist',
						'regularweight' => '600',
						'size'          => '15',
						'lineheight'    => '22',
					]
				)
			],

		] );

	}

}
