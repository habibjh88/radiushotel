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
 * ColorFooter class
 */
class ColorFooter extends Customizer {
	protected $section_footer_color = 'radiushotel_footer_color_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_footer_color,
			'panel'       => 'radiushotel_color_panel',
			'title'       => __( 'Footer Colors', 'radiushotel' ),
			'description' => __( 'Footer Color Section', 'radiushotel' ),
			'priority'    => 8
		] );

		Customize::add_controls( $this->section_footer_color, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_footer_color_controls', [
			'radiushotel_footer_color1'           => [
				'type'  => 'heading',
				'label' => __( 'Main Footer', 'radiushotel' ),
			],
			'radiushotel_footer_bg'               => [
				'type'  => 'color',
				'label' => __( 'Footer Background', 'radiushotel' ),
			],
			'radiushotel_footer_text_color'             => [
				'type'  => 'color',
				'label' => __( 'Footer Text', 'radiushotel' ),
			],
			'radiushotel_footer_link_color'             => [
				'type'  => 'color',
				'label' => __( 'Footer Link', 'radiushotel' ),
			],
			'radiushotel_footer_link_hover_color'       => [
				'type'  => 'color',
				'label' => __( 'Footer Link - Hover', 'radiushotel' ),
			],
			'radiushotel_footer_widget_title_color'     => [
				'type'  => 'color',
				'label' => __( 'Widget Title', 'radiushotel' ),
			],
			'radiushotel_footer_input_border_color'     => [
				'type'  => 'color',
				'label' => __( 'Input/List/Table Border Color', 'radiushotel' ),
			],
			'radiushotel_footer_copyright_color1' => [
				'type'  => 'heading',
				'label' => __( 'Copyright Area', 'radiushotel' ),
			],
			'radiushotel_copyright_bg'            => [
				'type'  => 'color',
				'label' => __( 'Copyright Background', 'radiushotel' ),
			],
			'radiushotel_copyright_text_color'          => [
				'type'  => 'color',
				'label' => __( 'Copyright Text', 'radiushotel' ),
			],
			'radiushotel_copyright_link_color'          => [
				'type'  => 'color',
				'label' => __( 'Copyright Link', 'radiushotel' ),
			],
			'radiushotel_copyright_link_hover_color'    => [
				'type'  => 'color',
				'label' => __( 'Copyright Link - Hover', 'radiushotel' ),
			],
		] );


	}

}
