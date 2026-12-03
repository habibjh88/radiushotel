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
 * ColorHeader class
 */
class ColorHeader extends Customizer {
	protected $section_header_color = 'radiushotel_header_color_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {

		Customize::add_section( [
			'id'          => $this->section_header_color,
			'panel'       => 'radiushotel_color_panel',
			'title'       => __( 'Header Colors', 'radiushotel' ),
			'description' => __( 'Header Color Section', 'radiushotel' ),
			'priority'    => 4
		] );

		Customize::add_controls( $this->section_header_color, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_header_color_controls', [

			'radiushotel_menu_heading1' => [
				'type'  => 'heading',
				'label' => __( 'Default Menu', 'radiushotel' ),
			],

			'radiushotel_menu_color' => [
				'type'  => 'alfa_color',
				'label' => __( 'Menu Color', 'radiushotel' ),
			],

			'radiushotel_menu_active_color' => [
				'type'  => 'alfa_color',
				'label' => __( 'Menu Hover & Active Color', 'radiushotel' ),
			],

			'radiushotel_menu_bg_color' => [
				'type'  => 'alfa_color',
				'label' => __( 'Menu Wrapper Background', 'radiushotel' ),
			],

			'radiushotel_sub_menu_bg_color' => [
				'type'  => 'alfa_color',
				'label' => __( 'Sub Menu Background Color', 'radiushotel' ),
			],

			'radiushotel_menu_heading2' => [
				'type'  => 'heading',
				'label' => __( 'Transparent Menu', 'radiushotel' ),
			],

			'radiushotel_tr_menu_color' => [
				'type'  => 'alfa_color',
				'label' => __( 'TR Menu Color', 'radiushotel' ),
			],

			'radiushotel_tr_menu_active_color' => [
				'type'  => 'alfa_color',
				'label' => __( 'TR Menu Hover & Active Color', 'radiushotel' ),
			],

			'radiushotel_menu_heading4' => [
				'type'  => 'heading',
				'label' => __( 'Others Style', 'radiushotel' ),
			],

			'radiushotel_menu_border_color' => [
				'type'  => 'alfa_color',
				'label' => __( 'Menu Border Color', 'radiushotel' ),
			],


		] );


	}

}
