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
 * ZControllerExample class for check
 */
class ZControllerExample extends Customizer {

	protected $section_test = 'radiushotel_test_test_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_test,
			'title'       => __( 'Test Controls', 'radiushotel' ),
			'description' => __( 'Customize the Test', 'radiushotel' ),
			'priority'    => 9999
		] );
		Customize::add_controls( $this->section_test, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {
		return apply_filters( 'radiushotel_test_test_controls', [

			//Reset button
			'radiushotel_reset_customize' => [
				'type'  => 'heading',
				'reset' => '1',
			],
			//Reset button

			'radiushotel_test_heading1' => [
				'type'        => 'heading',
				'label'       => __( 'All controls', 'radiushotel' ),
				'description' => __( 'All controls are here', 'radiushotel' ),
			],

			'radiushotel_test_switch' => [
				'type'  => 'switch',
				'label' => __( 'Choose switch', 'radiushotel' ),
			],

			'radiushotel_test_text' => [
				'type'      => 'text',
				'label'     => __( 'Text Default', 'radiushotel' ),
				'default'   => __( 'Text Default', 'radiushotel' ),
				'transport' => '',
				'condition' => [ 'radiushotel_test_switch' ]
			],


			'radiushotel_test_switch2' => [
				'type'  => 'switch',
				'label' => __( 'Choose switch2', 'radiushotel' ),
			],
			'radiushotel_test_url'     => [
				'type'      => 'url',
				'label'     => __( 'url', 'radiushotel' ),
				'default'   => __( 'url Default', 'radiushotel' ),
				'transport' => '',
				'condition' => [ 'radiushotel_test_switch2', '!==', 1 ]
			],

			'radiushotel_test_select'   => [
				'type'        => 'select',
				'label'       => __( 'Select a Val', 'radiushotel' ),
				'description' => __( 'Select Discription', 'radiushotel' ),
				'default'     => 'menu-left',
				'choices'     => [
					'menu-left'   => __( 'Left Alignment', 'radiushotel' ),
					'menu-center' => __( 'Center Alignment', 'radiushotel' ),
					'menu-right'  => __( 'Right Alignment', 'radiushotel' ),
				]
			],
			'radiushotel_test_textarea' => [
				'type'      => 'textarea',
				'label'     => __( 'Textarea', 'radiushotel' ),
				'default'   => __( 'Textarea Default', 'radiushotel' ),
				'transport' => '',
			],

			'radiushotel_test_select5' => [
				'type'        => 'select',
				'label'       => __( 'Select a Val2', 'radiushotel' ),
				'description' => __( 'Select Discription', 'radiushotel' ),
				'default'     => 'menu-center',
				'choices'     => [
					'menu-left'   => __( 'Left Alignment', 'radiushotel' ),
					'menu-center' => __( 'Center Alignment', 'radiushotel' ),
					'menu-right'  => __( 'Right Alignment', 'radiushotel' ),
				]
			],

			'radiushotel_test_textarea2' => [
				'type'      => 'textarea',
				'label'     => __( 'Textarea2', 'radiushotel' ),
				'default'   => __( 'Textarea Default', 'radiushotel' ),
				'transport' => '',
			],


			'radiushotel_test_checkbox' => [
				'type'  => 'checkbox',
				'label' => __( 'Choose checkbox', 'radiushotel' ),
			],

			'radiushotel_test_textarea22' => [
				'type'      => 'textarea',
				'label'     => __( 'Checkbox Textarea2', 'radiushotel' ),
				'transport' => '',
				'condition' => [ 'radiushotel_test_checkbox', '==', '1' ]
			],


			'radiushotel_test_radio' => [
				'type'    => 'radio',
				'label'   => __( 'Choose radio', 'radiushotel' ),
				'choices' => [
					'menu-left'   => __( 'Left Alignment', 'radiushotel' ),
					'menu-center' => __( 'Center Alignment', 'radiushotel' ),
					'menu-right'  => __( 'Right Alignment', 'radiushotel' ),
				]
			],

			'radiushotel_test_textarea222' => [
				'type'      => 'textarea',
				'label'     => __( 'radiushotel_test_radio Textarea2 - menu-center', 'radiushotel' ),
				'transport' => '',
			],

			'radiushotel_test_image_choose' => [
				'type'    => 'image_select',
				'label'   => __( 'Choose Layout', 'radiushotel' ),
				'default' => '1',
				'choices' => $this->get_header_presets()
			],

			'radiushotel_test_image' => [
				'type'         => 'image',
				'label'        => __( 'Choose Image', 'radiushotel' ),
				'button_label' => __( 'Logo', 'radiushotel' ),
			],

			'radiushotel_test_image_attr' => [
				'type'      => 'bg_attribute',
				'condition' => [ 'radiushotel_banner' ],
				'default'   => json_encode(
					[
						'position'   => 'center center',
						'attachment' => 'scroll',
						'repeat'     => 'no-repeat',
						'size'       => 'auto',
					]
				)
			],

			'radiushotel_test_number' => [
				'type'        => 'number',
				'label'       => __( 'Select a Number', 'radiushotel' ),
				'description' => __( 'Select Number', 'radiushotel' ),
				'default'     => '5',
			],

			'radiushotel_test_pages' => [
				'type'  => 'pages',
				'label' => __( 'Choose page', 'radiushotel' ),
			],


			'radiushotel_test_color'      => [
				'type'  => 'color',
				'label' => __( 'Choose color', 'radiushotel' ),
			],
			'radiushotel_test_alfa_color' => [
				'type'  => 'alfa_color',
				'label' => __( 'Choose alfa_color', 'radiushotel' ),
			],
			'radiushotel_test_datetime'   => [
				'type'  => 'datetime',
				'label' => __( 'Choose datetime', 'radiushotel' ),
			],


			'radiushotel_test_select2' => [
				'type'        => 'select2',
				'label'       => __( 'Choose Meta', 'radiushotel' ),
				'placeholder' => __( 'Choose Meta', 'radiushotel' ),
				'multiselect' => true,
				'choices'     => [
					'author'   => __( 'Author', 'radiushotel' ),
					'date'     => __( 'Date', 'radiushotel' ),
					'category' => __( 'Category', 'radiushotel' ),
					'tag'      => __( 'Tag', 'radiushotel' ),
					'comment'  => __( 'Comment', 'radiushotel' ),
				],
			],

			'radiushotel_test_repeater' => [
				'type'  => 'repeater',
				'label' => __( 'Choose repeater', 'radiushotel' ),
			],

			'radiushotel_test_blog_meta_order1' => [
				'type'    => 'repeater',
				'label'   => __( 'Meta Order', 'radiushotel' ),
				'default' => 'one, two, three, four',
				'use_as'  => 'sort',
			],

			'radiushotel_test_blog_meta_order2' => [
				'type'    => 'repeater',
				'label'   => __( 'Meta Order', 'radiushotel' ),
				'default' => 'one, two, three, four',
			],

			'radiushotel_test_typography2' => [
				'type'    => 'typography',
				'label'   => __( 'Typography', 'radiushotel' ),
				'default' => json_encode(
					[
						'font'          => 'Open Sans',
						'regularweight' => 'normal',
						'size'          => '16',
						'lineheight'    => '26',
					]
				)
			],

			'radiushotel_test_typography3' => [
				'type'    => 'typography',
				'label'   => __( 'Typography', 'radiushotel' ),
				'default' => json_encode(
					[
						'font'          => 'Open Sans',
						'regularweight' => 'normal',
						'size'          => '16',
						'lineheight'    => '26',
					]
				)
			],
		] );
	}

	/**
	 * Get Header Presets
	 * @return array[]
	 */
	public function get_header_presets() {
		if ( ! defined( 'radiushotel_FRAMEWORK_DIR_URL' ) ) {
			return [];
		}

		return [
			'1' => [
				'image' => radiushotel_FRAMEWORK_DIR_URL . '/assets/images/header-1.png',
				'name'  => __( 'Style 1', 'radiushotel' ),
			],
			'2' => [
				'image' => radiushotel_FRAMEWORK_DIR_URL . '/assets/images/header-1.png',
				'name'  => __( 'Style 2', 'radiushotel' ),
			],
			'3' => [
				'image' => radiushotel_FRAMEWORK_DIR_URL . '/assets/images/header-1.png',
				'name'  => __( 'Style 3', 'radiushotel' ),
			],
		];
	}

}
