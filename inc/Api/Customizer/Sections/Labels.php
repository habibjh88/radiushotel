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
 * Labels class
 */
class Labels extends Customizer {
	protected $section_labels = 'radiushotel_labels_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_labels,
			'title'       => __( 'Modify Static Text', 'radiushotel' ),
			'description' => __( 'You can change all static text of the theme.', 'radiushotel' ),
			'priority'    => 999
		] );
		Customize::add_controls( $this->section_labels, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_labels_controls', [

			'radiushotel_header_labels' => [
				'type'  => 'heading',
				'label' => __( 'Header Labels', 'radiushotel' ),
			],

			'radiushotel_get_menu_label' => [
				'type'        => 'text',
				'label'       => __( 'Menu Text', 'radiushotel' ),
				'default'     => __( 'Menu', 'radiushotel' ),
				'description' => __( 'Context: Menu Button', 'radiushotel' ),
			],

			'radiushotel_get_login_label' => [
				'type'        => 'text',
				'label'       => __( 'Sign In', 'radiushotel' ),
				'default'     => __( 'Sign In', 'radiushotel' ),
				'description' => __( 'Context: SignIn Button', 'radiushotel' ),
			],

			'radiushotel_header_button_label' => [
				'type'        => 'text',
				'label'       => __( 'Get Started', 'radiushotel' ),
				'default'     => __( 'Get Started', 'radiushotel' ),
				'description' => __( 'Context: Get Started', 'radiushotel' ),
				'condition' => [ 'radiushotel_header_button_button' ],
			],

			'radiushotel_contact_info_label' => [
				'type'        => 'text',
				'label'       => __( 'Contact Info', 'radiushotel' ),
				'default'     => __( 'Contact Info', 'radiushotel' ),
				'description' => __( 'Context: Contact Info', 'radiushotel' ),
			],

			'radiushotel_follow_us_label' => [
				'type'        => 'text',
				'label'       => __( 'Follow Us On', 'radiushotel' ),
				'default'     => __( 'Follow Us On', 'radiushotel' ),
				'description' => __( 'Context: Follow Us On', 'radiushotel' ),
			],

			'radiushotel_about_label' => [
				'type'        => 'text',
				'label'       => __( 'About Us', 'radiushotel' ),
				'description' => __( 'Context: About Us', 'radiushotel' ),
			],

			'radiushotel_about_text' => [
				'type'        => 'textarea',
				'label'       => __( 'About Text', 'radiushotel' ),
				'description' => __( 'Enter about text here.', 'radiushotel' ),
			],

			'radiushotel_footer_labels' => [
				'type'  => 'heading',
				'label' => __( 'Footer Labels', 'radiushotel' ),
			],

			'radiushotel_ready_label' => [
				'type'        => 'text',
				'label'       => __( 'Are You Ready', 'radiushotel' ),
				'default'     => __( 'ARE YOU READY TO GET STARTED?', 'radiushotel' ),
				'description' => __( 'Context: Footer Are You Ready', 'radiushotel' ),
			],

			'radiushotel_contact_button_text' => [
				'type'        => 'text',
				'label'       => __( 'Contact Us', 'radiushotel' ),
				'default'     => __( 'Contact Us', 'radiushotel' ),
				'description' => __( 'Context: Footer contact button', 'radiushotel' ),
			],

			'radiushotel_blog_labels' => [
				'type'  => 'heading',
				'label' => __( 'Blog Labels', 'radiushotel' ),
			],
			'radiushotel_author_prefix' => [
				'type'        => 'text',
				'label'       => __( 'By', 'radiushotel' ),
				'default'     => 'by',
				'description' => __( 'Context: Meta Author Prefix', 'radiushotel' ),
			],
			'radiushotel_tags_label'         => [
				'type'        => 'text',
				'label'       => __( 'Tags:', 'radiushotel' ),
				'default'     => __( 'Tags:', 'radiushotel' ),
				'description' => __( 'Context: Single blog footer tags label', 'radiushotel' ),
			],
			'radiushotel_social' => [
				'type'        => 'text',
				'label'       => __( 'Socials:', 'radiushotel' ),
				'default'     => __( 'Socials:', 'radiushotel' ),
				'description' => __( 'Context: Single blog footer Socials label', 'radiushotel' ),
			],
			'radiushotel_blog_read_more' => [
				'type'        => 'text',
				'label'       => __( 'Blog Read More:', 'radiushotel' ),
				'default'     => __( 'Read More', 'radiushotel' ),
				'description' => __( 'Context: Blog read more text', 'radiushotel' ),
			],

		] );
	}


}
