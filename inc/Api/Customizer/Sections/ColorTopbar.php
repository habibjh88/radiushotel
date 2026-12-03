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
 * ColorTopbar class
 */
class ColorTopbar extends Customizer {
	protected $section_topbar_color = 'radiushotel_top_bar_color_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_topbar_color,
			'panel'       => 'radiushotel_color_panel',
			'title'       => __( 'Top Bar Colors', 'radiushotel' ),
			'description' => __( 'Top Bar Color Section', 'radiushotel' ),
			'priority'    => 3
		] );

		Customize::add_controls( $this->section_topbar_color, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_header_color_controls', [


			'radiushotel_topbar_color' => [
				'type'  => 'alfa_color',
				'label' => __( 'Topbar Color', 'radiushotel' ),
			],

			'radiushotel_topbar_active_color' => [
				'type'  => 'alfa_color',
				'label' => __( 'Hover Color', 'radiushotel' ),
			],

			'radiushotel_topbar_bg_color' => [
				'type'  => 'alfa_color',
				'label' => __( 'Topbar Background', 'radiushotel' ),
			],


		] );


	}

}
