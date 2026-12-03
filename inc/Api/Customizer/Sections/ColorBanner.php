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
 * ColorBanner class
 */
class ColorBanner extends Customizer {

	protected $section_banner_color = 'radiushotel_banner_color_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_banner_color,
			'panel'       => 'radiushotel_color_panel',
			'title'       => __( 'Banner / Breadcrumb Colors', 'radiushotel' ),
			'description' => __( 'Banner Color Section', 'radiushotel' ),
			'priority'    => 6
		] );

		Customize::add_controls( $this->section_banner_color, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_banner_color_controls', [

			'radiushotel_banner_color' => [
				'type'         => 'color',
				'label'        => __( 'Banner Background Color', 'radiushotel' ),
			],

			'radiushotel_banner_overlay' => [
				'type'         => 'color',
				'label'        => __( 'Banner Overlay Color', 'radiushotel' ),
			],

			'radiushotel_banner_hr' => [
				'type'         => 'separator',
			],

			'radiushotel_breadcrumb_color' => [
				'type'    => 'color',
				'label'   => __( 'Link Color', 'radiushotel' ),
			],

			'radiushotel_breadcrumb_hover' => [
				'type'    => 'color',
				'label'   => __( 'Link Hover Color', 'radiushotel' ),
			],

			'radiushotel_breadcrumb_active' => [
				'type'    => 'color',
				'label'   => __( 'Link Active Color', 'radiushotel' ),
			],

			'radiushotel_breadcrumb_title_color' => [
				'type'    => 'color',
				'label'   => __( 'Title Color', 'radiushotel' ),
			],

		] );
	}

}
