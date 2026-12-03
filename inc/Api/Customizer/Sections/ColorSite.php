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
 * ColorSite class
 */
class ColorSite extends Customizer {
	protected $section_site_color = 'radiushotel_site_color_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_site_color,
			'panel'       => 'radiushotel_color_panel',
			'title'       => __( 'Site Colors', 'radiushotel' ),
			'description' => __( 'Site Color Section', 'radiushotel' ),
			'priority'    => 2
		] );
		Customize::add_controls( $this->section_site_color, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_site_color_controls', [

			'radiushotel_site_color1'       => [
				'type'  => 'heading',
				'label' => __( 'Site Ascent Color', 'radiushotel' ),
			],
			'radiushotel_primary_color'     => [
				'type'  => 'color',
				'label' => __( 'Primary Color', 'radiushotel' ),
			],
			'radiushotel_primary_soft'     => [
				'type'  => 'color',
				'label' => __( 'Primary Soft', 'radiushotel' ),
			],
			'radiushotel_primary_dark'     => [
				'type'  => 'color',
				'label' => __( 'Primary Dark', 'radiushotel' ),
			],
			'radiushotel_primary_light'     => [
				'type'  => 'color',
				'label' => __( 'Primary Light', 'radiushotel' ),
			],
			'radiushotel_color_separator2'  => [
				'type' => 'separator',
			],
			'radiushotel_secondary_color'   => [
				'type'  => 'color',
				'label' => __( 'Secondary Color', 'radiushotel' ),
			],
			'radiushotel_site_color2'       => [
				'type'  => 'heading',
				'label' => __( 'Others Color', 'radiushotel' ),
			],
			'radiushotel_body_bg_color'     => [
				'type'  => 'color',
				'label' => __( 'Body BG Color', 'radiushotel' ),
			],
			'radiushotel_body_color'        => [
				'type'  => 'color',
				'label' => __( 'Body Color', 'radiushotel' ),
			],
			'radiushotel_border_color'      => [
				'type'  => 'color',
				'label' => __( 'Border Color', 'radiushotel' ),
			],
			'radiushotel_title_color'       => [
				'type'  => 'color',
				'label' => __( 'Title Color', 'radiushotel' ),
			],
			'radiushotel_rating_color'      => [
				'type'  => 'color',
				'label' => __( 'Rating Color', 'radiushotel' ),
			],
			'radiushotel_button_color'      => [
				'type'  => 'color',
				'label' => __( 'Button Color', 'radiushotel' ),
			],
			'radiushotel_button_text_color' => [
				'type'  => 'color',
				'label' => __( 'Button Text Color', 'radiushotel' ),
			],
			'radiushotel_meta_color'        => [
				'type'  => 'color',
				'label' => __( 'Meta Color', 'radiushotel' ),
			],
			'radiushotel_meta_light'        => [
				'type'  => 'color',
				'label' => __( 'Meta Light', 'radiushotel' ),
			],
			'radiushotel_gray_light'      => [
				'type'  => 'color',
				'label' => __( 'Gray # 1 - Light', 'radiushotel' ),
				'default' => '#f8f8f8'
			],
			'radiushotel_gray'      => [
				'type'  => 'color',
				'label' => __( 'Gray # 2 - Slight Dark', 'radiushotel' ),
				'default' => '#d0d2d5'
			],

			'radiushotel_gray_dark'      => [
				'type'  => 'color',
				'label' => __( 'Gray # 2 - Dark', 'radiushotel' ),
				'default' => '#7a7d81'
			],
		] );


	}

}
