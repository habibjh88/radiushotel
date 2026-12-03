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
use RadiusHotel\Traits\LayoutControlsTraits;

/**
 * LayoutsWooArchive class
 */
class LayoutsWooArchive extends Customizer {

	use LayoutControlsTraits;

	protected $section_woocommerce_archive_layout = 'radiushotel_woocommerce_archive_layout_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'    => $this->section_woocommerce_archive_layout,
			'title' => __( 'Woocommerce Archive', 'radiushotel' ),
			'panel' => 'radiushotel_layouts_panel',
		] );
		Customize::add_controls( $this->section_woocommerce_archive_layout, $this->get_controls() );
	}

	public function get_controls() {
		return $this->get_layout_controls( 'woo_archive' );
	}

}
