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
 * Contact class
 */
class Contact extends Customizer {
	protected $section_contact = 'radiushotel_contact_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_contact,
			'panel'       => 'radiushotel_contact_social_panel',
			'title'       => __( 'Contact Information', 'radiushotel' ),
			'description' => __( 'Contact Address Section', 'radiushotel' ),
			'priority'    => 1
		] );
		Customize::add_controls( $this->section_contact, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_contact_controls', [

			'radiushotel_phone' => [
				'type'  => 'text',
				'label' => __( 'Phone', 'radiushotel' ),
			],

			'radiushotel_email' => [
				'type'  => 'text',
				'label' => __( 'Email', 'radiushotel' ),
			],

			'radiushotel_website' => [
				'type'  => 'text',
				'label' => __( 'Website', 'radiushotel' ),
			],

			'radiushotel_contact_address' => [
				'type'        => 'textarea',
				'label'       => __( 'Address', 'radiushotel' ),
				'description' => __( 'Enter company address here.', 'radiushotel' ),
			],

			'radiushotel_about_us' => [
				'type'        => 'textarea',
				'label'       => __( 'About Us Content', 'radiushotel' ),
				'description' => __( 'Enter company address here.', 'radiushotel' ),
			],

		] );
	}
}
