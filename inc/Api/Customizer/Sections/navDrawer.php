<?php
/**
 * Theme Customizer - Header
 *
 * @package radiushotel
 */

namespace RadiusHotel\Api\Customizer\Sections;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Api\Customizer;
use RadiusHotel\Helpers\Fns;
use RadiusHotel\Framework\Customize\Customize;

/**
 * Header class
 */
class navDrawer extends Customizer {
	protected $section_header = 'radiushotel_navdrawer_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_header,
			'panel'       => 'radiushotel_header_panel',
			'title'       => __( 'Nav Drawer Section', 'radiushotel' ),
			'description' => __( 'Nav Drawer Section', 'radiushotel' ),
			'priority'    => 3,
			'edit-point'  => ''
		] );
		Customize::add_controls( $this->section_header, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_nav_drawer_controls', [


			'radiushotel_offcavas_about_us' => [
				'type'    => 'switch',
				'label'   => __( 'About Us ?', 'radiushotel' ),
				'default' => 1,
				'condition' => [ 'radiushotel_top_bar' ]
			],

			'radiushotel_offcavas_phone' => [
				'type'    => 'switch',
				'label'   => __( 'Phone ?', 'radiushotel' ),
				'default' => 1,
				'condition' => [ 'radiushotel_top_bar' ]
			],

			'radiushotel_offcavas_email' => [
				'type'    => 'switch',
				'label'   => __( 'Email ?', 'radiushotel' ),
				'default' => 1,
				'condition' => [ 'radiushotel_top_bar' ]
			],

			'radiushotel_offcavas_address' => [
				'type'    => 'switch',
				'label'   => __( 'Address ?', 'radiushotel' ),
				'condition' => [ 'radiushotel_top_bar' ]
			],
		] );

	}


}
