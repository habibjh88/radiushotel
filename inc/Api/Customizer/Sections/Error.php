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
 * Error class
 */
class Error extends Customizer {
	protected $section_labels = 'radiushotel_error_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_labels,
			'title'       => __( 'Error Page', 'radiushotel' ),
			'description' => __( 'Error section.', 'radiushotel' ),
			'priority'    => 39
		] );
		Customize::add_controls( $this->section_labels, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_labels_controls', [

			'radiushotel_error_image' => [
				'type'         => 'image',
				'label'        => __( 'Error Image', 'radiushotel' ),
				'description'  => __( 'Upload error image for your site.', 'radiushotel' ),
				'button_label' => __( 'Error image', 'radiushotel' ),
			],

			'radiushotel_error_heading' => [
				'type'        => 'text',
				'label'       => __( 'Error Heading', 'radiushotel' ),
				'default'     => __( 'Oops, something went wrong.', 'radiushotel' ),
			],

			'radiushotel_error_text' => [
				'type'        => 'text',
				'label'       => __( 'Error Text', 'radiushotel' ),
				'default'     => __( 'Sorry! This Page Is Not Available!', 'radiushotel' ),
			],

			'radiushotel_error_button_text' => [
				'type'        => 'text',
				'label'       => __( 'Error Button Text', 'radiushotel' ),
				'default'     => __( 'Back To Home Page', 'radiushotel' ),
			],

		] );
	}


}
