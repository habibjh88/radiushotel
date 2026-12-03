<?php
/**
 * LayoutControls
 */

namespace RadiusHotel\Traits;

// Do not allow directly accessing this file.
use RadiusHotel\Helpers\Fns;

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

/**
 * LayoutControlsTraits Trait for customize layout
 */
trait LayoutControlsTraits {
	public function get_layout_controls( $prefix = '' ) {

		$_left_text  = __( 'Left Sidebar', 'radiushotel' );
		$_right_text = __( 'Right Sidebar', 'radiushotel' );
		$left_text   = $_left_text;
		$right_text  = $_right_text;
		$image_left  = 'sidebar-left.png';
		$image_right = 'sidebar-right.png';

		if ( is_rtl() ) {
			$left_text   = $_right_text;
			$right_text  = $_left_text;
			$image_left  = 'sidebar-right.png';
			$image_right = 'sidebar-left.png';
		}

		return apply_filters( "radiushotel_{$prefix}_layout_controls", [

			$prefix . '_layout' => [
				'type'    => 'image_select',
				'label'   => __( 'Choose Layout', 'radiushotel' ),
				'default' => 'right-sidebar',
				'columns' => 3,
				'choices' => [
					'left-sidebar'  => [
						'image' => radiushotel_get_img( $image_left ),
						'name'  => $left_text,
					],
					'full-width'    => [
						'image' => radiushotel_get_img( 'sidebar-full.png' ),
						'name'  => __( 'Full Width', 'radiushotel' ),
					],
					'right-sidebar' => [
						'image' => radiushotel_get_img( $image_right ),
						'name'  => $right_text,
					],
				]
			],

			$prefix . '_sidebar' => [
				'type'    => 'select',
				'label'   => __( 'Choose a Sidebar', 'radiushotel' ),
				'default' => 'default',
				'choices' => Fns::sidebar_lists()
			],

			$prefix . '_banner_image' => [
				'type'         => 'image',
				'label'        => __( 'Page Background Image', 'radiushotel' ),
				'description'  => __( 'Upload Background Image', 'radiushotel' ),
				'button_label' => __( 'Background Image', 'radiushotel' ),
			],

			$prefix . '_page_bg_color' => [
				'type'        => 'color',
				'label'       => __( 'Page Background Color', 'radiushotel' ),
				'description' => __( 'Inter Background Color', 'radiushotel' ),
			],

			$prefix . '_header_heading' => [
				'type'  => 'heading',
				'label' => __( 'Header Settings', 'radiushotel' ),
			],


			$prefix . '_top_bar' => [
				'type'    => 'select',
				'label'   => __( 'Top Bar', 'radiushotel' ),
				'default' => 'default',
				'choices' => [
					'default' => __( '--Default--', 'radiushotel' ),
					'on'      => __( 'On', 'radiushotel' ),
					'off'     => __( 'Off', 'radiushotel' ),
				]
			],


			$prefix . '_banner_heading' => [
				'type'  => 'heading',
				'label' => __( 'Banner Settings', 'radiushotel' ),
			],

			$prefix . '_banner' => [
				'type'    => 'select',
				'default' => 'default',
				'label'   => __( 'Banner Visibility', 'radiushotel' ),
				'choices' => [
					'default' => __( '--Default--', 'radiushotel' ),
					'on'      => __( 'On', 'radiushotel' ),
					'off'     => __( 'Off', 'radiushotel' ),
				],
			],

			$prefix . '_banner_style' => [
				'type'    => 'select',
				'default' => 'default',
				'label'   => __( 'Banner Layout', 'radiushotel' ),
				'choices' => [
					'default' => __( '--Default--', 'radiushotel' ),
					'1'       => __( 'Layout 1', 'radiushotel' ),
					'2'       => __( 'Layout 2', 'radiushotel' ),
				],
			],

			$prefix . '_breadcrumb_title' => [
				'type'    => 'select',
				'default' => 'default',
				'label'   => __( 'Banner Title', 'radiushotel' ),
				'choices' => [
					'default' => __( '--Default--', 'radiushotel' ),
					'on'      => __( 'On', 'radiushotel' ),
					'off'     => __( 'Off', 'radiushotel' ),
				],
			],

			$prefix . '_breadcrumb' => [
				'type'    => 'select',
				'default' => 'default',
				'label'   => __( 'Banner Breadcrumb', 'radiushotel' ),
				'choices' => [
					'default' => __( '--Default--', 'radiushotel' ),
					'on'      => __( 'On', 'radiushotel' ),
					'off'     => __( 'Off', 'radiushotel' ),
				],
			],

			$prefix . '_banner_image' => [
				'type'         => 'image',
				'label'        => __( 'Banner Image', 'radiushotel' ),
				'description'  => __( 'Upload Banner Image', 'radiushotel' ),
				'button_label' => __( 'Banner Image', 'radiushotel' ),
			],

			$prefix . '_banner_color' => [
				'type'        => 'color',
				'label'       => __( 'Banner Background Color', 'radiushotel' ),
				'description' => __( 'Inter Background Color', 'radiushotel' ),
			],



		] );
	}

}
