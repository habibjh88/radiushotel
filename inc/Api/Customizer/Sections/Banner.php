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
 * Banner class
 */
class Banner extends Customizer {

	protected $section_breadcrumb = 'radiushotel_breadcrumb_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_breadcrumb,
			'title'       => __( 'Banner - Breadcrumb', 'radiushotel' ),
			'description' => __( 'Banner Section', 'radiushotel' ),
			'priority'    => 23
		] );

		Customize::add_controls( $this->section_breadcrumb, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		$baradcrumbSettings = [
			'radiushotel_banner' => [
				'type'    => 'switch',
				'label'   => __( 'Banner Visibility', 'radiushotel' ),
				'default' => 0
			],

			'radiushotel_banner_color_mode' => [
				'type'      => 'select',
				'label'     => __( 'Banner Color Mode', 'radiushotel' ),
				'default'   => '',
				'choices'   => [
					''             => __( 'Default', 'radiushotel' ),
					'banner-dark'  => __( 'Dark', 'radiushotel' ),
					'banner-light' => __( 'Light', 'radiushotel' ),
					'banner-primary' => __( 'Primary', 'radiushotel' ),
				],
				'condition' => [ 'radiushotel_banner' ]
			],

			'radiushotel_breadcrumb_alignment' => [
				'type'      => 'select',
				'label'     => __( 'Banner Alignment', 'radiushotel' ),
				'default'   => '',
				'choices'   => [
					''                   => __( 'Alignment Default', 'radiushotel' ),
					'align-items-left'   => __( 'Alignment Left', 'radiushotel' ),
					'align-items-center' => __( 'Alignment Center', 'radiushotel' ),
					'align-items-end'    => __( 'Alignment right', 'radiushotel' ),
				],
				'condition' => [ 'radiushotel_banner' ]
			],

			'radiushotel_banner_image' => [
				'type'         => 'image',
				'label'        => __( 'Banner Background Image', 'radiushotel' ),
				'description'  => __( 'Upload Banner Image', 'radiushotel' ),
				'button_label' => __( 'Banner', 'radiushotel' ),
				'condition'    => [ 'radiushotel_banner' ]
			],

			'radiushotel_banner_image_attr' => [
				'type'      => 'bg_attribute',
				'condition' => [ 'radiushotel_banner' ],
				'default'   => json_encode(
					[
						'position'   => 'center center',
						'attachment' => 'scroll',
						'repeat'     => 'no-repeat',
						'size'       => 'cover',
					]
				)
			],

			'radiushotel_banner_height' => [
				'type'        => 'number',
				'label'       => __( 'Banner Height (px)', 'radiushotel' ),
				'description' => __( 'Height can be differ for transparent header.', 'radiushotel' ),
				'default'     => '',
				'condition'   => [ 'radiushotel_banner' ]
			],

			'radiushotel_banner_padding_top' => [
				'type'      => 'number',
				'label'     => __( 'Banner Padding Top (px)', 'radiushotel' ),
				'default'   => '',
				'condition' => [ 'radiushotel_banner' ]
			],

			'radiushotel_banner_padding_bottom' => [
				'type'      => 'number',
				'label'     => __( 'Banner Padding Bottom (px)', 'radiushotel' ),
				'default'   => '',
				'condition' => [ 'radiushotel_banner' ]
			],

			'radiushotel_banner1' => [
				'type'      => 'heading',
				'label'     => __( 'Breadcrumb Settings', 'radiushotel' ),
				'condition' => [ 'radiushotel_banner' ]
			],

			'radiushotel_breadcrumb_title' => [
				'type'      => 'switch',
				'label'     => __( 'Banner Title', 'radiushotel' ),
				'condition' => [ 'radiushotel_banner' ]
			],

			'radiushotel_breadcrumb' => [
				'type'      => 'switch',
				'label'     => __( 'Banner Breadcrumb', 'radiushotel' ),
				'default'   => 1,
				'condition' => [ 'radiushotel_banner' ]
			],

			'radiushotel_breadcrumb_border' => [
				'type'      => 'switch',
				'label'     => __( 'Breadcrumb Border', 'radiushotel' ),
				'default'   => 1,
				'condition' => [ 'radiushotel_banner' ]
			],

			'radiushotel_breadcrumb_thumb_enable' => [
				'type'      => 'switch',
				'label'     => __( 'Use post thumbnail as background', 'radiushotel' ),
				'default'   => 0,
				'condition' => [ 'radiushotel_banner' ]
			],


			'radiushotel_banner2' => [
				'type'      => 'heading',
				'label'     => __( 'Breadcrumb Title', 'radiushotel' ),
				'condition' => [ 'radiushotel_banner' ]
			],

		];

		foreach ( Fns::get_post_types() as $ptype => $ptype_name ) {
			$baradcrumbSettings[ 'radiushotel_archive_' . trim( $ptype ) ] = [
				'type'      => 'text',
				'label'     => $ptype_name . __( ' Title', 'radiushotel' ),
				'condition' => [ 'radiushotel_banner' ]
			];
		}

		return apply_filters( 'radiushotel_top_bar_controls', $baradcrumbSettings );

	}

}
