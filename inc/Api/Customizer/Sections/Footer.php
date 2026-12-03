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
 * Footer class
 */
class Footer extends Customizer {
	protected $section_footer = 'radiushotel_footer_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_footer,
			'title'       => __( 'Footer', 'radiushotel' ),
			'description' => __( 'Footer Section', 'radiushotel' ),
			'priority'    => 38
		] );

		Customize::add_controls( $this->section_footer, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_footer_controls', [

			'radiushotel_footer_display' => [
				'type'        => 'switch',
				'label'       => __( 'Footer Display', 'radiushotel' ),
				'description' => __( 'Show footer display', 'radiushotel' ),
				'default'     => 1,
			],


			'radiushotel_footer_width' => [
				'type'    => 'select',
				'label'   => __( 'Footer Width', 'radiushotel' ),
				'default' => '',
				'choices' => [
					''       => __( 'Box Width', 'radiushotel' ),
					'-fluid' => __( 'Full Width', 'radiushotel' ),
				]
			],

			'radiushotel_footer_max_width' => [
				'type'        => 'number',
				'label'       => __( 'Footer Max Width (PX)', 'radiushotel' ),
				'description' => __( 'Enter a number greater than 992.', 'radiushotel' ),
				'condition'   => [ 'radiushotel_footer_width', '==', '-fluid' ]
			],

			'radiushotel_sticy_footer' => [
				'type'        => 'switch',
				'label'       => __( 'Sticky Footer', 'radiushotel' ),
				'description' => __( 'Show footer at the top when scrolling down', 'radiushotel' ),
			],

			'radiushotel_social_footer' => [
				'type'    => 'switch',
				'label'   => __( 'Copyright Social Icon', 'radiushotel' ),
				'default' => 1,
			],

			'radiushotel_contact_footer' => [
				'type'        => 'switch',
				'label'       => __( 'Get Started Button', 'radiushotel' ),
				'description' => __( 'Show footer at Get Started Button. This options available for only Footer layout 3.', 'radiushotel' ),
				'default'     => 1,
			],

			'radiushotel_contact_button_url' => [
				'type'      => 'text',
				'label'     => __( 'Contact Link', 'radiushotel' ),
				'condition' => [ 'radiushotel_contact_footer' ]
			],

			'radiushotel_footer_copyright' => [
				'type'        => 'tinymce',
				'label'       => __( 'Footer Copyright Text', 'radiushotel' ),
				'default'     => __( 'Copyright© [y] RadiusHotel by <a href="https://radiushotel.com/">radiushotel</a>', 'radiushotel' ),
				'description' => __( 'Add [y] flag anywhere for dynamic year.', 'radiushotel' ),
			],

		] );

	}


}
