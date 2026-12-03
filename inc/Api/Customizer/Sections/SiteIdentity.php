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
 * SiteIdentity class
 */
class SiteIdentity extends Customizer {

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_controls( 'title_tagline', $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_title_tagline_controls', [

			'radiushotel_logo' => [
				'type'         => 'image',
				'label'        => __( 'Main Logo', 'radiushotel' ),
				'description'  => __( 'Upload main logo for your site.', 'radiushotel' ),
				'button_label' => __( 'Logo', 'radiushotel' ),
			],

			'radiushotel_logo_light' => [
				'type'         => 'image',
				'label'        => __( 'Light Logo', 'radiushotel' ),
				'description'  => __( 'Upload light logo for transparent header. It should a white logo', 'radiushotel' ),
				'button_label' => __( 'Light Logo', 'radiushotel' ),
			],

			'radiushotel_logo_mobile' => [
				'type'         => 'image',
				'label'        => __( 'Mobile Logo', 'radiushotel' ),
				'description'  => __( 'Upload, if you need a different logo for mobile device..', 'radiushotel' ),
				'button_label' => __( 'Mobile Logo', 'radiushotel' ),
			],

			'radiushotel_logo_width_height' => [
				'type'      => 'text',
				'label'     => __( 'Main Logo Dimension', 'radiushotel' ),
				'description'     => __( 'Enter the width and height value separate by comma (,). Eg. 120px,45px', 'radiushotel' ),
				'transport' => '',
				'default' => 'none,42px',
			],

			'radiushotel_mobile_logo_width_height' => [
				'type'      => 'text',
				'label'     => __( 'Mobile Logo Dimension', 'radiushotel' ),
				'description'     => __( 'Enter the width and height value separate by comma (,). Eg. 120px,45px', 'radiushotel' ),
				'transport' => '',
			],

		] );

	}

}
