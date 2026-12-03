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
class Header extends Customizer {
	protected $section_header = 'radiushotel_header_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_header,
			'panel'       => 'radiushotel_header_panel',
			'title'       => __( 'Main Menu Section', 'radiushotel' ),
			'description' => __( 'Header Section', 'radiushotel' ),
			'priority'    => 1,
			'edit-point'  => ''
		] );
		Customize::add_controls( $this->section_header, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_header_controls', [


			'radiushotel_menu_alignment' => [
				'type'    => 'select',
				'label'   => __( 'Menu Alignment', 'radiushotel' ),
				'default' => '',
				'choices' => [
					''                       => __( 'Menu Alignment', 'radiushotel' ),
					'justify-content-start'  => __( 'Left Alignment', 'radiushotel' ),
					'justify-content-center' => __( 'Center Alignment', 'radiushotel' ),
					'justify-content-end'    => __( 'Right Alignment', 'radiushotel' ),
				]
			],

			'radiushotel_header_width' => [
				'type'    => 'select',
				'label'   => __( 'Header Width', 'radiushotel' ),
				'default' => 'box',
				'choices' => [
					'box'  => __( 'Box Width', 'radiushotel' ),
					'full' => __( 'Full Width', 'radiushotel' ),
				]
			],

			'radiushotel_header_max_width' => [
				'type'        => 'number',
				'label'       => __( 'Header Max Width (PX)', 'radiushotel' ),
				'description' => __( 'Enter a number greater than 1440. Remove value for 100%', 'radiushotel' ),
				'condition'   => [ 'radiushotel_header_width', '==', 'full' ]
			],

			'radiushotel_sticy_header' => [
				'type'        => 'switch',
				'label'       => __( 'Sticky Header', 'radiushotel' ),
				'description' => __( 'Show header at the top when scrolling down', 'radiushotel' ),
			],

			'radiushotel_tr_header' => [
				'type'    => 'switch',
				'label'   => __( 'Transparent Header', 'radiushotel' ),
				'default' => 0
			],

			'radiushotel_tr_header_shadow' => [
				'type'  => 'switch',
				'label' => __( 'Header Dark Shadow', 'radiushotel' ),
				'default' => 1,
				'description' => __( 'It works only for the transparent header.', 'radiushotel' ),
			],

			'radiushotel_header_border' => [
				'type'    => 'switch',
				'label'   => __( 'Header Border', 'radiushotel' ),
				'default' => 1
			],
			'radiushotel_header_sep1'   => [
				'type'      => 'separator',
				'edit-link' => '.menu-icon-wrapper',
			],
			'radiushotel_header1'       => [
				'type'  => 'heading',
				'label' => __( 'Menu Icon Wrapper', 'radiushotel' ),
			],

			'radiushotel_header_login_link' => [
				'type'    => 'switch',
				'label'   => __( 'User Login ?', 'radiushotel' ),
				'default' => 0,
			],

			'radiushotel_get_login_url' => [
				'type'      => 'text',
				'label'     => __( 'Custom Login Link', 'radiushotel' ),
				'condition' => [ 'radiushotel_header_login_link' ],
			],

			'radiushotel_header_search' => [
				'type'    => 'switch',
				'label'   => __( 'Search Icon ?', 'radiushotel' ),
				'default' => 0,
			],

			'radiushotel_header_bar' => [
				'type'        => 'switch',
				'label'       => __( 'Hamburger Menu', 'radiushotel' ),
				'description' => __( 'It will be hide only for desktop.', 'radiushotel' ),
				'default'     => 0,
			],

			'radiushotel_header_separator' => [
				'type'    => 'switch',
				'label'   => __( 'Icon Separator', 'radiushotel' ),
				'default' => 0,
			],

			'radiushotel_offcanvas_social' => [
				'type'    => 'switch',
				'label'   => __( 'Offcanvas Social', 'radiushotel' ),
				'default' => 0,
			],

			'radiushotel_header_button_button' => [
				'type'    => 'switch',
				'label'   => __( 'Header Button ?', 'radiushotel' ),
				'default' => 0
			],

			'radiushotel_header_button_button_url' => [
				'type'      => 'text',
				'label'     => __( 'Button Link', 'radiushotel' ),
				'condition' => [ 'radiushotel_header_button_button' ],
			],

			'radiushotel_hamburger_style' => [
				'type'    => 'select',
				'label'   => __( 'Hamburger icon animation', 'radiushotel' ),
				'default' => '3',
				'choices' => [
					'1' => __( 'Animation 1', 'radiushotel' ),
					'2' => __( 'Animation 2', 'radiushotel' ),
					'3' => __( 'Animation 3', 'radiushotel' ),
					'4' => __( 'Animation 4', 'radiushotel' ),
				]
			],

			'radiushotel_header_sep2' => [
				'type' => 'separator',
			],

			'radiushotel_menu_icon_order' => [
				'type'    => 'repeater',
				'label'   => __( 'Menu Icon Order', 'radiushotel' ),
				'default' => 'hamburg, login, scheme, search, button',
				'use_as'  => 'sort',
			],

		] );

	}


}
