<?php
/**
 * Theme Customizer - Header
 *
 * @package radiushotel
 */

namespace RadiusHotel\Api\Customizer\Sections;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Api\Customizer;
use RadiusHotel\Framework\Customize\Customize;

/**
 * ColorMouse class
 */
class ColorMouse extends Customizer {

	protected $section_id = 'radiushotel_mouse_color_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_id,
			'panel'       => 'radiushotel_color_panel',
			'title'       => __( 'Mouse Colors', 'radiushotel' ),
			'description' => __( 'Mouser Color Section', 'radiushotel' ),
			'priority'    => 7
		] );

		Customize::add_controls( $this->section_id, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_mouse_color_controls', [

			'radiushotel_mouse_border_color' => [
				'type'         => 'color',
				'label'        => __( 'Border Color', 'radiushotel' ),
				'condition'   => [ 'radiushotel_creative_mouse' ]
			],

			'radiushotel_mouse_hovered_color' => [
				'type'         => 'color',
				'label'        => __( 'Hovered color', 'radiushotel' ),
				'condition'   => [ 'radiushotel_creative_mouse' ]
			],

		] );
	}

}
