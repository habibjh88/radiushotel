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
 * HeaderTopbar class
 */
class Topbar extends Customizer {
	protected $section_topbar = 'radiushotel_top_bar_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_topbar,
			'panel'       => 'radiushotel_header_panel',
			'title'       => __( 'Topbar Section', 'radiushotel' ),
			'description' => __( 'Top Bar Section', 'radiushotel' ),
			'priority'    => 2
		] );

		Customize::add_controls( $this->section_topbar, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_top_bar_controls', [

			'radiushotel_top_bar' => [
				'type'      => 'switch',
				'label'     => __( 'Topbar Visibility', 'radiushotel' ),
				'default'   => 0,
				'edit-link' => '.topbar-row',
			],
			'radiushotel_topbar_address' => [
				'type'    => 'switch',
				'label'   => __( 'Topbar Address ?', 'radiushotel' ),
				'default' => 1,
				'condition' => [ 'radiushotel_top_bar' ]
			],
			'radiushotel_topbar_phone' => [
				'type'    => 'switch',
				'label'   => __( 'Topbar Phone ?', 'radiushotel' ),
				'default' => 1,
				'condition' => [ 'radiushotel_top_bar' ]
			],
			'radiushotel_topbar_email' => [
				'type'    => 'switch',
				'label'   => __( 'Topbar Email ?', 'radiushotel' ),
				'default' => 1,
				'condition' => [ 'radiushotel_top_bar' ]
			],

		] );

	}

}
