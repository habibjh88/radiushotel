<?php
/**
 * Theme Customizer - Dark mode
 *
 * @package radiushotel
 */

namespace RadiusHotel\Api\Customizer\Sections;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Api\Customizer;
use RadiusHotel\Framework\Customize\Customize;

/**
 * ColorDark class: the default colour scheme, the header switcher and the dark palette.
 */
class ColorDark extends Customizer {
	protected $section_dark = 'radiushotel_dark_mode_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_dark,
			'panel'       => 'radiushotel_color_panel',
			'title'       => __( 'Dark Mode', 'radiushotel' ),
			'description' => __( 'Let readers switch between light and dark, and choose the colours of the dark version.', 'radiushotel' ),
			'priority'    => 3,
		] );
		Customize::add_controls( $this->section_dark, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_dark_mode_controls', [

			'radiushotel_color_scheme'      => [
				'type'        => 'select',
				'label'       => __( 'Default Colour Scheme', 'radiushotel' ),
				'description' => __( 'What a first-time reader sees. A reader who uses the switcher keeps their choice.', 'radiushotel' ),
				'default'     => 'light',
				'choices'     => [
					'light' => esc_html__( 'Light', 'radiushotel' ),
					'dark'  => esc_html__( 'Dark', 'radiushotel' ),
					'auto'  => esc_html__( 'Follow the device setting', 'radiushotel' ),
				],
			],
			'radiushotel_scheme_switch'     => [
				'type'        => 'switch',
				'label'       => __( 'Light / Dark Switcher', 'radiushotel' ),
				'description' => __( 'Shows a switch in the theme header. Elementor headers use the "Dark Mode Switch" widget.', 'radiushotel' ),
				'default'     => 1,
			],

			'radiushotel_dark_heading'      => [
				'type'  => 'heading',
				'label' => __( 'Dark Palette', 'radiushotel' ),
			],
			'radiushotel_dark_bg'           => [
				'type'    => 'color',
				'label'   => __( 'Page Background', 'radiushotel' ),
				'default' => '#0F1115',
			],
			'radiushotel_dark_surface'      => [
				'type'        => 'color',
				'label'       => __( 'Surfaces', 'radiushotel' ),
				'description' => __( 'Cards, menus, the search bar and other panels.', 'radiushotel' ),
				'default'     => '#171A20',
			],
			'radiushotel_dark_surface_alt'  => [
				'type'        => 'color',
				'label'       => __( 'Light Grey Areas', 'radiushotel' ),
				'description' => __( 'What is light grey in the light version: code blocks, tinted boxes.', 'radiushotel' ),
				'default'     => '#1F232A',
			],
			'radiushotel_dark_title'        => [
				'type'    => 'color',
				'label'   => __( 'Titles', 'radiushotel' ),
				'default' => '#F3F4F6',
			],
			'radiushotel_dark_text'         => [
				'type'    => 'color',
				'label'   => __( 'Body Text', 'radiushotel' ),
				'default' => '#C4C8CF',
			],
			'radiushotel_dark_meta'         => [
				'type'    => 'color',
				'label'   => __( 'Meta Text', 'radiushotel' ),
				'default' => '#8D939D',
			],
			'radiushotel_dark_border'       => [
				'type'    => 'color',
				'label'   => __( 'Borders', 'radiushotel' ),
				'default' => '#2B3038',
			],
		] );
	}
}
