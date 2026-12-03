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
 * General class
 */
class General extends Customizer {

	protected $section_general = 'radiushotel_general_section';

	/**
	 * Register controls
	 *
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_general,
			'title'       => __( 'General', 'radiushotel' ),
			'description' => __( 'General Section', 'radiushotel' ),
			'priority'    => 20,
		] );
		Customize::add_controls( $this->section_general, $this->get_controls() );
	}

	/**
	 * Get controls
	 *
	 * @return array
	 */
	public function get_controls() {
		return apply_filters( 'radiushotel_general_controls', [

			'container_width' => [
				'type'        => 'number',
				'label'       => __( 'Container Width', 'radiushotel' ),
				'default'     => '1280',
				'description' => __( 'Enter more than 1024', 'radiushotel' ),
			],

			'radiushotel_svg_enable' => [
				'type'        => 'switch',
				'label'       => __( 'Enable SVG Upload', 'radiushotel' ),
				'description' => __( 'Only administrators can upload SVG. Files with scripts are rejected.', 'radiushotel' ),
			],

			'radiushotel_back_to_top' => [
				'type'  => 'switch',
				'label' => __( 'Back to Top', 'radiushotel' ),
			],

			'radiushotel_remove_admin_bar' => [
				'type'        => 'switch',
				'label'       => __( 'Remove Admin Bar', 'radiushotel' ),
				'description' => __( 'This option not work for administrator role.', 'radiushotel' ),
			],

			'radiushotel_image_srcset' => [
				'type'        => 'switch',
				'label'       => __( 'Disable Image Srcset', 'radiushotel' ),
				'description' => esc_html__( 'Disables the srcset attribute for responsive image sizes in WordPress.', 'radiushotel' ),
			],

			'radiushotel_preloader' => [
				'type'  => 'switch',
				'label' => __( 'Preloader', 'radiushotel' ),
			],

			'radiushotel_creative_mouse' => [
				'type'  => 'switch',
				'label' => __( 'Creative Mouse?', 'radiushotel' ),
			],

			'radiushotel_gradient_logo' => [
				'type'        => 'switch',
				'label'       => __( 'Enable Gradient Text Logo', 'radiushotel' ),
				'description' => __( 'This options works only for Text Logo.', 'radiushotel' ),
			],

			'radiushotel_gradient_color' => [
				'type'        => 'text',
				'label'       => __( 'Global Gradient Color', 'radiushotel' ),
				'default'     => 'linear-gradient(117deg, #ff11d1 0%, #2758ff 50%, #08f7af 100%)',
				'description' => __( 'You can apply this gradient anywhere within your theme. For creating custom gradients, we recommend using- https://cssgradient.io/. Ex. linear-gradient(117deg, #ff11d1 0%, #2758ff 50%, #08f7af 100%)', 'radiushotel' ),
			],

			'radiushotel_preloader_logo' => [
				'type'         => 'image',
				'label'        => __( 'Preloader Logo', 'radiushotel' ),
				'description'  => __( 'Upload preloader logo for your site.', 'radiushotel' ),
				'button_label' => __( 'Logo', 'radiushotel' ),
				'condition'    => [ 'radiushotel_preloader' ],
			],

			'preloader_bg_color' => [
				'type'      => 'color',
				'label'     => __( 'Preloader Background Color', 'radiushotel' ),
				'condition' => [ 'radiushotel_preloader' ],
			],

			'radiushotel_blend' => [
				'type'    => 'select',
				'label'   => __( 'Full Site Image Blend', 'radiushotel' ),
				'default' => 'default',
				'choices' => [
					'default'      => esc_html__( 'Default', 'radiushotel' ),
					'radiushotel-blend' => esc_html__( 'Blend (Grayscale)', 'radiushotel' ),
				],
			],
			'radiushotel_radius'     => [
				'type'        => 'text',
				'default'     => '12px',
				'label'       => __( 'Site Radius', 'radiushotel' ),
				'description' => __( 'Default 12px. Enter radius with unit. ex. 10px', 'radiushotel' ),
			],
			'radiushotel_btn_radius' => [
				'type'        => 'text',
				'default'     => '6px',
				'label'       => __( 'Button Radius', 'radiushotel' ),
				'description' => __( 'Default 6px. Enter radius with unit. ex. 4px', 'radiushotel' ),
			],

		] );
	}

}
